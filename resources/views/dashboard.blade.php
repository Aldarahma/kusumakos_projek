@extends('layout.app')
@section('content')

@if(session('success'))
<div class="alert-konfirmasi" id="alertKonfirmasi">
    <div class="alert-konfirmasi-icon">
        <i class="bi bi-check-circle-fill"></i>
    </div>
    <div class="alert-konfirmasi-body">
        <h4>Pemesanan Berhasil! 🎉</h4>
        <p>{{ session('success') }}</p>
    </div>
    <button class="alert-konfirmasi-close" onclick="closeAlert()">
        <i class="bi bi-x-lg"></i>
    </button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-triangle-fill mr-1"></i>
    {{ session('error') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

<div class="row">
    <div class="row mt-4">
        <!-- BANNER -->
        <div class="col-md-12">
            <div class="banner-kost">
                <img src="/assets/images/banner-kos.JPEG">
                <!-- OVERLAY -->
                <div class="banner-overlay">
                    <h5>Selamat datang....!</h5>
                    <h1>Kusuma Kost</h1>
                    <p>
                        Temukan kamar kost terbaik dengan fasilitas
                        lengkap, lingkungan nyaman dan harga terjangkau.
                    </p>
                    <!-- FITUR -->
                    <div class="fitur-list">
                        <div class="fitur-item">
                            <img src="{{ asset('assets/images/fasilitas.JPG') }}"
                                class="fitur-icon">
                            <div>
                                <b>Fasilitas Lengkap</b>
                                <p>Kamar nyaman dan fasilitas memadai</p>
                            </div>
                        </div>
                        <div class="fitur-item">
                            <img src="{{ asset('assets/images/lokasi.JPG') }}"
                                class="fitur-icon">
                            <div>
                                <b>Lokasi Strategis</b>
                                <p>Dekat kampus dan pusat kota</p>
                            </div>
                        </div>
                        <div class="fitur-item">
                            <img src="{{ asset('assets/images/lokasi.JPG') }}"
                                class="fitur-icon">
                            <div>
                                <b>Keamanan 24 Jam</b>
                                <p>Lingkungan aman dan CCTV</p>
                            </div>
                        </div>
                        <div class="fitur-item">
                            <img src="{{ asset('assets/images/harga.JPG') }}"
                                class="fitur-icon">
                            <div>
                                <b>Harga Terjangkau</b>
                                <p>Sesuai fasilitas yang didapatkan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- REKOMENDASI -->
<div class="row mt-4">
    <!-- KAMAR -->
    <div class="col-md-8">
        <div class="rekomendasi-box">
            <div class="rekom-header">
                <h3>Rekomendasi Kamar</h3>
                <a href="/daftar-kamar">
                    Lihat Semua
                </a>
            </div>
            <div class="rekom-list">
                <!-- CARD -->
                <div class="kamar-card">
                    <img src="/assets/images/kamar1.JPEG">
                    <h5>Kamar Premium</h5>
                    <div class="fasilitas-kamar">
                        <img src="{{ asset('assets/images/ac.JPG') }}" class="fasilitas-icon">
                        <span>AC</span>
                        <img src="{{ asset('assets/images/wifi.JPG') }}" class="fasilitas-icon">
                        <span>WiFi</span>
                    </div>
                    <p>Rp. 3.500.000 / bulan</p>
                    <a href="/detail-kamar/1" class="btn-detail">Lihat Detail</a>
                </div>
                <!-- CARD -->
                <div class="kamar-card">
                    <img src="/assets/images/kamar2.JPEG">
                    <h5>Kamar Deluxe</h5>
                    <div class="fasilitas-kamar">
                        <img src="{{ asset('assets/images/ac.JPG') }}" class="fasilitas-icon">
                        <span>AC</span>
                        <img src="{{ asset('assets/images/wifi.JPG') }}" class="fasilitas-icon">
                        <span>WiFi</span>
                    </div>
                    <p>Rp. 1.800.000 / bulan</p>
                    <a href="/detail-kamar/2" class="btn-detail">Lihat Detail</a>
                </div>
                <!-- CARD -->
                <div class="kamar-card">
                    <img src="/assets/images/kamar3.JPEG">
                    <h5>Kamar Standar</h5>
                    <div class="fasilitas-kamar">
                        <img src="{{ asset('assets/images/ac.JPG') }}" class="fasilitas-icon">
                        <span>AC</span>
                        <img src="{{ asset('assets/images/wifi.JPG') }}" class="fasilitas-icon">
                        <span>WiFi</span>
                    </div>
                    <p>Rp. 850.000 / bulan</p>
                    <a href="/detail-kamar/3" class="btn-detail">Lihat Detail</a>
                </div>
            </div>
        </div>
    </div>
    <!-- KANAN -->
    <div class="col-md-4">
        <div class="info-box">
            <img src="/assets/images/logo-kost2.PNG">
            <h4>Mengapa Harus Kusuma Kost?</h4>
            <ul>
                <li>
                    <i class="bi bi-check-circle-fill"></i>
                    Kamar bersih dan nyaman
                </li>
                <li><i class="bi bi-check-circle-fill"></i>
                    Fasilitas lengkap
                </li>
                <li><i class="bi bi-check-circle-fill"></i>
                    Keamanan terjamin
                </li>
                <li><i class="bi bi-check-circle-fill"></i>
                    Harga terjangkau
                </li>
            </ul>
        </div>
    </div>
</div>
</div>

@push('scripts')
<script>
function closeAlert() {
    const alert = document.getElementById('alertKonfirmasi');
    if (!alert || !alert.parentNode) return;
    alert.style.animation = 'slideUp .4s ease forwards';
    setTimeout(() => alert.remove(), 400);
}

document.addEventListener('DOMContentLoaded', function () {
    const alert = document.getElementById('alertKonfirmasi');
    if (alert) {
        // Auto dismiss after 6 seconds
        setTimeout(() => {
            if (alert.parentNode) {
                closeAlert();
            }
        }, 6000);
    }
});
</script>
@endpush
@endsection