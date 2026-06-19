@extends('layout.app')
@section('content')

@php
$reviews = \App\Models\Review::with('user')
    ->latest()
    ->take(6)
    ->get();
@endphp

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center">
                <img src="{{ asset('assets/images/logo-kost.JPEG') }}" alt="Kusuma Kost" style="max-width: 200px; margin-bottom: 20px;">
                <h4 class="card-title">Tentang Kusuma Kost</h4>
                <p class="text-muted" style="max-width: 600px; margin: 0 auto;">
                    Kusuma Kost adalah tempat kost yang nyaman dan strategis. 
                    Kami menyediakan berbagai tipe kamar dengan fasilitas lengkap 
                    dan harga yang terjangkau. Berlokasi di area yang dekat dengan 
                    kampus dan pusat kota, Kusuma Kost menjadi pilihan tepat untuk 
                    tempat tinggal Anda.
                </p>
                <hr class="my-4" style="max-width: 400px; margin: 20px auto;">
                <div class="row">
                    <div class="col-md-4">
                        <h5><i class="bi bi-geo-alt"></i> Alamat</h5>
                        <p class="text-muted">Jl. Kusuma No. 123, Kota</p>
                    </div>
                    <div class="col-md-4">
                        <h5><i class="bi bi-telephone"></i> Kontak</h5>
                        <p class="text-muted">0812-3456-7890</p>
                    </div>
                    <div class="col-md-4">
                        <h5><i class="bi bi-envelope"></i> Email</h5>
                        <p class="text-muted">info@kusumakost.com</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
