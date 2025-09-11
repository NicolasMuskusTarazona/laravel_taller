<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PlanController;
use App\Http\Controllers\SpaceController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\AmenityController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\InvoiceController;

// Rutas públicas
Route::apiResources([
    'plans'     => PlanController::class,
    'spaces'    => SpaceController::class,
    'rooms'     => RoomController::class,
    'amenities' => AmenityController::class,
]);

// Rutas "protegidas" (pero sin login ni redirección)
Route::group([], function () {

    Route::apiResources([
        'members'   => MemberController::class,
        'bookings'  => BookingController::class,
        'payments'  => PaymentController::class,
        'invoices'  => InvoiceController::class,
    ]);

    // Relacionar Rooms y Amenities
    Route::post('/rooms/{room}/amenities/{amenity}', [RoomController::class, 'attachAmenity']);
    Route::delete('/rooms/{room}/amenities/{amenity}', [RoomController::class, 'detachAmenity']);
    Route::get('/rooms/{room}/amenities', [RoomController::class, 'amenities']);



    // Usuario actual (solo ejemplo, no requiere auth)
    Route::get('/user', function (Request $request) {
        return response()->json([
            'message' => 'No auth needed, just an example',
        ]);
    });
});
