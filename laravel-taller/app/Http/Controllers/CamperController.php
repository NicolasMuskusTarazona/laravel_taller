<?php

namespace App\Http\Controllers;

use App\Models\Camper;
use Illuminate\Http\Request;

class CamperController extends Controller
{
    public function __invoke()
    {
        return $this->index();
    }

    // 📌 Mostrar todos los campers
    public function index()
    {
        return response()->json(Camper::all());
    }

    //  Crear un camper nuevo
    public function store(Request $request)
    {
        $camper = Camper::create($request->all());
        return response()->json($camper, 201);
    }

    // Mostrar un camper específico
    public function show(string $id)
    {
        $camper = Camper::findOrFail($id);
        return response()->json($camper);
    }

    // Actualizar 
    public function update(Request $request, string $id)
    {
        $camper = Camper::findOrFail($id);
        $camper->update($request->all());
        return response()->json($camper);
    }

    // Eliminar 
    public function destroy(string $id)
    {
        $camper = Camper::findOrFail($id);
        $camper->delete();
        return response()->json(['message' => 'Camper eliminado']);
    }
}
