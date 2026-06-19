@extends('layout.app1')
@section('content')
<div class="container-fluid">
    <div class="filter-section">
        <h2>
            Temukan Kamar yang sesuai kebutuhanmu
        </h2>
        <div class="filter-bar">
            <span class="filter-label">
                Filter :
            </span>
            <!-- TYPE -->
            <div class="filter-box">
                <span>Semua Type</span>
                <i class="bi bi-chevron-up"></i>

            </div>
            <!-- HARGA -->
            <div class="filter-box">
                <span>Harga</span>
                <i class="bi bi-chevron-up"></i>
            </div>
            <!-- AC -->
            <div class="filter-box">
                <span>Kipas/AC</span>
                <i class="bi bi-chevron-up"></i>
            </div>
        </div>
    </div>
    @foreach($kamar as $item)
    <div class="kamar-list-card">
        <img src="{{ asset('assets/images/' . $item['gambar']) }}">
        <div class="kamar-info">
            <div class="d-flex justify-content-between">
                <h3>{{ $item['nama'] }}</h3>
                <span class="{{ $item['status'] == 'Tidak Tersedia' ? 'status-merah' : 'status-hijau' }}">
                    {{ $item['status'] }}
                </span>
            </div>
            <p>
                Kamar premium dengan fasilitas terbaik
            </p>
            <div class="fasilitas-kamar">
                <div class="fasilitas-group">
                    <img src="{{ asset('assets/images/ac.JPG') }}">
                    <span>AC</span>
                </div>
                <div class="fasilitas-group">
                    <img src="{{ asset('assets/images/wifi.JPG') }}">
                    <span>WiFi</span>
                </div>
                <div class="fasilitas-group">
                    <img src="{{ asset('assets/images/km.JPG') }}">
                    <span>KM DALAM</span>
                </div>
                <div class="fasilitas-group">
                    <img src="{{ asset('assets/images/tv.JPG') }}">
                    <span>TV</span>
                </div>
            </div>
            <div class="kamar-footer">
                <h4 class="harga">
                    {{ $item['harga'] }}
                </h4>

                <a href="/detail-kamar/{{ $item['id'] }}" class="btn-detail">
                    Lihat Detail
                </a>
            </div>
        </div>
    </div>
    @endforeach
    <!-- PAGINATION -->
    <div class="pagination-kamar">
        <button class="page-arrow">
            &lt;
        </button>
        <button class="page-number active">
            1
        </button>
        <button class="page-number">
            2
        </button>
        <button class="page-number">
            3
        </button>
        <button class="page-number">
            4
        </button>
        <button class="page-arrow">
            &gt;
        </button>
    </div>
</div>
@endsection