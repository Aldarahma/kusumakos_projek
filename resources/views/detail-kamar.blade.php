@extends('layout.app')

@section('content')
<div class="container-fluid">
    <div class="detail-card">
        <div class="row">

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

                // Kumpulkan gambar fasilitas tambahan
                $galleryImages = [
                    ['src' => $room->gambar, 'label' => 'Kamar'],
                    ['src' => $kmImage, 'label' => 'Kamar Mandi'],
                    ['src' => 'kasur.jpg', 'label' => 'Tempat Tidur'],
                ];

                if (in_array('TV LED', $fasilitas)) {
                    $galleryImages[] = ['src' => 'tv.jpg', 'label' => 'TV LED'];
                }

                if (in_array('AC', $fasilitas)) {
                    $galleryImages[] = ['src' => 'AC.jpg', 'label' => 'AC'];
                }

                $galleryImages[] = ['src' => 'wifi.jpg', 'label' => 'WiFi'];
            @endphp

            <!-- FOTO -->
            <div class="col-md-6">
                <div class="detail-img-main">
                    <img src="{{ asset('assets/images/' . $room->gambar) }}"
                         class="detail-img"
                         alt="{{ $room->nama }}">
                </div>

                <div class="gallery-mini">
                    @foreach($galleryImages as $img)
                    <div class="gallery-item">
                        <img src="{{ asset('assets/images/' . $img['src']) }}"
                             alt="{{ $img['label'] }}">
                        <span class="gallery-label">{{ $img['label'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- INFO -->
            <div class="col-md-6">

                <span class="{{ $room->status == 'Tidak Tersedia' ? 'status-merah' : 'status-hijau' }} d-inline-block mb-3">
                    {{ $room->status }}
                </span>

                <h1>{{ $room->nama }}</h1>

                <h2 class="harga-detail">
                    {{ $room->harga_format }}
                </h2>

                <p class="deskripsi-detail">
                    {{ $room->deskripsi }}
                </p>

                <h4>Fasilitas</h4>

                <div class="fasilitas-detail">
                    @foreach($fasilitas as $f)
                    <span>{{ $f }}</span>
                    @endforeach
                </div>

                <h4 class="mt-4">Informasi Kamar</h4>

                <ul class="info-kamar">
                    @foreach($informasi as $info)
                    <li>{{ $info }}</li>
                    @endforeach
                </ul>

                <div class="btn-group-detail">
                    @if($room->status == 'Tidak Tersedia')
                    <span class="btn-pesan btn-pesan-disabled">
                        Kamar Tidak Tersedia
                    </span>
                    @else
                    <a href="/pemesanan-kamar/{{ $room->id }}"
                        class="btn-pesan">
                        Pesan Sekarang
                    </a>
                    @endif

                    <a href="/daftar-kamar" class="btn-kembali">
                        Kembali
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection