<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RincianKamarController extends Controller
{
    public function index()
    {
        $rooms = Room::latest()->get();

        return view('rincian-kamar', compact('rooms'));
    }
}
