<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Amenity;
use Illuminate\Http\Request;
use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;

class RoomController extends Controller
{
    // Listar todas las salas
    public function index(Request $request)
    {
        $query = Room::with('amenities');

        if ($request->has('space_id')) {
            $query->where('space_id', $request->space_id);
        }

        return response()->json($query->get());
    }

    // Crear sala
    public function store(StoreRoomRequest $request)
    {
        $room = Room::create($request->validated());
        return response()->json($room, 201);
    }

    // Mostrar una sala específica
    public function show(Room $room)
    {
        return response()->json($room->load('amenities'));
    }

    // Actualizar sala
    public function update(UpdateRoomRequest $request, Room $room)
    {
        $room->update($request->validated());
        return response()->json($room);
    }

    // Eliminar sala
    public function destroy(Room $room)
    {
        $room->delete();
        return response()->json(null, 204);
    }

    // Adjuntar amenity a la sala
    public function attachAmenity($roomId, $amenityId)
    {
        $room = \App\Models\Room::find($roomId);
        if (!$room) return response()->json(['error' => 'Room not found'], 404);
    
        // Si el amenity no existe, lo creamos
        $amenity = \App\Models\Amenity::find($amenityId);
        if (!$amenity) {
            $amenity = \App\Models\Amenity::create([
                'id' => $amenityId,
                'name' => 'Amenity ' . $amenityId,
                'is_active' => 1,
            ]);
        }
    
        $room->amenities()->syncWithoutDetaching($amenity->id);
    
        return response()->json($room->amenities);
    }
    
    
    
    public function detachAmenity($roomId, $amenityId)
    {
        $room = \App\Models\Room::find($roomId);
        $amenity = \App\Models\Amenity::find($amenityId);
    
        if (!$room || !$amenity) {
            return response()->json(['error' => 'Room or Amenity not found'], 404);
        }
    
        $room->amenities()->detach($amenity);
        return response()->json(['message' => 'Amenity detached successfully']);
    }
    
    public function amenities($roomId)
    {
        $room = \App\Models\Room::find($roomId);
        if (!$room) return response()->json(['error' => 'Room not found'], 404);
    
        return response()->json($room->amenities);
    }
    

}
