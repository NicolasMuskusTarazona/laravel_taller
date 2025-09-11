<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Lista todos los pagos
        return Payment::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validación básica
        $request->validate([
            'booking_id' => 'required|integer|exists:bookings,id',
            'amount'     => 'required|numeric|min:0',
            'method'     => 'required|string|in:cash,card,transfer',
            'status'     => 'required|string|in:pending,completed,failed',
        ]);

        $payment = Payment::create($request->all());

        return response()->json($payment, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment)
    {
        // Muestra detalles del pago con la reserva asociada
        return $payment->load('booking');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'booking_id' => 'sometimes|required|integer|exists:bookings,id',
            'amount'     => 'sometimes|required|numeric|min:0',
            'method'     => 'sometimes|required|string|in:cash,card,transfer',
            'status'     => 'sometimes|required|string|in:pending,completed,failed',
        ]);

        $payment->update($request->all());

        return response()->json($payment);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $payment)
    {
        $payment->delete();
        return response()->json(null, 204);
    }
}
