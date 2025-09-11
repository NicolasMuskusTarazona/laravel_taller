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

// Rutas API CRUD para todos los recursos
Route::apiResources([
    'plans'     => PlanController::class,
    'spaces'    => SpaceController::class,
    'rooms'     => RoomController::class,
    'amenities' => AmenityController::class,
    'members'   => MemberController::class,
    'bookings'  => BookingController::class,
    'payments'  => PaymentController::class,
    'invoices'  => InvoiceController::class,
]);

// Rutas específicas para relacionar Rooms y Amenities
Route::post('rooms/{room}/amenities/{amenity}', [RoomController::class, 'attachAmenity']);
Route::delete('rooms/{room}/amenities/{amenity}', [RoomController::class, 'detachAmenity']);

// Ruta para usuario autenticado con Sanctum
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
