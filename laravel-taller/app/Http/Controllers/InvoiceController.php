<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Lista todas las facturas
        return Invoice::all();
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
            'status'     => 'required|string|in:pending,paid,cancelled',
        ]);

        $invoice = Invoice::create($request->all());

        return response()->json($invoice, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice)
    {
        // Muestra detalle de la factura con la reserva asociada
        return $invoice->load('booking');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Invoice $invoice)
    {
        $request->validate([
            'booking_id' => 'sometimes|required|integer|exists:bookings,id',
            'amount'     => 'sometimes|required|numeric|min:0',
            'status'     => 'sometimes|required|string|in:pending,paid,cancelled',
        ]);

        $invoice->update($request->all());

        return response()->json($invoice);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return response()->json(null, 204);
    }
}
