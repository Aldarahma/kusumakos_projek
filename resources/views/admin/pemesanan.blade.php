@extends('layout.app1')
@section('content')

<style>
    /* ============================================================
       PEMESANAN ADMIN – GREEN THEME
       ============================================================ */
    .card-custom {
        background: #fff;
        border: none !important;
        border-radius: 15px !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .card-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    }

    .text-hijau {
        color: #4caf50 !important;
    }

    .stat-icon-box {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        flex-shrink: 0;
    }

    .stat-icon-box.green {
        background: #e8f5e9;
        color: #2e7d32;
    }

    .stat-icon-box.blue {
        background: #e3f2fd;
        color: #1565c0;
    }

    .stat-icon-box.orange {
        background: #fff3e0;
        color: #e65100;
    }

    .stat-icon-box.purple {
        background: #f3e5f5;
        color: #6a1b9a;
    }

    .section-title {
        font-size: 1rem;
        font-weight: 700;
        color: #2f5233;
    }

    .btn-hijau {
        background: #4caf50 !important;
        border: none !important;
        color: #fff !important;
        border-radius: 8px !important;
        padding: 8px 20px;
        font-weight: 600;
        transition: background .2s;
    }

    .btn-hijau:hover {
        background: #43a047 !important;
    }

    .btn-hijau-outline {
        background: transparent;
        border: 1.5px solid #4caf50 !important;
        color: #4caf50 !important;
        border-radius: 8px !important;
        padding: 8px 20px;
        font-weight: 600;
        transition: all .2s;
    }

    .btn-hijau-outline:hover {
        background: #e8f5e9;
    }

    .btn-abu-outline {
        background: transparent;
        border: 1.5px solid #adb5bd !important;
        color: #6c757d !important;
        border-radius: 8px !important;
        padding: 8px 20px;
        font-weight: 600;
    }

    .btn-abu-outline:hover {
        background: #f8f9fa;
    }

    .btn-merah-outline {
        background: transparent;
        border: 1.5px solid #ef5350 !important;
        color: #ef5350 !important;
        border-radius: 8px !important;
        padding: 8px 20px;
        font-weight: 600;
        transition: all .2s;
    }

    .btn-merah-outline:hover {
        background: #ffebee;
    }

    .badge-kuning {
        background: #fff3cd !important;
        color: #856404 !important;
        border-radius: 50rem !important;
        padding: 4px 12px;
        font-weight: 600;
        font-size: 0.75rem;
    }

    .badge-hijau {
        background: #d4edda !important;
        color: #155724 !important;
        border-radius: 50rem !important;
        padding: 4px 12px;
        font-weight: 600;
        font-size: 0.75rem;
    }

    .badge-biru {
        background: #d1ecf1 !important;
        color: #0c5460 !important;
        border-radius: 50rem !important;
        padding: 4px 12px;
        font-weight: 600;
        font-size: 0.75rem;
    }

    .badge-merah {
        background: #f8d7da !important;
        color: #721c24 !important;
        border-radius: 50rem !important;
        padding: 4px 12px;
        font-weight: 600;
        font-size: 0.75rem;
    }

    /* ── Status Tabs ── */
    .status-tabs {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .status-tab {
        padding: 8px 20px;
        border-radius: 50rem;
        font-size: 0.85rem;
        font-weight: 600;
        border: 1.5px solid #e0e0e0;
        background: #fff;
        color: #666;
        cursor: pointer;
        transition: all .2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .status-tab:hover {
        background: #f5f5f5;
        text-decoration: none;
        color: #333;
    }

    .status-tab.active {
        background: #4caf50;
        border-color: #4caf50;
        color: #fff;
        box-shadow: 0 2px 8px rgba(76, 175, 80, 0.2);
    }

    .status-tab .count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 20px;
        height: 20px;
        border-radius: 50rem;
        padding: 0 6px;
        font-size: 0.7rem;
        font-weight: 700;
    }

    .status-tab.active .count {
        background: rgba(255, 255, 255, 0.25);
        color: #fff;
    }

    .status-tab:not(.active) .count {
        background: #e8e8e8;
        color: #666;
    }

    /* ── Avatar & Table ── */
    .avatar-inisial {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    .thumb-kamar {
        width: 48px;
        height: 48px;
        border-radius: 8px;
        object-fit: cover;
        background: #f0f0f0;
        flex-shrink: 0;
    }

    .table-pemesanan thead th {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #999;
        font-weight: 700;
        border-bottom: 2px solid #eef2ee;
        padding: 14px 12px;
    }

    .table-pemesanan tbody td {
        padding: 14px 12px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
    }

    .table-pemesanan tbody tr:hover {
        background: #fafff7;
    }

    .form-control-custom {
        border: 1.5px solid #e0e0e0;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 0.9rem;
        transition: border-color .2s;
    }

    .form-control-custom:focus {
        border-color: #4caf50;
        box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
        outline: none;
    }

    .empty-state {
        padding: 60px 20px;
        text-align: center;
    }

    .empty-state i {
        font-size: 3rem;
        color: #c8e6c9;
        margin-bottom: 16px;
    }

    .empty-state h5 {
        color: #558b2f;
        font-weight: 600;
    }

    .empty-state p {
        color: #aaa;
        font-size: 0.9rem;
    }

    .rounded-3 {
        border-radius: 8px;
    }

    /* ============================================================
       STAT CARD – Clickable Filter + UX
       ============================================================ */
    .stat-card {
        cursor: pointer !important;
        text-decoration: none !important;
        display: block;
        transition: all 0.3s ease;
        border: 2px solid transparent !important;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
    }

    .stat-card.active {
        border-color: #4caf50 !important;
        box-shadow: 0 4px 20px rgba(76, 175, 80, 0.25) !important;
        background: #fafff7;
    }

    .stat-card.active .stat-icon-box.green {
        background: #4caf50;
        color: #fff;
    }

    .stat-card.active .stat-icon-box.blue {
        background: #4caf50;
        color: #fff;
    }

    .stat-card.active .stat-icon-box.orange {
        background: #4caf50;
        color: #fff;
    }

    .stat-card.active .stat-icon-box.purple {
        background: #4caf50;
        color: #fff;
    }

    .stat-card.active h3 {
        color: #2e7d32;
    }

    .stat-card.active small {
        color: #4caf50 !important;
        font-weight: 600;
    }

    /* ── Stat Card Icons: true center inside box ── */
    .stat-icon-box i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        line-height: 1;
    }

    /* ── Filter icon: sejajar vertikal dengan teks ── */
    .filter-title-wrap i {
        display: inline-flex;
        align-items: center;
        line-height: 1;
        height: 1.1em;
    }

    /* ── Status Tab icons: center vertikal dengan teks & badge ── */
    .status-tab i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }

    /* ── Ikon pada badge status di tabel ── */
    .badge-kuning i,
    .badge-hijau i,
    .badge-biru i,
    .badge-merah i {
        display: inline-flex;
        align-items: center;
        line-height: 1;
        vertical-align: middle;
    }

    /* ── Reset Filter (X) Button: icon center sempurna ── */
    .btn-reset-filter {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
    }

    .btn-reset-filter i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
        font-size: 0.9rem;
    }

    /* ── Section Title Icon (Daftar Pemesanan) ── */
    .section-title-wrap i {
        display: inline-flex;
        align-items: center;
        line-height: 1;
        height: 1.1em;
    }
