<?php

namespace App\Http\Controllers;

use App\Models\Space;
use Illuminate\Http\Request;

class SpaceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Lista todos los espacios
        return Space::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validación básica
        $request->validate([
            'name'        => 'required|string|max:255',
            'location'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $space = Space::create($request->all());

        return response()->json($space, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Space $space)
    {
        // Muestra detalle de un espacio
        return $space;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Space $space)
    {
        $request->validate([
            'name'        => 'sometimes|required|string|max:255',
            'location'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $space->update($request->all());

        return response()->json($space);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Space $space)
    {
        $space->delete();
        return response()->json(null, 204);
    }
}
