@extends('layout.app')
@section('content')
<div class="container-fluid">
    <h2 class="judul-rincian">
        Rincian Kamar
    </h2>
    <div class="row">
        @foreach($rooms as $room)
        @php
            // Tentukan gambar kamar mandi berdasarkan nama kamar
            $kmImage = 'km.jpg';
            if (str_contains($room->nama, 'Premium') || str_contains($room->nama, 'VIP') || str_contains($room->nama, 'Suite') || str_contains($room->nama, 'Studio') || str_contains($room->nama, 'Executive')) {
                $kmImage = 'km-premium.jpeg';
            } elseif (str_contains($room->nama, 'Deluxe')) {
                $kmImage = 'km-deluxe.jpeg';
            } elseif (str_contains($room->nama, 'Standar') || str_contains($room->nama, 'Ekonomi') || str_contains($room->nama, 'Ekonomis')) {
                $kmImage = 'km-standar.jpeg';
            }
        @endphp
        <div class="col-lg-4 col-md-6 col-12 mb-4">
            <div class="card-rincian-baru">
                <div class="card-header-rincian">
                    {{ $room->nama }}
                </div>
                <div class="card-foto-wrap">
                    <img
                        src="{{ asset('assets/images/' . $room->gambar) }}"
                        class="card-foto-kamar"
                        alt="{{ $room->nama }}">
                </div>
                <div class="card-foto-wrap">
                    <img
                        src="{{ asset('assets/images/' . $kmImage) }}"
                        class="card-foto-kamar"
                        alt="Kamar Mandi {{ $room->nama }}">
                </div>
                <div class="card-footer-rincian">
                    <a href="/detail-kamar/{{ $room->id }}" class="btn-lihat-detail">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection