<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class DaftarKamarController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::latest();

        // Filter by type (keyword in nama)
        if ($type = $request->query('type')) {
            $query->where('nama', 'like', "%{$type}%");
        }

        // Filter by price range (700.000 - 3.500.000)
        if ($price = $request->query('harga')) {
            switch ($price) {
                case 'murah':
                    $query->whereBetween('harga', [700000, 1500000]);
                    break;
                case 'sedang':
                    $query->whereBetween('harga', [1500000, 2500000]);
                    break;
                case 'mahal':
                    $query->where('harga', '>', 2500000);
                    break;
            }
        }

        // Filter by fasilitas (AC or Kipas Angin)
        if ($fasilitas = $request->query('fasilitas')) {
            if ($fasilitas === 'ac') {
                $query->where(function ($q) {
                    $q->where('nama', 'like', '%Premium%')
                      ->orWhere('nama', 'like', '%Deluxe%')
                      ->orWhere('nama', 'like', '%VIP%')
                      ->orWhere('nama', 'like', '%Suite%')
                      ->orWhere('nama', 'like', '%Executive%')
                      ->orWhere('nama', 'like', '%Studio%');
                });
            } elseif ($fasilitas === 'kipas') {
                $query->where(function ($q) {
                    $q->where('nama', 'like', '%Standar%')
                      ->orWhere('nama', 'like', '%Ekonomis%');
                });
            }
        }

        $kamar = $query->paginate(3);

        // Pass current filter values to view for sticky selects
        $selectedType = $request->query('type', '');
        $selectedPrice = $request->query('harga', '');
        $selectedFasilitas = $request->query('fasilitas', '');

        return view('daftar-kamar', compact(
            'kamar',
            'selectedType',
            'selectedPrice',
            'selectedFasilitas'
        ));
    }

    public function show(int $id)
    {
        $room = Room::findOrFail($id);

        // Compute fasilitas from Room model accessor
        $fasilitas = $room->fasilitas_list;

        // Compute informasi umum kamar
        $informasi = [
            'Luas kamar: 4x5 meter',
            'Lantai 2 (akses tangga)',
            'Listrik token prabayar',
            'Air PDAM 24 jam',
            'Bebas biaya maintenance',
            'Akses 24 jam dengan kartu',
        ];

        return view('detail-kamar', compact('room', 'fasilitas', 'informasi'));
    }

}