</style>

<!-- ============================================================
     STATISTIK CARDS – Clickable Filter
     ============================================================ -->
<div class="row mb-2">
    <div class="col-lg-3 col-sm-6 mb-3">
        <a href="{{ route('admin.booking.index', ['status' => 'Menunggu Konfirmasi']) }}"
            class="card card-custom stat-card {{ request('status') == 'Menunggu Konfirmasi' ? 'active' : '' }}">
            <div class="card-body d-flex align-items-center p-3">
                <div class="stat-icon-box green mr-3"><i class="bi bi-inbox"></i></div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $totalMenunggu }}</h3>
                    <small class="text-muted">Menunggu Konfirmasi</small>
                </div>
            </div>
        </a>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <a href="{{ route('admin.booking.index', ['status' => 'Diproses']) }}"
            class="card card-custom stat-card {{ request('status') == 'Diproses' ? 'active' : '' }}">
            <div class="card-body d-flex align-items-center p-3">
                <div class="stat-icon-box blue mr-3"><i class="bi bi-arrow-repeat"></i></div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $totalDiproses }}</h3>
                    <small class="text-muted">Sedang Diproses</small>
                </div>
            </div>
        </a>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <a href="{{ route('admin.booking.index', ['status' => 'Selesai']) }}"
            class="card card-custom stat-card {{ request('status') == 'Selesai' ? 'active' : '' }}">
            <div class="card-body d-flex align-items-center p-3">
                <div class="stat-icon-box purple mr-3"><i class="bi bi-check-circle"></i></div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $totalSelesai }}</h3>
                    <small class="text-muted">Selesai</small>
                </div>
            </div>
        </a>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <a href="{{ route('admin.booking.index', ['period' => 'bulan_ini']) }}"
            class="card card-custom stat-card {{ request('period') == 'bulan_ini' ? 'active' : '' }}">
            <div class="card-body d-flex align-items-center p-3">
                <div class="stat-icon-box orange mr-3"><i class="bi bi-calendar-check"></i></div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $totalBulanIni }}</h3>
                    <small class="text-muted">Total Bulan Ini</small>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- ============================================================
     FILTER & SEARCH
     ============================================================ -->
