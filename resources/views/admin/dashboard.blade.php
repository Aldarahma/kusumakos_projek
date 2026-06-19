@extends('layout.app1')
@section('content')

<style>
    /* ============================================================
       CUSTOM CSS – MODERN GREEN, CLEAN, & ROUNDED
       ============================================================ */

    .card-custom {
        background: #fff;
        border: none !important;
        border-radius: 15px !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    }

    .banner-hijau {
        background: linear-gradient(to right, #d4fc79, #96e6a1);
        color: #1b5e20;
        border-radius: 15px;
        padding: 30px;
    }

    .text-hijau {
        color: #4caf50 !important;
    }

    .stat-item {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(4px);
        border-radius: 12px;
        padding: 16px 20px;
        text-align: center;
        flex: 1;
        min-width: 130px;
        transition: transform 0.2s;
    }

    .stat-item:hover {
        transform: translateY(-3px);
    }

    .stat-item b {
        display: block;
        font-size: 1.5rem;
        color: #2e7d32;
        font-weight: 800;
    }

    .stat-item small {
        font-size: 0.8rem;
        color: #33691e;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .stat-icon-box {
        width: 52px;
        height: 52px;
        border-radius: 14px;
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

    .stat-icon-box.purple {
        background: #f3e5f5;
        color: #6a1b9a;
    }

    .stat-icon-box.teal {
        background: #e0f2f1;
        color: #00695c;
    }

    .revenue-label {
        font-size: 0.8rem;
        color: #888;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .revenue-value {
        font-size: 1.6rem;
        font-weight: 800;
        color: #2e7d32;
    }

    .section-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: #2f5233;
    }

    .badge-hijau {
        background: #d4edda !important;
        color: #155724 !important;
        border-radius: 50rem !important;
        padding: 4px 12px;
        font-weight: 600;
        font-size: 0.75rem;
        display: inline-block;
    }

    .badge-kuning {
        background: #fff3cd !important;
        color: #856404 !important;
        border-radius: 50rem !important;
        padding: 4px 12px;
        font-weight: 600;
        font-size: 0.75rem;
        display: inline-block;
    }

    .badge-biru {
        background: #d1ecf1 !important;
        color: #0c5460 !important;
        border-radius: 50rem !important;
        padding: 4px 12px;
        font-weight: 600;
        font-size: 0.75rem;
        display: inline-block;
    }

    /* ============================================================
       ICON ALIGNMENT & STAT CARD FILTER
       ============================================================ */
    .stat-icon-box i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        line-height: 1;
    }

    .stat-card-link {
        cursor: pointer !important;
        text-decoration: none !important;
        display: block;
        transition: all 0.3s ease;
        border: 2px solid transparent !important;
    }
    .stat-card-link:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
    }
    .stat-card-link.active {
        border-color: #4caf50 !important;
        box-shadow: 0 4px 20px rgba(76,175,80,0.25) !important;
        background: #fafff7;
    }
    .stat-card-link.active .stat-icon-box.green  { background: #4caf50; color: #fff; }
    .stat-card-link.active .stat-icon-box.blue   { background: #4caf50; color: #fff; }
    .stat-card-link.active .stat-icon-box.purple { background: #4caf50; color: #fff; }
    .stat-card-link.active .stat-icon-box.teal   { background: #4caf50; color: #fff; }
    .stat-card-link.active h4 { color: #2e7d32; }
    .stat-card-link.active small { color: #4caf50 !important; font-weight: 600; }

</style>

<style>
    /* ── RESPONSIVE: MOBILE & TABLET ── */

    /* ── Sidebar & body layout ── */
    @media (max-width: 991.98px) {
        .nk-sidebar {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }
        .content-body {
            margin-left: 0 !important;
        }
        .nav-header {
            width: auto !important;
        }
        .header {
            left: 0 !important;
        }
        #main-wrapper.show .nk-sidebar {
            transform: translateX(0);
            width: 15.1875rem !important;
        }
    }

    /* ── Extra small (phones) ── */
    @media (max-width: 575.98px) {

        .banner-kost .stat-item {
            min-width: calc(50% - 6px);
            padding: 8px 10px;
        }
        .banner-kost .stat-item b {
            font-size: 1rem;
        }
        .banner-kost .stat-item small {
            font-size: 0.55rem;
        }
        .banner-kost img {
            height: 160px !important;
            object-fit: cover;
        }
        .banner-kost .banner-overlay {
            padding: 20px !important;
        }
        .banner-kost .banner-overlay h5 {
            font-size: 0.9rem;
        }
        .banner-kost .banner-overlay h1 {
            font-size: 1.4rem;
        }
        .banner-kost .banner-overlay p {
            font-size: 0.75rem;
        }

        .card-body.p-4 {
            padding: 0.85rem !important;
        }
        .revenue-value {
            font-size: 1.1rem !important;
        }
        canvas#revenueChart {
            max-height: 170px !important;
        }
        canvas#statusChart {
            max-height: 180px !important;
        }

        .border-right {
            border-right: none !important;
            margin-bottom: 8px;
            padding-bottom: 8px;
            border-bottom: 1px solid #eee;
        }

        .section-title {
            font-size: 0.82rem;
        }
        .chart-header {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 6px;
        }
        .chart-header select {
            width: 100% !important;
        }

        .statistik-banner .card-body {
            padding: 0.65rem !important;
        }
        .statistik-banner .card-body h4 {
            font-size: 1rem;
        }
        .statistik-banner .stat-icon-box {
            width: 36px;
            height: 36px;
            font-size: 0.95rem;
            margin-right: 0.5rem !important;
        }
        .statistik-banner .card-body small {
            font-size: 0.65rem;
        }

        .revenue-label {
            font-size: 0.7rem;
        }
        .content-body .container-fluid {
            padding: 0.75rem 0.75rem 0 !important;
        }
    }

    /* ── Tablet ── */
    @media (min-width: 576px) and (max-width: 991.98px) {

        canvas#revenueChart {
            max-height: 190px !important;
        }
        .card-body.p-4 {
            padding: 1.15rem !important;
        }
        .banner-kost .stat-item {
            padding: 12px 14px;
        }
        .banner-kost .stat-item b {
            font-size: 1.2rem;
        }
        .content-body .container-fluid {
            padding: 1rem 1.25rem 0 !important;
        }
    }

</style>

<!-- BANNER HIJAU -->
<div class="row mb-2">
    <div class="col-12">
        <div class="banner-kost">
            <img src="/assets/images/banner-kos.JPEG">
            <!-- OVERLAY -->
            <div class="banner-overlay">
                <h5>Selamat datang....!</h5>
                <h1>Admin Kusuma Kost</h1>
                <p>
                    Temukan kamar kost terbaik dengan fasilitas
                    lengkap, lingkungan nyaman dan harga terjangkau.
                </p>
                <span class="badge badge-light px-3 py-2 rounded-pill" style="background:rgba(255,255,255,0.6);color:#2e7d32;">
                    <i class="bi bi-calendar3 mr-1"></i> {{ now()->isoFormat('MMM Y') }}
                </span>
            </div>
            <div class="d-flex flex-wrap mt-3" style="gap:12px;">
                <div class="stat-item"><b>{{ $totalKamar }}</b><small>Total Kamar</small></div>
                <div class="stat-item"><b>{{ $kamarTerisi }}</b><small>Terisi ({{ $okupansi }}%)</small></div>
                <div class="stat-item"><b>{{ $kamarKosong }}</b><small>Kosong</small></div>
                <div class="stat-item"><b>{{ $penghuniAktif }}</b><small>Penghuni Aktif</small></div>
                <div class="stat-item"><b>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</b><small>Total Pendapatan</small></div>
            </div>
        </div>
    </div>
</div>

<!-- CARD STATISTIK – Clickable -->
<div class="row statistik-banner">
    <div class="col-lg-3 col-sm-6 mb-3">
        <a href="{{ route('admin.booking.index', ['status' => 'Menunggu Konfirmasi']) }}"
            class="card card-custom stat-card-link">
            <div class="card-body d-flex align-items-center p-3">
                <div class="stat-icon-box green mr-3"><i class="bi bi-inbox"></i></div>
                <div>
                    <h4 class="mb-0 fw-bold">{{ $pemesananBaru }}</h4><small class="text-muted">Pemesanan Baru</small>
                </div>
            </div>
        </a>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <a href="{{ route('admin.booking.index', ['status' => 'Diproses']) }}"
            class="card card-custom stat-card-link">
            <div class="card-body d-flex align-items-center p-3">
                <div class="stat-icon-box blue mr-3"><i class="bi bi-arrow-repeat"></i></div>
                <div>
                    <h4 class="mb-0 fw-bold">{{ $pemesananDiproses }}</h4><small class="text-muted">Diproses</small>
                </div>
            </div>
        </a>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <a href="{{ route('admin.booking.index', ['status' => 'Selesai']) }}"
            class="card card-custom stat-card-link">
            <div class="card-body d-flex align-items-center p-3">
                <div class="stat-icon-box purple mr-3"><i class="bi bi-check-circle"></i></div>
                <div>
                    <h4 class="mb-0 fw-bold">{{ $pemesananSelesai }}</h4><small class="text-muted">Selesai</small>
                </div>
            </div>
        </a>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <a href="{{ url('/admin/penghuni') }}"
            class="card card-custom stat-card-link">
            <div class="card-body d-flex align-items-center p-3">
                <div class="stat-icon-box teal mr-3"><i class="bi bi-people"></i></div>
                <div>
                    <h4 class="mb-0 fw-bold">{{ $totalPenghuni }}</h4><small class="text-muted">Total Penghuni</small>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- GRAFIK & STATISTIK (BAGIAN BAWAH BANNER) -->
<div class="row">

    <!-- KOLOM KIRI: LINE CHART PENDAPATAN -->
    <div class="col-lg-8 mb-4">
        <div class="card card-custom h-100">
            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center mb-4 chart-header">
                    <div>
                        <h5 class="section-title mb-0">Ringkasan Pendapatan</h5>
                        <small class="text-muted">{{ $rangeLabel }}</small>
                    </div>
                    <div class="d-flex align-items-center" style="gap:8px;">
                        <a href="{{ route('admin.dashboard.export-revenue', ['range' => $range]) }}" class="btn btn-sm" style="border-radius:8px;border:1px solid #4caf50;color:#2e7d32;background:#e8f5e9;font-weight:600;font-size:0.8rem;padding:5px 14px;">
                            <i class="bi bi-download mr-1"></i> Export CSV
                        </a>
                        <form method="GET" action="{{ url('/dashboard') }}" class="m-0">
                            <select name="range" id="periode-filter" class="form-control form-control-sm w-auto" style="border-radius:8px;border-color:#e0e0e0;" onchange="this.form.submit()">
                                <option value="3" {{ $range == 3 ? 'selected' : '' }}>3 Bulan Terakhir</option>
                                <option value="6" {{ $range == 6 ? 'selected' : '' }}>6 Bulan Terakhir</option>
                                <option value="12" {{ $range == 12 ? 'selected' : '' }}>1 Tahun Terakhir</option>
                            </select>
                        </form>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 border-right">
                        <div class="revenue-label">Total Pendapatan</div>
                        <div class="revenue-value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                        @if($kenaikan > 0)
                        <span class="text-success" style="font-weight:600;font-size:0.85rem;">
                            ↑ {{ $kenaikan }}%
                        </span>
                        <small class="text-muted ml-1">dibanding bulan lalu</small>
                        @elseif($kenaikan < 0)
                            <span class="text-danger" style="font-weight:600;font-size:0.85rem;">
                            ↓ {{ abs($kenaikan) }}%
                            </span>
                            <small class="text-muted ml-1">dibanding bulan lalu</small>
                            @else
                            <small class="text-muted">Belum ada perubahan bulan lalu</small>
                            @endif
                    </div>
                    <div class="col-md-6">
                        <div class="revenue-label">Rata-rata per Bulan</div>
                        <div class="revenue-value" style="font-size:1.3rem;">
                            Rp {{ number_format($rataRevenue, 0, ',', '.') }}
                        </div>
                        <small class="text-muted">Dari {{ strtolower($rangeLabel) }}</small>
                    </div>
                </div>

                <canvas id="revenueChart" height="220"
                    data-labels='@json($labelsRevenue)'
                    data-values='@json($dataRevenue)'></canvas>

            </div>
        </div>
    </div>

    <!-- KOLOM KANAN: DONUT CHART STATUS KAMAR -->
    <div class="col-lg-4 mb-4">
        <div class="card card-custom h-100">
            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="section-title mb-0">Kamar Berdasarkan Status</h5>
                        <small class="text-muted">Ringkasan saat ini</small>
                    </div>
                </div>

                <canvas id="statusChart" height="180"
                    data-occupied='{{ $kamarTerisi }}'
                    data-empty='{{ $kamarKosong }}'></canvas>

                <hr class="my-3">

                <div class="d-flex flex-column" style="gap:10px;">
                    <div class="d-flex align-items-center justify-content-between px-1">
                        <div class="d-flex align-items-center">
                            <span class="d-inline-block rounded-circle mr-2" style="width:10px;height:10px;background:#4caf50;"></span>
                            <span style="font-size:0.85rem;color:#555;">Terisi</span>
                        </div>
                        <strong style="font-size:0.95rem;color:#2e7d32;">{{ $kamarTerisi }} kamar</strong>
                    </div>
                    <div class="d-flex align-items-center justify-content-between px-1">
                        <div class="d-flex align-items-center">
                            <span class="d-inline-block rounded-circle mr-2" style="width:10px;height:10px;background:#ffc107;"></span>
                            <span style="font-size:0.85rem;color:#555;">Kosong</span>
                        </div>
                        <strong style="font-size:0.95rem;color:#e65100;">{{ $kamarKosong }} kamar</strong>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>



@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // ============================
        // 1. LINE CHART – PENDAPATAN
        // ============================
        var ctxRevenue = document.getElementById('revenueChart');
        if (ctxRevenue) {
            var revenueLabels = JSON.parse(ctxRevenue.dataset.labels);
            var revenueData = JSON.parse(ctxRevenue.dataset.values);
            new Chart(ctxRevenue.getContext('2d'), {
                type: 'line',
                data: {
                    labels: revenueLabels,
                    datasets: [{
                        label: 'Pendapatan',
                        data: revenueData,
                        borderColor: '#4caf50',
                        backgroundColor: 'rgba(76, 175, 80, 0.08)',
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#4caf50',
                        pointRadius: 4,
                        pointHoverRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(ctx) {
                                    return 'Rp ' + Number(ctx.parsed.y).toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0,0,0,0.04)',
                                drawBorder: false
                            },
                            ticks: {
                                maxTicksLimit: 5,
                                callback: function(val) {
                                    if (val >= 1000000) return 'Rp' + (val / 1000000).toFixed(0) + 'jt';
                                    if (val >= 1000) return 'Rp' + (val / 1000).toFixed(0) + 'rb';
                                    return 'Rp' + val;
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    size: 11
                                }
                            }
                        }
                    }
                }
            });
        }

        // ============================
        // 2. DONUT CHART – STATUS KAMAR
        // ============================
        var ctxStatus = document.getElementById('statusChart');
        if (ctxStatus) {
            var occupied = parseInt(ctxStatus.dataset.occupied);
            var empty = parseInt(ctxStatus.dataset.empty);
            new Chart(ctxStatus.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Terisi', 'Kosong'],
                    datasets: [{
                        data: [occupied, empty],
                        backgroundColor: ['#4caf50', '#ffc107'],
                        borderWidth: 0,
                        hoverOffset: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    cutout: '72%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 16,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                font: {
                                    size: 11
                                }
                            }
                        }
                    }
                }
            });
        }

    });
</script>
@endpush