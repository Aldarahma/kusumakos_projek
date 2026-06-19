@extends('layout.app')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Riwayat Pemesanan</h4>
                <p class="text-muted">Daftar riwayat pemesanan kamar Anda.</p>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert" id="successAlert">
                    <i class="bi bi-check-circle-fill mr-1"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                @endif

                <!-- FILTER STATUS + EXPORT -->
                <div class="filter-riwayat">
                    <a href="{{ url('/riwayat') }}"
                       class="filter-riwayat-btn {{ !$statusFilter ? 'active' : '' }}">
                        Semua
                    </a>
                    <a href="{{ url('/riwayat?status=Menunggu+Konfirmasi') }}"
                       class="filter-riwayat-btn {{ $statusFilter == 'Menunggu Konfirmasi' ? 'active' : '' }}">
                        <span class="dot dot-warning"></span> Menunggu
                    </a>
                    <a href="{{ url('/riwayat?status=Diproses') }}"
                       class="filter-riwayat-btn {{ $statusFilter == 'Diproses' ? 'active' : '' }}">
                        <span class="dot dot-info"></span> Diproses
                    </a>
                    <a href="{{ url('/riwayat?status=Selesai') }}"
                       class="filter-riwayat-btn {{ $statusFilter == 'Selesai' ? 'active' : '' }}">
                        <span class="dot dot-success"></span> Selesai
                    </a>
                    <a href="{{ url('/riwayat?status=Dibatalkan') }}"
                       class="filter-riwayat-btn {{ $statusFilter == 'Dibatalkan' ? 'active' : '' }}">
                        <span class="dot dot-danger"></span> Dibatalkan
                    </a>
                    <a href="{{ $statusFilter ? url('/riwayat/pdf?status=' . urlencode($statusFilter)) : url('/riwayat/pdf') }}"
                       class="filter-riwayat-btn btn-export">
                        <i class="bi bi-file-pdf"></i> Export PDF
                    </a>
                </div>

                @forelse($bookings as $booking)
                @php
                    $stClass = match($booking->status) {
                        'Menunggu Konfirmasi' => 'st-warning',
                        'Diproses' => 'st-info',
                        'Selesai' => 'st-success',
                        'Dibatalkan' => 'st-danger',
                        default => 'st-secondary',
                    };
                    $room = $booking->room;
                @endphp
                <div class="riwayat-card">
                    <!-- GAMBAR KAMAR -->
                    <div class="riwayat-gambar">
                        <img src="{{ asset('assets/images/' . ($room->gambar ?? 'default.jpg')) }}"
                             alt="{{ $room->nama ?? 'Kamar' }}">
                        <div class="riwayat-badge-status {{ $stClass }}">
                            {{ $booking->status }}
                        </div>
                    </div>

                    <!-- INFO UTAMA -->
                    <div class="riwayat-info">
                        <div class="riwayat-header">
                            <div>
                                <h5>{{ $room->nama ?? 'Kamar tidak ditemukan' }}</h5>
                                <span class="riwayat-invoice">
                                    <i class="bi bi-receipt"></i> {{ $booking->invoice_format }}
                                </span>
                            </div>
                            <span class="riwayat-harga">{{ $booking->total_price_format }}</span>
                        </div>

                        <!-- FASILITAS -->
                        @if($room)
                        <div class="riwayat-fasilitas">
                            @foreach($room->fasilitas_list as $f)
                            <span class="riwayat-fas-item">{{ $f }}</span>
                            @endforeach
                        </div>
                        @endif

                        <!-- DETAIL BOOKING -->
                        <div class="riwayat-detail">
                            <div class="riwayat-detail-item">
                                <span class="label">Check In</span>
                                <span class="value">{{ \Carbon\Carbon::parse($booking->check_in_date)->isoFormat('DD MMM YYYY') }}</span>
                            </div>
                            <div class="riwayat-detail-item">
                                <span class="label">Durasi</span>
                                <span class="value">{{ $booking->duration }} Bulan</span>
                            </div>
                            <div class="riwayat-detail-item">
                                <span class="label">Tanggal Pesan</span>
                                <span class="value">{{ $booking->created_at->isoFormat('DD MMM YYYY, HH:mm') }}</span>
                            </div>
                            <div class="riwayat-detail-item">
                                <span class="label">Pembayaran</span>
                                <span class="value">{{ $booking->payment_method ?? '-' }}</span>
                            </div>
                        </div>

                        <!-- PEMBAYARAN (khusus Menunggu Konfirmasi) -->
                        @if($booking->status == 'Menunggu Konfirmasi')
                        <div class="riwayat-pembayaran">
                            <div class="bayar-header">
                                <i class="bi bi-bank"></i>
                                <span>Transfer ke rekening berikut:</span>
                            </div>
                            <div class="bayar-rekening">
                                <div class="rek-item">
                                    <span class="rek-label">Bank</span>
                                    <span class="rek-value">BCA</span>
                                </div>
                                <div class="rek-item">
                                    <span class="rek-label">No. Rekening</span>
                                    <span class="rek-value rek-nomor">1234567890</span>
                                </div>
                                <div class="rek-item">
                                    <span class="rek-label">Atas Nama</span>
                                    <span class="rek-value">Kusuma Kost</span>
                                </div>
                            </div>

                            @if($booking->payment_proof)
                            <div class="bayar-status">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <span>Bukti sudah diupload — menunggu verifikasi admin</span>
                            </div>
                            <button type="button" class="btn-bayar-upload" data-toggle="modal" data-target="#modalUpload{{ $booking->id }}">
                                <i class="bi bi-pencil"></i> Ganti Bukti
                            </button>
                            @else
                            <button type="button" class="btn-bayar-upload" data-toggle="modal" data-target="#modalUpload{{ $booking->id }}">
                                <i class="bi bi-cloud-upload"></i> Upload Bukti Transfer
                            </button>
                            @endif

                            <button type="button" class="btn-batal" data-toggle="modal" data-target="#modalBatal{{ $booking->id }}">
                                <i class="bi bi-x-circle"></i> Batalkan
                            </button>
                        </div>
                        @endif

                        <!-- ULASAN (khusus Selesai) -->
                        @if($booking->status == 'Selesai')
                        @php
                            $userReview = $booking->room ? \App\Models\Review::where('user_id', Auth::id())
                                ->where('room_id', $booking->room_id)
                                ->first() : null;
                        @endphp
                        <div class="riwayat-ulasan">
                            @if($userReview)
                            <div class="ulasan-sudah">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-star-fill text-warning"></i>
                                    <span style="font-weight:600;">Ulasan Anda:</span>
                                    <span class="star-rating-display">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $userReview->rating)
                                            <i class="bi bi-star-fill" style="color:#ffc107;font-size:0.85rem;"></i>
                                            @else
                                            <i class="bi bi-star" style="color:#ddd;font-size:0.85rem;"></i>
                                            @endif
                                        @endfor
                                    </span>
                                </div>
                                @if($userReview->komentar)
                                <p class="mt-1 mb-0" style="font-size:0.85rem;color:#666;font-style:italic;">
                                    "{{ $userReview->komentar }}"
                                </p>
                                @endif
                            </div>
                            @else
                            <button type="button" class="btn-ulasan" data-toggle="modal" data-target="#modalUlasan{{ $booking->id }}">
                                <i class="bi bi-star"></i> Beri Ulasan
                            </button>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-5">
                    <i class="bi bi-inbox" style="font-size: 48px; display: block; margin-bottom: 12px; color: #ddd;"></i>
                    <p class="mb-0">Belum ada data pemesanan.</p>
                </div>
                @endforelse

                @if($bookings->count() > 0)
                <div class="mt-3 text-muted text-right" style="font-size: 13px;">
                    Menampilkan {{ $bookings->count() }} pemesanan
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- MODALS -->
@foreach($bookings as $booking)
{{-- MODAL ULASAN (Selesai) --}}
@if($booking->status == 'Selesai')
@php
    $userReview = $booking->room ? \App\Models\Review::where('user_id', Auth::id())
        ->where('room_id', $booking->room_id)
        ->first() : null;
@endphp
@if(!$userReview)
<div class="modal fade" id="modalUlasan{{ $booking->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border:none;border-radius:16px;">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" style="color:#2f5233;">
                    <i class="bi bi-star-fill text-warning mr-1"></i> Beri Ulasan
                </h5>
                <button type="button" class="close" data-dismiss="modal" style="font-size:1.8rem;">&times;</button>
            </div>
            <form action="{{ route('ulasan.store') }}" method="POST">
                @csrf
                <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                <input type="hidden" name="rating" id="ratingInput{{ $booking->id }}" value="5">
                <div class="modal-body text-center py-2">
                    <p class="text-muted mb-2">
                        <strong>{{ $booking->room->nama ?? '-' }}</strong><br>
                        {{ $booking->invoice_format }}
                    </p>

                    {{-- Star Rating --}}
                    <div class="star-input mb-3" id="starInput{{ $booking->id }}">
                        @for($i = 1; $i <= 5; $i++)
                        <i class="bi bi-star-fill star-btn" data-value="{{ $i }}" data-id="{{ $booking->id }}" style="font-size:2rem;cursor:pointer;color:#ddd;transition:color .2s;"></i>
                        @endfor
                    </div>
                    <div class="star-label mb-3" id="starLabel{{ $booking->id }}" style="font-weight:600;color:#2f5233;">Sangat Baik</div>

                    {{-- Judul --}}
                    <div class="form-group text-left">
                        <label class="small text-muted fw-bold mb-1">Judul (opsional)</label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: Kamar nyaman dan bersih" style="border-radius:10px;border:1.5px solid #e0e0e0;padding:10px 14px;">
                    </div>

                    {{-- Komentar --}}
                    <div class="form-group text-left">
                        <label class="small text-muted fw-bold mb-1">Komentar (opsional)</label>
                        <textarea name="komentar" class="form-control" rows="3" placeholder="Tulis pengalaman Anda menginap di sini..." style="border-radius:10px;border:1.5px solid #e0e0e0;padding:10px 14px;"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 justify-content-center pb-4">
                    <button type="button" class="btn btn-secondary px-4" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn" style="background:#4caf50;color:#fff;border-radius:8px;padding:8px 24px;font-weight:600;">
                        <i class="bi bi-send mr-1"></i> Kirim Ulasan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endif