<div class="card card-custom mb-4">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
            <div class="d-flex align-items-center filter-title-wrap">
                <i class="bi bi-funnel mr-2" style="color:#4caf50;font-size:1.1rem;"></i>
                <h5 class="section-title mb-0">Konfirmasi Pemesanan</h5>
            </div>

            <!-- Status Tabs -->
            @php $period = request('period'); @endphp
            <div class="status-tabs mb-0">
                <a href="{{ $period ? route('admin.booking.index', ['period' => $period]) : route('admin.booking.index') }}"
                    class="status-tab {{ !request('status') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i> Semua
                    <span class="count">{{ $totalMenunggu + $totalDiproses + $totalSelesai }}</span>
                </a>
                <a href="{{ route('admin.booking.index', array_filter(['status' => 'Menunggu Konfirmasi', 'period' => $period]) ) }}"
                    class="status-tab {{ request('status') == 'Menunggu Konfirmasi' ? 'active' : '' }}">
                    <i class="bi bi-clock"></i> Menunggu
                    <span class="count">{{ $totalMenunggu }}</span>
                </a>
                <a href="{{ route('admin.booking.index', array_filter(['status' => 'Diproses', 'period' => $period]) ) }}"
                    class="status-tab {{ request('status') == 'Diproses' ? 'active' : '' }}">
                    <i class="bi bi-arrow-repeat"></i> Diproses
                    <span class="count">{{ $totalDiproses }}</span>
                </a>
                <a href="{{ route('admin.booking.index', array_filter(['status' => 'Selesai', 'period' => $period]) ) }}"
                    class="status-tab {{ request('status') == 'Selesai' ? 'active' : '' }}">
                    <i class="bi bi-check-circle"></i> Selesai
                    <span class="count">{{ $totalSelesai }}</span>
                </a>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.booking.index') }}">
            <div class="form-row">
                <div class="col-md-4 mb-2 mb-md-0">
                    <div class="input-group" style="border-radius:10px;overflow:hidden;border:1.5px solid #e0e0e0;">
                        <input type="text" name="search" class="form-control border-0" placeholder="Cari nama pemesan atau kamar..."
                            value="{{ request('search') }}" style="padding:10px 14px;">
                        <div class="input-group-append">
                            <button class="btn btn-hijau border-0 rounded-0" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 mb-2 mb-md-0">
                    <input type="date" name="date" class="form-control form-control-custom" value="{{ request('date') }}">
                </div>
                <div class="col-md-1">
                    <a href="{{ route('admin.booking.index') }}" class="btn btn-abu-outline w-100 btn-reset-filter">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================
     TABEL DATA PEMESANAN
     ============================================================ -->
