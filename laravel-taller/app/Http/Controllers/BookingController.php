<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Lista todas las reservas
        return Booking::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validación básica
        $request->validate([
            'member_id' => 'required|integer|exists:members,id',
            'room_id'   => 'required|integer|exists:rooms,id',
            'start_date'=> 'required|date',
            'end_date'  => 'required|date|after_or_equal:start_date',
        ]);

        $booking = Booking::create($request->all());

        return response()->json($booking, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        // Muestra detalles de la reserva
        return $booking->load('member','room');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        $request->validate([
            'member_id' => 'sometimes|required|integer|exists:members,id',
            'room_id'   => 'sometimes|required|integer|exists:rooms,id',
            'start_date'=> 'sometimes|required|date',
            'end_date'  => 'sometimes|required|date|after_or_equal:start_date',
        ]);

        $booking->update($request->all());

        return response()->json($booking);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();
        return response()->json(null, 204);
    }
}