@if($booking->status == 'Menunggu Konfirmasi')
<!-- MODAL UPLOAD BUKTI -->
<div class="modal fade" id="modalUpload{{ $booking->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Bukti Transfer</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('booking.upload-proof', $booking->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <p class="mb-1"><strong>{{ $booking->room->nama ?? '-' }}</strong></p>
                        <p class="text-muted mb-0">{{ $booking->invoice_format }}</p>
                        <p class="text-muted">Total: {{ $booking->total_price_format }}</p>
                    </div>

                    <div class="upload-area" onclick="this.querySelector('input[type=file]').click()">
                        <i class="bi bi-cloud-upload"></i>
                        <p>Klik atau tarik file ke sini</p>
                        <small>Format: JPG/PNG, maks 2MB</small>
                        <input type="file" name="payment_proof" accept="image/jpeg,image/png" required
                               style="display:none;">
                    </div>
                    <div id="preview{{ $booking->id }}" class="upload-preview" style="display:none;">
                        <img id="previewImg{{ $booking->id }}" src="" alt="Preview">
                        <button type="button" class="btn-remove-preview">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                    @error('payment_proof')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="modal-footer border-0 justify-content-center pb-4">
                    <button type="button" class="btn btn-secondary px-4" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-cloud-upload"></i> Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL BATAL -->
<div class="modal fade" id="modalBatal{{ $booking->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Batalkan Pemesanan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="modal-icon-batal mb-3">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <h5>Yakin ingin membatalkan pemesanan ini?</h5>
                <p class="text-muted mb-0">
                    <strong>{{ $booking->room->nama ?? '-' }}</strong><br>
                    {{ \Carbon\Carbon::parse($booking->check_in_date)->isoFormat('DD MMM YYYY') }} — {{ $booking->duration }} Bulan<br>
                    {{ $booking->total_price_format }}
                </p>
            </div>
            <div class="modal-footer justify-content-center border-0 pb-4">
                <button type="button" class="btn btn-secondary px-4" data-dismiss="modal">Tidak</button>
                <form action="{{ route('booking.cancel', $booking->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-danger px-4">Ya, Batalkan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@endforeach

