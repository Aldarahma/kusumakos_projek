@extends('layout.app1')
@section('content')

<style>
    .card-custom {
        background: #fff;
        border: none !important;
        border-radius: 15px !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }
    .section-title {
        font-size: 1.05rem; font-weight: 700; color: #2f5233;
    }
    .about-icon {
        width: 60px; height: 60px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem;
    }
    .about-icon.green  { background: #e8f5e9; color: #2e7d32; }
    .about-icon.blue   { background: #e3f2fd; color: #1565c0; }
    .about-icon.orange { background: #fff3e0; color: #e65100; }
</style>

<div class="row mb-4">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-body text-center p-5">
                <img src="{{ asset('assets/images/logo-kost.JPEG') }}" alt="Kusuma Kost"
                     style="max-width: 160px; margin-bottom: 20px; border-radius:12px;">
                <h4 class="section-title mb-2">Tentang Kusuma Kost</h4>
                <p class="text-muted" style="max-width: 600px; margin: 0 auto;">
                    Kusuma Kost adalah tempat kost yang nyaman dan strategis.
                    Kami menyediakan berbagai tipe kamar dengan fasilitas lengkap
                    dan harga yang terjangkau. Berlokasi di area yang dekat dengan
                    kampus dan pusat kota, Kusuma Kost menjadi pilihan tepat untuk
                    tempat tinggal Anda.
                </p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card card-custom h-100">
            <div class="card-body text-center p-4">
                <div class="about-icon green mx-auto mb-3"><i class="bi bi-geo-alt"></i></div>
                <h5 class="section-title">Alamat</h5>
                <p class="text-muted mb-0">Jl. Kusuma No. 123, Kota</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card card-custom h-100">
            <div class="card-body text-center p-4">
                <div class="about-icon blue mx-auto mb-3"><i class="bi bi-telephone"></i></div>
                <h5 class="section-title">Kontak</h5>
                <p class="text-muted mb-0">0812-3456-7890</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card card-custom h-100">
            <div class="card-body text-center p-4">
                <div class="about-icon orange mx-auto mb-3"><i class="bi bi-envelope"></i></div>
                <h5 class="section-title">Email</h5>
                <p class="text-muted mb-0">info@kusumakost.com</p>
            </div>
        </div>
    </div>
</div>

<div style="height:24px;"></div>

@endsection
