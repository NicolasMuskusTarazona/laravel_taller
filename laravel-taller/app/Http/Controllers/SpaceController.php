<?php

namespace App\Http\Controllers;

use App\Models\Space;
use Illuminate\Http\Request;

class SpaceController extends Controller
{
    // Listar todas las sedes
    public function index()
    {
        return response()->json(Space::all(), 200);
    }

    // Crear una nueva sede
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:120',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        $space = Space::create($request->only(['name','location','description']));

        return response()->json($space, 201);
    }

    // Mostrar una sede
    public function show($id)
    {
        $space = Space::findOrFail($id);
        return response()->json($space, 200);
    }

    // Actualizar sede
    public function update(Request $request, $id)
    {
        $space = Space::findOrFail($id);
        $space->update($request->only(['name','location','description']));
        return response()->json($space, 200);
    }

    // Eliminar sede
    public function destroy($id)
    {
        $space = Space::findOrFail($id);
        $space->delete();
        return response()->json(null, 204);
    }
}
