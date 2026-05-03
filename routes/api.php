<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApartmentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
//* Moussa Route's
//! Auth Routes
Route::prefix('auth')->controller(AuthController::class)->group(function () {
    Route::post('register', 'register');
    Route::post('register-confirm', 'registerConfirm');
    Route::post('login', 'login');
    Route::post('resend-Otp', 'resendOtp');

    Route::prefix('password/reset')->group(function () {
        Route::post('request', 'resetPassword');
        Route::post('verity', 'resetPasswordVerify');
        Route::post('confirm', 'resetPasswordConfirm');
    });
    Route::post('logout', 'logout')->middleware('auth:sanctum');

    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
        Route::post('accept-register-user', 'approveUser');
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('check-password', 'checkPassword');
        Route::post('update-phone', 'changePhoneNumberConfirm');
        Route::post('update-password', 'changePasswordConfirm');
        Route::post('change-email', 'changeEmail');
        Route::post('change-email/confirm', 'changeEmailConfirm');
    });
});

//! OTP Routes

Route::post('verify-otp', [OtpController::class, 'verify']);

//! Profile Routes

Route::prefix('profile')->middleware('auth:sanctum')->controller(ProfileController::class)->group(function () {
    Route::get('/', 'index');
    Route::post('/', 'store');
    Route::get('show', 'show');
    Route::post('update', 'update');
    Route::delete('destroy', 'destroy');
    Route::post('pictureFile', 'getFile');
});

//! Setting Routes
Route::prefix('setting')->middleware('auth:sanctum')->controller(SettingController::class)->group(function () {
    Route::post('/', 'store');
    Route::get('show', 'show');
    Route::post('update', 'update');
    Route::middleware('role:admin')->group(function () {
        Route::get('/', 'index');
        Route::delete('destroy', 'destroy');
    });
});

//! Booking Routes
Route::prefix('bookings')->middleware(['auth:sanctum'])->controller(BookingController::class)->group(function () {
    Route::middleware('role:tenant,admin')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::get('show', 'show');
        Route::post('update', 'update');
        Route::delete('destroy', 'destroy');
        Route::get('filter/status', 'filterByStatus');
        Route::post('cancel', 'cancelledBookingRequest');
    });

    Route::middleware('role:rental,admin')->group(function () {
        Route::post('cancel', 'cancelledBookingRequest');

        Route::post('accept', 'acceptingBookingRequest');
        Route::post('modification-decision', 'handleModificationDecision');
    });
});
/////////////////////Abd El-Mjed Route's///////////////////////////

Route::middleware(['auth:sanctum'])->group(function () {

    Route::get('/rental/bookings/incoming', [BookingController::class, 'getIncomingBookings']);
});

Route::post('/update-fcm-token', [UserController::class, 'updateFcmToken'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/notifications', function () {
        return response()->json([
            'status' => 1,
            'data' => auth()->user()->notifications,
        ]);
    });


    Route::post('/notifications/mark-as-read', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return response()->json(['status' => 1, 'message' => 'All marked as read']);
    });
});
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead']);
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy']);
});


Route::middleware('auth:sanctum')->group(function () {

    Route::get('/messages/{receiverId}', [ChatController::class, 'getMessages']);
    Route::get('/conversations', [ChatController::class, 'getConversations']);

    Route::post('/messages/send', [ChatController::class, 'sendMessage']);

    Route::post('/messages/mark-as-read', [ChatController::class, 'markAsRead']);
});
///////////////////////////////////Abd El-Mjed Route's///////////////////////////

//!------------------------------------------------------------------------------------------------------------------------------------

//*Ahmed Route's


// here is for deal with apartments

//complete the testing

Route::prefix('apartment')->middleware(['auth:sanctum', 'role:rental'])->controller(ApartmentController::class)->group(function () {
    Route::post('/', 'store'); //add a new apartment
    Route::get('/renter-apartments', 'renterApartments');
    Route::put('/{id}', 'update'); // update an apartment
    Route::delete('/{id}', 'destroy'); // delete an apartment
});

Route::prefix('apartment')->middleware('auth:sanctum')->controller(ApartmentController::class)->group(function () {
    Route::get('/', 'index');    //get all apartment
    Route::get('/{id}', 'show'); //get a specifice apartment
    Route::get('/filter/{city}', 'filter'); // get all apartment in specific city
});


// the api for evaluations

Route::prefix('evaluations')->middleware('auth:sanctum')->controller(EvaluationController::class)->group(function () {
    Route::get('/{id}', 'show');  //get all the review that depending on a specifice apartment
    Route::post('/{apartment_id}', 'store'); //add a review for an apartment
    Route::put('/{apartment_id}/{evaluation_id}', 'update'); // edit a review for an apartment
    Route::delete('/{apartment_id}/{evaluation_id}', 'destroy'); //delete a review from an apartment
});