<div class="card card-custom">
    <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="d-flex align-items-center section-title-wrap">
                <i class="bi bi-table mr-2" style="color:#4caf50;font-size:1.1rem;"></i>
                <h5 class="section-title mb-0">Daftar Pemesanan</h5>
                @if(request('status'))
                <span class="badge badge-hijau ml-2">{{ $bookings->count() }} data</span>
                @else
                <span class="badge badge-kuning ml-2">{{ $totalMenunggu }} perlu konfirmasi</span>
                @endif
            </div>
            <small class="text-muted">{{ $bookings->count() }} data ditemukan</small>
        </div>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 py-2" style="background:#e8f5e9;color:#2e7d32;">
            <i class="bi bi-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" style="color:#2e7d32;">&times;</button>
        </div>
        @endif

        <div class="table-responsive">
            @if($bookings->isEmpty())
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <h5>Tidak Ada Pemesanan</h5>
                <p>
                    @if(request('status') == 'Menunggu Konfirmasi')
                    Tidak ada pemesanan baru yang perlu dikonfirmasi.
                    @elseif(request('status') == 'Diproses')
                    Tidak ada pemesanan yang sedang diproses.
                    @elseif(request('status') == 'Selesai')
                    Belum ada pemesanan yang selesai.
                    @else
                    Belum ada data pemesanan.
                    @endif
                </p>
            </div>
            @else
            <table class="table table-borderless table-hover table-pemesanan mb-0">
                <thead>
                    <tr>
                        <th>ID & Tanggal</th>
                        <th>Pemesan</th>
                        <th>Kamar</th>
                        <th>Detail</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $warnaInisial = ['#dcedc8','#c8e6c9','#f0f4c3','#d7ccc8','#e1bee7','#b3e5fc','#b2dfdb','#ffe0b2','#ffccbc','#c5cae9'];
                    @endphp
                    @foreach($bookings as $booking)
                    @php
                    $inisial = collect(explode(' ', $booking->user->name))->take(2)->map(fn($s) => strtoupper(substr($s, 0, 1)))->implode('');
                    $bgAvatar = $warnaInisial[crc32($booking->user->name) % count($warnaInisial)];
                    @endphp
                    <tr>
                        <!-- ID & Tanggal -->
                        <td>
                            <strong style="color:#2f5233;">#{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</strong>
                            <br>
                            <small class="text-muted">{{ $booking->created_at->format('d M Y') }}</small>
                        </td>
                        <!-- Pemesan -->
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-inisial mr-3" @style(['background: ' . $bgAvatar])>{{ $inisial }}</div>
                                <div>
                                    <strong style="font-size:0.9rem;color:#2f5233;">{{ $booking->user->name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $booking->user->email }}</small>
                                </div>
                            </div>
                        </td>
                        <!-- Kamar -->
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="{{ $booking->room->gambar ? asset('assets/images/' . $booking->room->gambar) : '' }}"
                                    class="thumb-kamar mr-2"
                                    onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2248%22 height=%2248%22><rect fill=%22%23e0e0e0%22 width=%2248%22 height=%2248%22 rx=%228%22/><text x=%2224%22 y=%2230%22 text-anchor=%22middle%22 fill=%22%23999%22 font-size=%2220%22>🏠</text></svg>'"
                                    alt="{{ $booking->room->nama }}">
                                <div>
                                    <strong style="font-size:0.9rem;color:#2f5233;">{{ $booking->room->nama }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $booking->room->deskripsi ?? '-' }}</small>
                                </div>
                            </div>
                        </td>
                        <!-- Detail: Check-in, Durasi, Total, Pembayaran -->
                        <td>
                            <div style="font-size:0.85rem;">
                                <div><span class="text-muted">Check-in:</span> <strong>{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d M Y') }}</strong></div>
                                <div><span class="text-muted">Durasi:</span> <strong>{{ $booking->duration }} Bulan</strong></div>
                                <div><span class="text-muted">Total:</span> <strong style="color:#2e7d32;">{{ $booking->total_price_format }}</strong></div>
                                <div><span class="text-muted">Bayar:</span> <span>{{ $booking->payment_method ?? '-' }}</span></div>
                                @if($booking->payment_proof)
                                <div>
                                    <span class="text-muted">Bukti:</span>
                                    <a href="{{ $booking->payment_proof_url }}" target="_blank" class="text-success font-weight-bold" style="font-size:0.85rem;">
                                        <i class="bi bi-eye mr-1"></i> Lihat Bukti
                                    </a>
                                </div>
                                @elseif($booking->status == 'Menunggu Konfirmasi')
                                <div>
                                    <span class="text-muted">Bukti:</span>
                                    <span class="text-warning" style="font-size:0.85rem;">
                                        <i class="bi bi-hourglass mr-1"></i> Belum diupload
                                    </span>
                                </div>
                                @endif
                            </div>
                        </td>
                        <!-- Status -->
                        <td>
                            @if($booking->status == 'Menunggu Konfirmasi')
                            <span class="badge-kuning"><i class="bi bi-clock mr-1"></i>{{ $booking->status }}</span>
                            @elseif($booking->status == 'Diproses')
                            <span class="badge-biru"><i class="bi bi-arrow-repeat mr-1"></i>{{ $booking->status }}</span>
                            @elseif($booking->status == 'Selesai')
                            <span class="badge-hijau"><i class="bi bi-check-circle mr-1"></i>{{ $booking->status }}</span>
                            @else
                            <span class="badge-merah"><i class="bi bi-x-circle mr-1"></i>{{ $booking->status }}</span>
                            @endif
                        </td>
                        <!-- Aksi -->
                        <td class="text-center">
                            <div class="d-flex flex-column align-items-center" style="gap:6px;">
                                <!-- Lihat Detail -->
                                <button type="button" class="btn btn-hijau-outline btn-sm px-3 w-100"
                                    data-toggle="modal" data-target="#detailModal{{ $booking->id }}">
                                    <i class="bi bi-eye mr-1"></i> Detail
                                </button>

                                @if($booking->status == 'Menunggu Konfirmasi')
                                <!-- Konfirmasi / Proses -->
                                <form action="{{ route('admin.booking.update-status', $booking->id) }}" method="POST" class="w-100">
                                    @csrf @method('PUT')
                                    <button type="submit" name="status" value="Diproses"
                                        class="btn btn-hijau btn-sm w-100">
                                        <i class="bi bi-check2 mr-1"></i> Konfirmasi
                                    </button>
                                </form>
                                <!-- Tolak -->
                                <form action="{{ route('admin.booking.update-status', $booking->id) }}" method="POST" class="w-100">
                                    @csrf @method('PUT')
                                    <button type="submit" name="status" value="Dibatalkan"
                                        class="btn btn-merah-outline btn-sm w-100">
                                        <i class="bi bi-x mr-1"></i> Tolak
                                    </button>
                                </form>

                                @elseif($booking->status == 'Diproses')
                                <!-- Selesaikan -->
                                <form action="{{ route('admin.booking.update-status', $booking->id) }}" method="POST" class="w-100">
                                    @csrf @method('PUT')
                                    <button type="submit" name="status" value="Selesai"
                                        class="btn btn-hijau btn-sm w-100"
                                        onclick="return confirm('Selesaikan pemesanan ini?')">
                                        <i class="bi bi-check-all mr-1"></i> Selesaikan
                                    </button>
                                </form>

                                @elseif($booking->status == 'Selesai')
                                <span class="text-success" style="font-size:0.8rem;font-weight:600;">
                                    <i class="bi bi-check-circle mr-1"></i> Selesai
                                </span>
                                @else
                                <span class="text-muted" style="font-size:0.8rem;">
                                    <i class="bi bi-x-circle mr-1"></i> Dibatalkan
                                </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
</div>

<!-- ============================================================
     MODAL DETAIL PEMESANAN
     ============================================================ -->
@foreach($bookings as $booking)
@php
$inisial = collect(explode(' ', $booking->user->name))->take(2)->map(fn($s) => strtoupper(substr($s, 0, 1)))->implode('');
$bgAvatar = $warnaInisial[crc32($booking->user->name) % count($warnaInisial)];
@endphp
<div class="modal fade" id="detailModal{{ $booking->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="border:none;border-radius:16px;box-shadow:0 10px 40px rgba(0,0,0,0.12);">
            <div class="modal-header border-0 pb-0" style="border-radius:16px 16px 0 0;">
                <h5 class="modal-title fw-bold" style="color:#2f5233;">
                    <i class="bi bi-receipt mr-2" style="color:#4caf50;"></i>
                    Detail Pemesanan #{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" style="font-size:1.8rem;">&times;</button>
            </div>
            <div class="modal-body p-4">
                <div class="row">
                    <!-- KIRI: Data Pemesan -->
                    <div class="col-md-6">
                        <small class="text-muted text-uppercase fw-bold" style="font-size:0.7rem;letter-spacing:0.5px;">Data Pemesan</small>
                        <div class="d-flex align-items-center mt-2 p-3 rounded-3" style="background:#fafff7;">
                            <div class="avatar-inisial mr-3" @style(['background: ' . $bgAvatar])>{{ $inisial }}</div>
                            <div>
                                <strong style="font-size:1rem;color:#2f5233;">{{ $booking->user->name }}</strong>
                                <br>
                                <small class="text-muted">{{ $booking->user->email }}</small>
                            </div>
                        </div>

                        <div class="mt-3">
                            <small class="text-muted text-uppercase fw-bold" style="font-size:0.7rem;letter-spacing:0.5px;">Data Kamar</small>
                            <div class="d-flex align-items-center mt-2 p-3 rounded-3" style="background:#fafff7;">
                                <img src="{{ $booking->room->gambar ? asset('assets/images/' . $booking->room->gambar) : '' }}"
                                    class="mr-3" style="width:64px;height:64px;border-radius:10px;object-fit:cover;"
                                    onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2264%22 height=%2264%22><rect fill=%22%23e0e0e0%22 width=%2264%22 height=%2264%22 rx=%2210%22/><text x=%2232%22 y=%2238%22 text-anchor=%22middle%22 fill=%22%23999%22 font-size=%2224%22>🏠</text></svg>'"
                                    alt="">
                                <div>
                                    <strong style="color:#2f5233;">{{ $booking->room->nama }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $booking->room->deskripsi ?? '-' }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- KANAN: Detail Pemesanan -->
                    <div class="col-md-6 mt-3 mt-md-0">
                        <small class="text-muted text-uppercase fw-bold" style="font-size:0.7rem;letter-spacing:0.5px;">Detail Pemesanan</small>
                        <div class="mt-2 p-3 rounded-3" style="background:#fafff7;">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Check-in</span>
                                <strong>{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d M Y') }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Durasi Sewa</span>
                                <strong>{{ $booking->duration }} Bulan</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Total Harga</span>
                                <strong style="color:#2e7d32;font-size:1.1rem;">{{ $booking->total_price_format }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Pembayaran</span>
                                <strong>{{ $booking->payment_method ?? '-' }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Bukti Transfer</span>
                                @if($booking->payment_proof)
                                <a href="{{ $booking->payment_proof_url }}" target="_blank" class="text-success font-weight-bold">
                                    <i class="bi bi-eye mr-1"></i> Lihat
                                </a>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Tanggal Pesan</span>
                                <strong>{{ $booking->created_at->format('d M Y H:i') }}</strong>
                            </div>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">Status</span>
                                @if($booking->status == 'Menunggu Konfirmasi')
                                <span class="badge-kuning"><i class="bi bi-clock mr-1"></i>{{ $booking->status }}</span>
                                @elseif($booking->status == 'Diproses')
                                <span class="badge-biru"><i class="bi bi-arrow-repeat mr-1"></i>{{ $booking->status }}</span>
                                @elseif($booking->status == 'Selesai')
                                <span class="badge-hijau"><i class="bi bi-check-circle mr-1"></i>{{ $booking->status }}</span>
                                @else
                                <span class="badge-merah"><i class="bi bi-x-circle mr-1"></i>{{ $booking->status }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-abu-outline" data-dismiss="modal">Tutup</button>

                @if($booking->status == 'Menunggu Konfirmasi')
                <form action="{{ route('admin.booking.update-status', $booking->id) }}" method="POST" class="d-inline">
                    @csrf @method('PUT')
                    <button type="submit" name="status" value="Diproses" class="btn btn-hijau"
                        onclick="return confirm('Konfirmasi pemesanan ini?')">
                        <i class="bi bi-check2 mr-1"></i> Konfirmasi
                    </button>
                </form>
                <form action="{{ route('admin.booking.update-status', $booking->id) }}" method="POST" class="d-inline">
                    @csrf @method('PUT')
                    <button type="submit" name="status" value="Dibatalkan" class="btn btn-merah-outline"
                        onclick="return confirm('Batalkan pemesanan ini?')">
                        <i class="bi bi-x mr-1"></i> Tolak
                    </button>
                </form>
                @elseif($booking->status == 'Diproses')
                <form action="{{ route('admin.booking.update-status', $booking->id) }}" method="POST" class="d-inline">
                    @csrf @method('PUT')
                    <button type="submit" name="status" value="Selesai" class="btn btn-hijau"
                        onclick="return confirm('Selesaikan pemesanan ini?')">
                        <i class="bi bi-check-all mr-1"></i> Selesaikan
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection