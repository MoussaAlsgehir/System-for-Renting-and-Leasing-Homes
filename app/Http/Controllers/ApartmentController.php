<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApartmentStoreRequest;
use App\Http\Requests\ApartmentUpdateRequest;
use App\Models\Address;
use App\Models\Apartment;
use App\Models\ApartmentImage;
use Illuminate\Support\Facades\Auth;

class ApartmentController extends Controller


{

    /**
     * Display a listing of the resource.
     * for normal users
     * tested complete
     *
     */
    public function index()
    {
        try {
            
            $apartments = Apartment::with(['address', 'images', 'owner'])
                ->withCount('evaluations') 
                ->withAvg('evaluations', 'rating') 
                ->paginate(10);

          
            $apartments->getCollection()->transform(function ($apartment) {
                
                foreach ($apartment->images as $image) {
                    $image->image = asset('storage/' . $image->image);
                }

               
                $apartment->average_rating = round((float) $apartment->evaluations_avg_rating, 1);
                $apartment->reviews_count = (int) $apartment->evaluations_count;

                return $apartment;
            });

            return response()->json([
                'status' => 1,
                'apartments' => $apartments,
                'message' => 'Apartments retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 0,
                'message' => 'Failed to retrieve apartments',
                'error' => $e->getMessage() 
            ], 500);
        }
    }

    /**
     * Display a listing of the authenticated user's apartments
     * for not normal users
     */
    public function renterApartments()
    {
        try {
            $apartments = Apartment::query()
                ->where('owner_id', Auth::user()->id)
                ->with(['address', 'images', 'owner', 'bookings', 'evaluations_users'])
                ->latest()
                ->paginate(10);


            $apartments->getCollection()->transform(function ($apartment) {
                $apartment->images->transform(function ($img) {

                    if (!filter_var($img->image, FILTER_VALIDATE_URL)) {
                        $img->image = asset('storage/' . $img->image);
                    }
                    return $img;
                });
                return $apartment;
            });

            return response()->json([
                'apartments' => $apartments,
                'message' => 'Your apartments retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve apartments'
            ], 500);
        }
    }



    /**
     * Store a newly created resource in storage.
     * tested complete
     */
    public function store(ApartmentStoreRequest $request)
    {





        try {

            $address = Address::create(["city" => $request["city"], "longitude" => $request["longitude"], "latitude" => $request["latitude"]]);

            $apartment = Apartment::create(["title" => $request["title"], "description" => $request["description"], "payment_information" => $request["payment_information"], "price" => $request["price"], "bedrooms" => $request["bedrooms"], "bathrooms" => $request["bathrooms"], "area" => $request["area"], "owner_id" => Auth::user()->id, "address_id" => $address->id]);



            $images = [];

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('apartments', 'public');

                    $images[] = ApartmentImage::create([
                        'apartment_id' => $apartment->id,
                        'image' => $path,
                    ]);
                }
            }

            $owner = Auth::user()->with(['profile'])->first();

            return response()->json([
                'apartment' => $apartment,
                'owner' => $owner,
                'address' => $address,
                'images' => $images,
                'message' => 'Apartment created successfully'
            ], 201);
        } catch (\Exception $e) {

            return response()->json([
                'message' => 'Failed to create apartment',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     * test complete
     */

    public function show(int $id)
    {


        try {
            $apartment = (Auth::user()->role === 'tenant') ?
                Apartment::query()->with(['address', 'images', 'owner', 'evaluations_users'])->find($id) :
                Apartment::query()->with(['address', 'images', 'owner', 'bookings', 'evaluations_users'])->find($id);

            if (!$apartment)
                return response()->json(['message' => 'Apartment not found'], 404);

            return response()->json(['apartment' => $apartment, 'message' => 'Apartment retrieved successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => ' field to get data internal server'], 500);
        }
    }

    /**
     * filtiring by the city
     */

    public function filter(string $city)
    {


        $apartments = Apartment::with(['address', 'images', 'owner', 'evaluations_users'])
            ->whereHas('address', fn($q) => $q->where('city', $city))
            ->paginate(10);

        if ($apartments->isEmpty()) {
            return response()->json(["message" => "no apartment for rent in this city"], 404);
        }
        return response()->json(["apartments" => $apartments, "message" => "these the apartment for rent in this city"], 200);
    }


    /**
     * Update the specified resource in storage.
     * tested complete
     */
    public function update(ApartmentUpdateRequest $request, $id)
    {


        if (Auth::user()->role !== 'rental') {
            return response()->json([
                'message' => 'You do not have access to update an apartment'
            ], 403);
        }

        $apartment = Apartment::query()->find($id);

        if (!$apartment) {
            return response()->json(['message' => 'Apartment not found'], 404);
        }

        if ($apartment->owner_id != Auth::user()->id) {
            return response()->json([
                'message' => 'You do not own this apartment'
            ], 403);
        }

        try {





            $apartment->update(["title" => $request["title"], "description" => $request["description"], "payment_information" => $request["payment_information"], "price" => $request["price"], "bedrooms" => $request["bedrooms"], "bathrooms" => $request["bathrooms"], "area" => $request["area"]]);

            $address = Address::query()->find($apartment->address_id);


            if (!$address) {
                return response()->json(['message' => 'Address not found'], 404);
            }

            $address->update(["city" => $request["city"], "longitude" => $request["longitude"], "latitude" => $request["latitude"]]);



            $images = [];
            if ($request->hasFile('images')) {
                ApartmentImage::where('apartment_id', $apartment->id)->delete();

                foreach ($request->file("images") as $image) {
                    $path = $image->store('apartments', 'public');
                    $images[] = ApartmentImage::create([
                        "apartment_id" => $apartment->id,
                        "image" => $path
                    ]);
                }
            }


            return response()->json([
                'apartment' => $apartment,
                'address' => $address,
                'images' => $images,
                'message' => 'Apartment updated successfully'
            ], 200);
        } catch (\Exception $e) {


            return response()->json([
                'message' => 'Failed to update apartment',
                "error" => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {

        if (Auth::user()->role !== 'rental') {
            return response()->json([
                'message' => 'You do not have access to delete an apartment'
            ], 403);
        }
        $apartment = Apartment::query()->find($id);


        if (!$apartment) {
            return response()->json(['message' => 'Apartment not found'], 404);
        }

        if ($apartment->owner_id != Auth::user()->id) {
            return response()->json([
                'message' => 'You do not own this apartment'
            ], 403);
        }

        try {

            $apartment->delete();



            return response()->json(['apartment' => $apartment, 'message' => 'Apartment deleted successfully'], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete apartment'
            ], 500);
        }
    }
}
