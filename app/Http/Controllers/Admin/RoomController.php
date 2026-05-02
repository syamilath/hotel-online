<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    // 1. Menampilkan daftar kamar di panel admin
    public function index()
    {
        $rooms = Room::with('type')->get();
        return view('be.rooms.index', compact('rooms'));
    }

    // 2. Menampilkan form tambah kamar
    public function create()
    {
        $roomTypes = RoomType::all(); 
        return view('be.rooms.create', compact('roomTypes'));
    }

    // 3. Menyimpan data kamar baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_number' => 'required|unique:rooms',
            'status' => 'required|in:available,occupied,maintenance',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $path = $image->storeAs('rooms', $imageName, 'public');
            $data['image'] = $path;
        }

        Room::create($data);
        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil ditambahkan!');
    }

    // 4. Menampilkan detail kamar
    public function show(Room $room)
    {
        return view('be.rooms.show', compact('room'));
    }

    // 5. Menampilkan form edit kamar
    public function edit(Room $room)
    {
        $roomTypes = RoomType::all();
        return view('be.rooms.edit', compact('room', 'roomTypes'));
    }

    // 6. Update data kamar
    public function update(Request $request, Room $room)
    {
        $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_number' => 'required|unique:rooms,room_number,' . $room->id,
            'status' => 'required|in:available,occupied,maintenance',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($room->image && Storage::disk('public')->exists($room->image)) {
                Storage::disk('public')->delete($room->image);
            }

            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $path = $image->storeAs('rooms', $imageName, 'public');
            $data['image'] = $path;
        }

        $room->update($data);
        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil diupdate!');
    }

    // 7. Hapus kamar
    public function destroy(Room $room)
    {
        // Delete image if exists
        if ($room->image && Storage::disk('public')->exists($room->image)) {
            Storage::disk('public')->delete($room->image);
        }

        $room->delete();
        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil dihapus!');
    }
}
