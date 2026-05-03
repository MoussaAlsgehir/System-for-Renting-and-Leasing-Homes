<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Models\Apartment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;
use App\Models\Booking;
use App\Notifications\AcceptBookingNotifications;
use App\Notifications\NewBookingNotification;

class BookingController extends Controller
{

    public function getIncomingBookings(Request $request)
    {
        try {
            $user = $request->user();


            $status = $request->query('status', 'pending');


            $allowedStatuses = ['pending', 'confirmed', 'cancelled', 'modification_pending'];
            if (!in_array($status, $allowedStatuses)) {
                $status = 'pending';
            }

            $baseQuery = Booking::whereHas('apartment.images', function ($query) use ($user) {
                $query->where('owner_id', $user->id);
            });


            $counts = [
                'pending'   => (clone $baseQuery)->where('status', 'pending')->count(),
                'confirmed' => (clone $baseQuery)->where('status', 'confirmed')->count(),
                'cancelled' => (clone $baseQuery)->where('status', 'cancelled')->count(),
            ];


            $bookings = $baseQuery
                ->where('status', $status)
                ->with(['tenant', 'apartment.images'])
                ->latest()
                ->paginate(15);


            return response()->json([
                'status' => 1,
                'data'   => $bookings,
                'counts' => $counts,
                'message' => 'Incoming bookings retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 0,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
  
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $user = Auth::user();

        $query = $user->role === 'admin' ? Booking::query()->with('apartment')
            : $user->bookings()->with('apartment.images');

        $bookings = $query->orderBy('created_at', 'desc')->paginate(10);

        return response()->json([
            'message' => 'Successfully fetched bookings',
            'data' => $bookings,
            'status' => 1
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookingRequest $request): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'message' => 'Unauthorized',
                'data'    => null,
                'status'  => 0
            ], 401);
        }

        $validated = $request->validated();
        $validated['tenant_id'] = $user->id;
        $hasExactBooking = $user->bookings()
            ->where('apartment_id', $validated['apartment_id'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('start_date', $validated['start_date'])
            ->where('end_date', $validated['end_date'])
            ->exists();
        $apartment = Apartment::findOrFail($validated['apartment_id']);
        if ($hasExactBooking) {
            return response()->json([
                'message' => 'You have already made a booking for this apartment with the same dates',
                'data'    => null,
                'status'  => 0
            ], 409);
        }
        $hasAcceptedBooking = Booking::where('apartment_id', $validated['apartment_id'])
            ->where('status', 'confirmed')
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_date', [$validated['start_date'], $validated['end_date']])
                    ->orWhereBetween('end_date', [$validated['start_date'], $validated['end_date']])
                    ->orWhere(function ($q) use ($validated) {
                        $q->where('start_date', '<=', $validated['start_date'])
                            ->where('end_date', '>=', $validated['end_date']);
                    });
            })
            ->exists();

        if ($hasAcceptedBooking) {
            return response()->json([
                'message' => 'This apartment is already booked for the selected date range',
                'data'    => null,
                'status'  => 0
            ], 409);
        }

        try {
            $booking = $user->bookings()->create($validated);

         

            $owner = $apartment->owner;
            if ($owner) {

                \Log::info("Sending notification to owner ID: " . $owner->id);

                $owner->notify(new NewBookingNotification($booking));
            } else {
                \Log::error("Owner not found for apartment ID: " . $apartment->id);
            }

            return response()->json([
                'message' => 'Booking created successfully',
                'data'    => $booking->load('apartment'),
                'status'  => 1
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create booking',
                'status'  => 0
            ], 500);
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(Request $request): JsonResponse
    {
        $user = Auth::user();

        $request->validate([
            'bookingId' => 'required|integer|exists:bookings,id',
        ]);

        $booking = $user->role === 'admin'
            ? Booking::with('apartment')->findOrFail($request->bookingId)
            : $user->bookings()->with('apartment.images')->findOrFail($request->bookingId);

        return response()->json([
            'message' => 'Booking found successfully',
            'data'    => $booking,
            'status'  => 1
        ], 200);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBookingRequest $request): JsonResponse
    {
        $user = Auth::user();

        $booking = $user->role === 'admin'
            ? Booking::findOrFail($request->bookingId)
            : $user->bookings()->findOrFail($request->bookingId);

        if ($booking->status === 'cancelled') {
            return response()->json([
                'message' => 'Cannot update a cancelled booking',
                'data' => null,
                'status' => 0
            ], 403);
        }

        $validated = $request->validated();

        if ($user->role === 'tenant') {
            $booking->status = 'modification_pending';
            $booking->requested_changes = $validated;
            $booking->save();

            return response()->json([
                'message' => 'Booking update request submitted, waiting for landlord approval',
                'data' => $booking,
                'status' => 1
            ], 202);
        }

        $booking->update($validated);

        return response()->json([
            'message' => 'Booking updated successfully',
            'data' => $booking,
            'status' => 1
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request): JsonResponse
    {
        $user = Auth::user();
        $request->validate([
            'bookingId' => 'required|integer|exists:bookings,id',
        ]);

        $booking = $user->role === 'admin'
            ? Booking::findOrFail($request->bookingId)
            : $user->bookings()->findOrFail($request->bookingId);

        $booking->delete();

        return response()->json([
            'message' => 'Booking deleted successfully',
            'status' => 1
        ], 204);
    }

    /**
     * Filter bookings by status.
     */
    public function filterByStatus(Request $request): JsonResponse
    {
        $user = Auth::user();
        $status = $request->input('status');

        $query = $user->role === 'admin' ? Booking::query()->with('apartment')
            : $user->bookings()->with('apartment.images');

        if ($status && in_array($status, ['pending', 'confirmed', 'cancelled', 'modification_pending'])) {
            $query->where('status', $status);
        }

        $bookings = $query->orderBy('created_at', 'desc')->paginate(10);

        return response()->json([
            'message' => 'Successfully fetched bookings',
            'data' => $bookings,
            'status' => 1
        ], 200);
    }

    public function acceptingBookingRequest(Request $request)
    {
        $bookingId = $request->booking_id;

        
        $bookingInfo = Booking::with(['apartment.owner', 'tenant'])->findOrFail($bookingId);

       
        Booking::where('apartment_id', $bookingInfo->apartment_id)
            ->where('id', '!=', $bookingInfo->id)
            ->where('status', 'pending')
            ->update(['status' => 'cancelled']);

     
        $bookingInfo->status = 'confirmed';
        $bookingInfo->save();

       
        $tenant = $bookingInfo->tenant;

        if ($tenant) {
            \Log::info("Sending acceptance notification to tenant ID: " . $tenant->id);
            $tenant->notify(new AcceptBookingNotifications($bookingInfo));
        } else {
        
            \Log::error("Tenant relationship returned null for booking ID: " . $bookingId);
        }

        return response()->json([
            'message' => 'Booking request accepted successfully',
            'status'  => 1
        ], 200);
    }

    public function cancelledBookingRequest(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|integer|exists:bookings,id',
        ]);

        $booking = Booking::findOrFail($request->booking_id);
        $user = Auth::user();

        if ($booking->status === 'cancelled') {
            return response()->json([
                'message' => 'Booking is already cancelled',
                'status'  => 0
            ], 400);
        }

        if ($booking->status === 'confirmed') {
            return response()->json([
                'message' => 'Booking already completed and cannot be cancelled',
                'status'  => 0
            ], 400);
        }

        $booking->status = 'cancelled';
        $booking->save();

        return response()->json([
            'message' => 'Booking cancelled successfully',
            'data'    => $booking,
            'status'  => 1
        ], 200);
    }
    public function handleModificationDecision(Request $request): JsonResponse
    {
        $user = Auth::user();

        if (!in_array($user->role, ['admin', 'rental'])) {
            return response()->json([
                'message' => 'Unauthorized',
                'status'  => 0
            ], 403);
        }

        $request->validate([
            'decision' => 'required|string|in:approve,reject',
            'bookingId' => 'required|int|exists:bookings,id'
        ]);

        $booking = Booking::findOrFail($request->bookingId);

        if ($booking->status !== 'modification_pending') {
            return response()->json([
                'message' => 'No pending modification for this booking',
                'status'  => 0
            ], 400);
        }

        if ($request->decision === 'approve') {
            $changes = $booking->requested_changes;
            $booking->update($changes);
            $booking->status = 'confirmed';
            $booking->requested_changes = null;
            $booking->save();

            $message = 'Booking modification approved successfully';
        } else {
            $booking->status = 'confirmed';
            $booking->requested_changes = null;
            $booking->save();

            $message = 'Booking modification rejected';
        }

        return response()->json([
            'message' => $message,
            'data'    => $booking,
            'status'  => 1
        ], 200);
    }
}
