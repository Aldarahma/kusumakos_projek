@extends('layout.app')
@section('content')
<div class="container-fluid">
    <div class="filter-section">
        <h2>
            Temukan Kamar yang sesuai kebutuhanmu
        </h2>
        <form action="{{ url('/daftar-kamar') }}" method="GET" class="filter-bar" id="filterForm">
            <span class="filter-label">
                Filter :
            </span>

            <!-- TYPE -->
            <select name="type" class="filter-box">
                <option value="" {{ $selectedType == '' ? 'selected' : '' }}>Semua Type</option>
                <option value="Premium" {{ $selectedType == 'Premium' ? 'selected' : '' }}>Premium</option>
                <option value="Deluxe" {{ $selectedType == 'Deluxe' ? 'selected' : '' }}>Deluxe</option>
                <option value="Standar" {{ $selectedType == 'Standar' ? 'selected' : '' }}>Standar</option>
                <option value="VIP" {{ $selectedType == 'VIP' ? 'selected' : '' }}>VIP / Suite</option>
                <option value="Ekonomis" {{ $selectedType == 'Ekonomis' ? 'selected' : '' }}>Ekonomis</option>
            </select>

            <!-- HARGA -->
            <select name="harga" class="filter-box">
                <option value="" {{ $selectedPrice == '' ? 'selected' : '' }}>Semua Harga</option>
                <option value="murah" {{ $selectedPrice == 'murah' ? 'selected' : '' }}>Rp 700rb - 1,5 Juta</option>
                <option value="sedang" {{ $selectedPrice == 'sedang' ? 'selected' : '' }}>Rp 1,5 - 2,5 Juta</option>
                <option value="mahal" {{ $selectedPrice == 'mahal' ? 'selected' : '' }}>Rp 2,5 - 3,5 Juta</option>
            </select>

            <!-- FASILITAS -->
            <select name="fasilitas" class="filter-box">
                <option value="" {{ $selectedFasilitas == '' ? 'selected' : '' }}>Semua Fasilitas</option>
                <option value="ac" {{ $selectedFasilitas == 'ac' ? 'selected' : '' }}>AC</option>
                <option value="kipas" {{ $selectedFasilitas == 'kipas' ? 'selected' : '' }}>Kipas Angin</option>
            </select>

            <button type="submit" class="btn-filter-terapkan">Terapkan</button>
        </form>
    </div>
    @foreach($kamar as $item)
    <div class="kamar-list-card">
        <img src="{{ asset('assets/images/' . $item->gambar) }}">
        <div class="kamar-info">
            <div class="d-flex justify-content-between">
                <h3>{{ $item->nama }}</h3>
                <span class="{{ $item->status == 'Tidak Tersedia' ? 'status-merah' : 'status-hijau' }}">
                    {{ $item->status }}
                </span>
            </div>
            <p>
                {{ $item->deskripsi }}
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
                    {{ $item->harga_format }}
                </h4>

                <a href="/detail-kamar/{{ $item->id }}" class="btn-detail">
                    Lihat Detail
                </a>
            </div>
        </div>
    </div>
    @endforeach
    <!-- PAGINATION -->
    <div class="pagination-kamar">
        {{ $kamar->links('vendor.pagination.custom') }}
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('filterForm');
    const selects = form.querySelectorAll('select.filter-box');

    selects.forEach(function (select) {
        select.addEventListener('change', function () {
            form.submit();
        });
    });
});
</script>
@endpush