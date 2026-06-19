@extends('layout.app')
@section('content')
<div class="container-fluid">
    <!-- STEP -->
    <div class="step-wrapper">
        <div class="step active">
            <div class="step-circle">1</div>
            <p>Pilih kamar</p>
        </div>
        <div class="step">
            <div class="step-circle">2</div>
            <p>Data Penyewa</p>
        </div>
        <div class="step">
            <div class="step-circle">3</div>
            <p>Pembayaran</p>
        </div>
        <div class="step">
            <div class="step-circle">4</div>
            <p>Selesai</p>
        </div>
    </div>

    @if(!$room)
    <div class="alert alert-warning text-center">
        <h4>Tidak ada kamar tersedia saat ini</h4>
        <p>Silakan cek kembali nanti atau hubungi admin.</p>
        <a href="/daftar-kamar" class="btn btn-primary mt-2">Lihat Kamar</a>
    </div>
    @else

    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error){{ $error }}<br>@endforeach
    </div>
    @endif

    @auth
    <form action="{{ route('booking.store') }}" method="POST">
        @csrf
        <input type="hidden" name="room_id" value="{{ $room->id }}">
        <input type="hidden" id="harga-data" value="{{ $room->harga ?? 0 }}">
        <div class="card-pemesanan">
            <div class="left-pemesanan">
                <img src="{{ asset('assets/images/' . $room->gambar) }}" class="gambar-pemesanan">
                <div class="ringkasan-card">
                    <h3>Ringkasan Pemesanan</h3>
                    <div class="ringkasan-item">
                        <span>Harga / bulan</span>
                        <span id="hargaBulan">{{ $room->harga_format }}</span>
                    </div>
                    <div class="ringkasan-item">
                        <span>Durasi</span>
                        <span id="durasiText">-</span>
                    </div>
                    <hr>
                    <div class="ringkasan-total">
                        <span>Total Pembayaran</span>
                        <span id="totalHarga">Rp. 0</span>
                    </div>
                </div>
            </div>
            <div class="right-pemesanan">
                <h2>{{ $room->nama }}</h2>
                <p class="deskripsi">{{ $room->deskripsi }}</p>
                <h3 class="harga-pesan">{{ $room->harga_format }}</h3>
                <div class="form-pesan">
                    <h3>Pilih Tanggal Durasi</h3>
                    <label>Tanggal Masuk :</label>
                    <div class="input-box">
                        <input type="date" name="check_in_date" class="form-control" min="{{ date('Y-m-d') }}" required>
                        <i class="bi bi-calendar3"></i>
                    </div>
                    <label>Durasi Sewa :</label>
                    <div class="input-box">
                        <select name="duration" id="durationSelect" class="form-control" required>
                            <option value="">Pilih Durasi</option>
                            @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}">{{ $i }} Bulan</option>
                            @endfor
                        </select>
                        <i class="bi bi-chevron-down"></i>
                    </div>
                    <div class="info-box">
                        Informasi:<br>
                        Minimal Sewa 1 Bulan<br>
                        Perpanjang dapat dilakukan sebelum masa sewa habis
                    </div>
                    <button type="submit" class="btn-konfirmasi">Konfirmasi</button>
                </div>
            </div>
        </div>
    </form>
    @else
    <div class="card-pemesanan">
        <div class="left-pemesanan">
            <img src="{{ asset('assets/images/' . $room->gambar) }}" class="gambar-pemesanan">
            <div class="ringkasan-card">
                <h3>Ringkasan Pemesanan</h3>
                <div class="ringkasan-item">
                    <span>Harga / bulan</span>
                    <span>{{ $room->harga_format }}</span>
                </div>
                <div class="ringkasan-item">
                    <span>Durasi</span>
                    <span>-</span>
                </div>
                <hr>
                <div class="ringkasan-total">
                    <span>Total Pembayaran</span>
                    <span>-</span>
                </div>
            </div>
        </div>
        <div class="right-pemesanan">
            <h2>{{ $room->nama }}</h2>
            <p class="deskripsi">{{ $room->deskripsi }}</p>
            <h3 class="harga-pesan">{{ $room->harga_format }}</h3>
            <div class="form-pesan">
                <h3>Pilih Tanggal Durasi</h3>
                <label>Tanggal Masuk :</label>
                <div class="input-box">
                    <input type="date" class="form-control" disabled>
                    <i class="bi bi-calendar3"></i>
                </div>
                <label>Durasi Sewa :</label>
                <div class="input-box">
                    <select class="form-control" disabled>
                        <option>Pilih Durasi</option>
                    </select>
                    <i class="bi bi-chevron-down"></i>
                </div>
                <div class="info-box">
                    Informasi:<br>
                    Minimal Sewa 1 Bulan<br>
                    Perpanjang dapat dilakukan sebelum masa sewa habis
                </div>
                <a href="/login" class="btn-konfirmasi btn-konfirmasi-link">Login untuk Memesan</a>
            </div>
        </div>
    </div>
    @endauth
    @endif
</div>

@auth
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const hargaEl = document.getElementById('harga-data');
    const harga = hargaEl ? parseInt(hargaEl.value) || 0 : 0;

    const durationSelect = document.getElementById('durationSelect');
    const durasiText = document.getElementById('durasiText');
    const totalHarga = document.getElementById('totalHarga');

    if (durationSelect) {
        durationSelect.addEventListener('change', function () {
            const durasi = parseInt(this.value) || 0;

            if (durasi > 0) {
                durasiText.textContent = durasi + ' Bulan';
                totalHarga.textContent = 'Rp. ' + (harga * durasi).toLocaleString('id-ID');
            } else {
                durasiText.textContent = '-';
                totalHarga.textContent = 'Rp. 0';
            }
        });
    }
});
</script>
@endpush
@endauth
@endsection
