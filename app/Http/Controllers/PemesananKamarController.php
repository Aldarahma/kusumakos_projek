<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;

class PemesananKamarController extends Controller
{
    public function index()
    {
        $rooms = Room::where('status', 'Tersedia')->get();

        if ($rooms->isEmpty()) {
            return view('pemesanan-kamar', [
                'room' => null,
            ]);
        }

        // Default to first available room
        $room = $rooms->first();

        return view('pemesanan-kamar', compact('room'));
    }

    public function show(int $id)
    {
        $room = Room::findOrFail($id);

        return view('pemesanan-kamar', compact('room'));
    }
}
