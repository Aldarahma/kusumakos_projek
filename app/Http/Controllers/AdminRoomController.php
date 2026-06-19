<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoomRequest;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminRoomController extends Controller
{
    /**
     * Display a listing of rooms with search & filter.
     */
    public function index(Request $request)
    {
        $query = Room::query();

        // Search by nama
        if ($search = $request->input('search')) {
            $query->where('nama', 'like', "%{$search}%");
        }

        // Filter by status
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $rooms = $query->latest()->paginate(10);

        // Stats
        $totalKamar  = Room::count();
        $tersedia    = Room::where('status', 'Tersedia')->count();
        $tidakTersedia = Room::where('status', 'Tidak Tersedia')->count();

        return view('admin.kamar', compact(
            'rooms',
            'totalKamar',
            'tersedia',
            'tidakTersedia'
        ));
    }

    /**
     * Store a newly created room.
     */
    public function store(RoomRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['nama']) . '-' . Str::random(5);

        // Handle image upload
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('rooms', 'public');
        } else {
            $data['gambar'] = 'kamar1.JPEG'; // default
        }

        Room::create($data);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Kamar berhasil ditambahkan.');
    }

    /**
     * Update the specified room.
     */
    public function update(RoomRequest $request, Room $room)
    {
        $data = $request->validated();

        // Only update slug if nama changed
        if ($data['nama'] !== $room->nama) {
            $data['slug'] = Str::slug($data['nama']) . '-' . Str::random(5);
        }

        // Handle image upload
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('rooms', 'public');
        }

        $room->update($data);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Kamar berhasil diperbarui.');
    }

    /**
     * Remove the specified room.
     */
    public function destroy(Room $room)
    {
        // Check if room has bookings
        if ($room->bookings()->exists()) {
            return redirect()->route('admin.rooms.index')
                ->with('error', 'Kamar tidak bisa dihapus karena masih memiliki riwayat pemesanan.');
        }

        $room->delete();

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Kamar berhasil dihapus.');
    }
}
