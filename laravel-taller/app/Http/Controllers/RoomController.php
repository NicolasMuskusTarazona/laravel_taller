<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Amenity;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        return Room::with('amenities')->get(); // Lista rooms con amenities
    }

    public function store(StoreRoomRequest $request)
    {
        $room = Room::create($request->validated());
        return response()->json($room, 201);
    }
        
    public function show(Room $room)
    {
        return $room->load('amenities'); // Trae room con amenities
    }

    public function update(Request $request, Room $room)
    {
        $room->update($request->all());
        return response()->json($room);
    }

    public function destroy(Room $room)
    {
        $room->delete();
        return response()->json(null, 204);
    }

    // Relación amenities
    public function attachAmenity(Room $room, Amenity $amenity)
    {
        $room->amenities()->attach($amenity->id);
        return response()->json(['message' => 'Amenity attached successfully']);
    }

    public function detachAmenity(Room $room, Amenity $amenity)
    {
        $room->amenities()->detach($amenity->id);
        return response()->json(['message' => 'Amenity detached successfully']);
    }
}