<style>
/* =========================
   STATUS BADGE (on image)
========================= */
.riwayat-card {
    display: flex;
    gap: 20px;
    background: #fff;
    border: 1px solid #eee;
    border-radius: 16px;
    padding: 16px;
    margin-bottom: 16px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    transition: box-shadow .25s ease, transform .25s ease;
}
.riwayat-card:hover {
    box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    transform: translateY(-2px);
}

/* GAMBAR */
.riwayat-gambar {
    position: relative;
    width: 220px;
    min-width: 220px;
    height: 160px;
    border-radius: 12px;
    overflow: hidden;
    flex-shrink: 0;
}
.riwayat-gambar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .3s ease;
}
.riwayat-card:hover .riwayat-gambar img {
    transform: scale(1.06);
}

/* BADGE ON IMAGE */
.riwayat-badge-status {
    position: absolute;
    top: 10px;
    left: 10px;
    padding: 4px 12px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.3px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.12);
}
.st-warning {
    background: #ffc107;
    color: #856404;
}
.st-info {
    background: #17a2b8;
    color: #fff;
}
.st-success {
    background: #28a745;
    color: #fff;
}
.st-danger {
    background: #dc3545;
    color: #fff;
}
.st-secondary {
    background: #6c757d;
    color: #fff;
}

/* INFO */
.riwayat-info {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.riwayat-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
}
.riwayat-header h5 {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    color: #222;
}
.riwayat-invoice {
    font-size: 12px;
    color: #888;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    margin-top: 2px;
    text-decoration: none;
    transition: color .2s ease;
}
.riwayat-invoice:hover {
    color: #5f8f3d;
    text-decoration: underline;
}
.riwayat-invoice i {
    font-size: 13px;
}
.riwayat-harga {
    font-size: 16px;
    font-weight: 700;
    color: #5f8f3d;
    white-space: nowrap;
}

/* FASILITAS */
.riwayat-fasilitas {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}
.riwayat-fas-item {
    background: #eef3ec;
    color: #3d6b42;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
}

/* DETAIL ROW */
.riwayat-detail {
    display: flex;
    flex-wrap: wrap;
    gap: 8px 24px;
    margin-top: 4px;
}
.riwayat-detail-item {
    display: flex;
    flex-direction: column;
    gap: 1px;
}
.riwayat-detail-item .label {
    font-size: 11px;
    color: #999;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}
.riwayat-detail-item .value {
    font-size: 14px;
    font-weight: 600;
    color: #333;
}
.riwayat-detail-item .value.harga {
    color: #5f8f3d;
}

/* TOMBOL BATAL */
.btn-batal {
    padding: 6px 16px;
    border-radius: 8px;
    border: 1.5px solid #ffcdd2;
    background: #fff;
    color: #dc3545;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all .2s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-batal:hover {
    background: #dc3545;
    border-color: #dc3545;
    color: white;
}

/* Filter Riwayat */
.filter-riwayat {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 20px;
}
.filter-riwayat-btn {
    padding: 8px 18px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    color: #666;
    background: #f0f0f0;
    transition: all .2s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.filter-riwayat-btn:hover {
    background: #e0e0e0;
    color: #333;
    text-decoration: none;
}
.filter-riwayat-btn.active {
    background: #2f5233;
    color: white;
}
.filter-riwayat-btn.active:hover {
    background: #3d6b42;
}
.btn-export {
    margin-left: auto;
    background: #fff0e0;
    color: #d4760a;
}
.btn-export:hover {
    background: #d4760a;
    color: white;
}

/* Dot Indicators */
.dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
}
.dot-warning { background: #ffc107; }
.dot-info { background: #17a2b8; }
.dot-success { background: #28a745; }
.dot-danger { background: #dc3545; }

/* Modal Icon */
.modal-icon-batal {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: #fff3cd;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}
.modal-icon-batal i {
    font-size: 34px;
    color: #856404;
}

/* =========================
   ULASAN SECTION
========================= */
.riwayat-ulasan {
    margin-top: auto;
    padding-top: 10px;
    border-top: 1px solid #f0f0f0;
}

.btn-ulasan {
    padding: 8px 20px;
    border-radius: 8px;
    border: 1.5px solid #ffc107;
    background: #fff8e1;
    color: #f57f17;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all .2s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-ulasan:hover {
    background: #ffc107;
    border-color: #ffc107;
    color: #333;
    text-decoration: none;
}

.ulasan-sudah {
    background: #fafff7;
    border: 1px solid #e8f5e9;
    border-radius: 10px;
    padding: 10px 14px;
}

.gap-2 { gap: 8px; }

/* =========================
   PEMBAYARAN SECTION
========================= */
.riwayat-pembayaran {
    margin-top: auto;
    padding-top: 10px;
    border-top: 1px solid #f0f0f0;
}
.bayar-header {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 600;
    color: #2f5233;
    margin-bottom: 8px;
}
.bayar-header i {
    font-size: 18px;
}
.bayar-rekening {
    background: #f8fbf6;
    border: 1px solid #e8f0e0;
    border-radius: 10px;
    padding: 10px 14px;
    margin-bottom: 10px;
    display: flex;
    flex-wrap: wrap;
    gap: 4px 24px;
}
.rek-item {
    display: flex;
    flex-direction: column;
}
.rek-label {
    font-size: 10px;
    color: #999;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}
.rek-value {
    font-size: 14px;
    font-weight: 700;
    color: #333;
}
.rek-nomor {
    font-size: 16px;
    color: #2f5233;
    letter-spacing: 1px;
    cursor: pointer;
}
.bayar-status {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    color: #155724;
    background: #d4edda;
    border-radius: 8px;
    padding: 6px 12px;
    margin-bottom: 8px;
}
.btn-bayar-upload {
    padding: 6px 16px;
    border-radius: 8px;
    border: 1.5px solid #c8e6c9;
    background: #fff;
    color: #2e7d32;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all .2s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-right: 8px;
}
.btn-bayar-upload:hover {
    background: #2e7d32;
    border-color: #2e7d32;
    color: white;
}

/* Upload Area Modal */
.upload-area {
    border: 2px dashed #c8e6c9;
    border-radius: 12px;
    padding: 30px 20px;
    text-align: center;
    cursor: pointer;
    transition: all .25s ease;
    background: #fafff7;
}
.upload-area:hover {
    border-color: #4caf50;
    background: #f0fae8;
}
.upload-area i {
    font-size: 36px;
    color: #81c784;
    display: block;
    margin-bottom: 8px;
}
.upload-area p {
    margin: 0;
    font-size: 14px;
    font-weight: 600;
    color: #333;
}
.upload-area small {
    color: #999;
}
.upload-preview {
    position: relative;
    margin-top: 12px;
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #eee;
}
.upload-preview img {
    width: 100%;
    max-height: 300px;
    object-fit: contain;
    display: block;
}
.btn-remove-preview {
    position: absolute;
    top: 8px;
    right: 8px;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    border: none;
    background: rgba(0,0,0,0.5);
    color: white;
    font-size: 16px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
}
.btn-remove-preview:hover {
    background: rgba(0,0,0,0.7);
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .riwayat-card {
        flex-direction: column;
    }
    .riwayat-gambar {
        width: 100%;
        min-width: unset;
        height: 180px;
    }
    .riwayat-header {
        flex-direction: column;
    }
    .riwayat-detail {
        gap: 8px 16px;
    }
}
</style>

@push('scripts')
<script>
// ── Toast Notification (SweetAlert-style) ──
document.addEventListener('DOMContentLoaded', function () {
    const alert = document.getElementById('successAlert');
    if (alert) {
        // Auto dismiss after 5 seconds with slide animation
        setTimeout(() => {
            alert.style.transition = 'all 0.4s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-20px)';
            setTimeout(() => { alert.remove(); }, 400);
        }, 5000);
    }
});

function previewFile(input, id) {
    const file = input.files[0];
    if (!file) return;

    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran file maksimal 2MB. Pilih file yang lebih kecil.');
        input.value = '';
        return;
    }

    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('previewImg' + id).src = e.target.result;
        document.getElementById('preview' + id).style.display = 'block';
        input.closest('.upload-area').style.display = 'none';
    };
    reader.readAsDataURL(file);
}

function removeFile(id) {
    document.getElementById('preview' + id).style.display = 'none';
    document.getElementById('previewImg' + id).src = '';
    const area = document.querySelector('#modalUpload' + id + ' .upload-area');
    if (area) {
        area.style.display = 'block';
        const fileInput = area.querySelector('input[type="file"]');
        if (fileInput) fileInput.value = '';
    }
}

document.querySelectorAll('.upload-area').forEach(function(area) {
    area.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.style.borderColor = '#4caf50';
        this.style.background = '#f0fae8';
    });
    area.addEventListener('dragleave', function(e) {
        this.style.borderColor = '#c8e6c9';
        this.style.background = '#fafff7';
    });
    area.addEventListener('drop', function(e) {
        e.preventDefault();
        this.style.borderColor = '#c8e6c9';
        this.style.background = '#fafff7';
        const input = this.querySelector('input[type="file"]');
        if (input && e.dataTransfer.files.length) {
            input.files = e.dataTransfer.files;
            const modal = this.closest('.modal');
            const id = modal ? modal.id.replace('modalUpload', '') : '';
            if (id) previewFile(input, id);
        }
    });
});

// ── Event delegation: file input change (upload bukti) ──
document.addEventListener('change', function(e) {
    if (e.target.matches('.modal input[type="file"]')) {
        const modal = e.target.closest('[id^="modalUpload"]');
        if (modal) {
            const id = modal.id.replace('modalUpload', '');
            if (id) previewFile(e.target, id);
        }
    }
});

document.addEventListener('click', function(e) {
    const btn = e.target.closest('.btn-remove-preview');
    if (btn) {
        const modal = btn.closest('.modal');
        const id = modal ? modal.id.replace('modalUpload', '') : '';
        if (id) removeFile(id);
    }
});

// ── STAR RATING untuk modal ulasan ──
document.addEventListener('DOMContentLoaded', function () {
    const starLabels = {
        1: 'Sangat Buruk',
        2: 'Buruk',
        3: 'Cukup',
        4: 'Baik',
        5: 'Sangat Baik'
    };

    // Pre-fill all star inputs with default value (5)
    document.querySelectorAll('.star-input').forEach(function(container) {
        const stars = container.querySelectorAll('.star-btn');
        const id = stars[0]?.getAttribute('data-id');
        const labelEl = document.getElementById('starLabel' + id);
        const inputEl = document.getElementById('ratingInput' + id);
        const defaultVal = parseInt(inputEl?.value || 5);

        // Pre-fill stars based on default value
        stars.forEach(function(s, idx) {
            s.style.color = idx < defaultVal ? '#ffc107' : '#ddd';
        });
        if (labelEl) labelEl.textContent = starLabels[defaultVal] || '';

        stars.forEach(function(star) {
            // Hover
            star.addEventListener('mouseenter', function() {
                const val = parseInt(this.getAttribute('data-value'));
                stars.forEach(function(s, idx) {
                    s.style.color = idx < val ? '#ffc107' : '#ddd';
                });
                if (labelEl) labelEl.textContent = starLabels[val] || '';
            });

            // Click
            star.addEventListener('click', function() {
                const val = parseInt(this.getAttribute('data-value'));
                if (inputEl) inputEl.value = val;
                if (labelEl) labelEl.textContent = starLabels[val] || '';
                stars.forEach(function(s, idx) {
                    s.style.color = idx < val ? '#ffc107' : '#ddd';
                });
            });
        });

        // Reset on mouse leave (to selected rating)
        container.addEventListener('mouseleave', function() {
            const selectedVal = parseInt(inputEl?.value || 5);
            stars.forEach(function(s, idx) {
                s.style.color = idx < selectedVal ? '#ffc107' : '#ddd';
            });
            if (labelEl) labelEl.textContent = starLabels[selectedVal] || '';
        });
    });
});
</script>
@endpush
@endsection
