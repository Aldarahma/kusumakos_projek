@extends('layout.app1')
@section('content')

<style>
    /* ── Global icon alignment utilities ── */
    .icon-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .icon-text {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .icon-text-gap {
        display: flex;
        align-items: center;
        gap: 10px;
    }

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
    .section-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: #2f5233;
        line-height: 1.4;
    }
    .revenue-label {
        font-size: 0.78rem;
        color: #888;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        line-height: 1.4;
    }
    .revenue-value-sm {
        font-size: 1.15rem;
        font-weight: 800;
        color: #2e7d32;
        line-height: 1.3;
    }
    .stat-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }
    .stat-icon-box i {
        display: flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
        height: 1em;
    }
    .stat-icon-box.green { background: #e8f5e9; color: #2e7d32; }
    .stat-icon-box.blue { background: #e3f2fd; color: #1565c0; }
    .stat-icon-box.orange { background: #fff3e0; color: #e65100; }
    .stat-icon-box.purple { background: #f3e5f5; color: #6a1b9a; }

    .section-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        flex-shrink: 0;
    }
    .section-icon i {
        font-size: 1.1rem;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .badge-hijau {
        background: #d4edda !important;
        color: #155724 !important;
        border-radius: 50rem !important;
        padding: 4px 12px;
        font-weight: 600;
        font-size: 0.7rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .badge-kuning {
        background: #fff3cd !important;
        color: #856404 !important;
        border-radius: 50rem !important;
        padding: 4px 12px;
        font-weight: 600;
        font-size: 0.7rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .badge-biru {
        background: #d1ecf1 !important;
        color: #0c5460 !important;
        border-radius: 50rem !important;
        padding: 4px 12px;
        font-weight: 600;
        font-size: 0.7rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .badge-merah {
        background: #f8d7da !important;
        color: #721c24 !important;
        border-radius: 50rem !important;
        padding: 4px 12px;
        font-weight: 600;
        font-size: 0.7rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .badge-abu {
        background: #e2e3e5 !important;
        color: #383d41 !important;
        border-radius: 50rem !important;
        padding: 4px 12px;
        font-weight: 600;
        font-size: 0.7rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .badge-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        line-height: 1;
    }

    .table-kost {
        font-size: 0.88rem;
    }
    .table-kost th {
        border-top: none !important;
        color: #666;
        font-weight: 600;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        padding: 12px 8px;
        border-bottom: 2px solid #e8f5e9 !important;
        vertical-align: middle;
    }
    .table-kost td {
        padding: 10px 8px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
    }
    .table-kost tbody tr:hover {
        background: #fafff5;
    }
    .table-kost tbody tr:last-child td {
        border-bottom: none;
    }

    .progress-hijau {
        height: 8px;
        border-radius: 50rem;
        background: #f0f0f0;
    }
    .progress-hijau .progress-bar {
        background: #4caf50;
        border-radius: 50rem;
    }

    .room-color-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 8px;
        flex-shrink: 0;
    }

    .total-row td {
        font-weight: 700 !important;
        color: #1b5e20 !important;
        background: #f1f8e9;
        border-top: 2px solid #c8e6c9 !important;
    }

    .bottom-spacer { height: 24px; }
</style>

<!-- ── HEADER ── -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="stat-icon-box green mr-3"><i class="bi bi-cash-stack"></i></div>
                    <div>
                        <h4 class="section-title mb-1">Laporan Keuangan Kost</h4>
                        <small class="text-muted">Ringkasan pemasukan dan transaksi Kusuma Kost</small>
                    </div>
                    <div class="ml-auto d-flex align-items-center" style="gap:8px;">
                        <a href="{{ url('/admin/laporan-kost/pdf') }}"
                            class="btn btn-sm"
                            style="border-radius:8px;border:1.5px solid #4caf50;color:#2e7d32;background:#e8f5e9;font-weight:600;font-size:0.78rem;padding:6px 14px;display:inline-flex;align-items:center;gap:6px;text-decoration:none;transition:all .2s;"
                            onmouseenter="this.style.background='#4caf50';this.style.color='#fff';"
                            onmouseleave="this.style.background='#e8f5e9';this.style.color='#2e7d32';">
                            <i class="bi bi-file-pdf"></i>
                            Export PDF
                        </a>
                        <span class="badge badge-hijau px-3 py-2" style="font-size:0.78rem;">
                            <span class="badge-icon"><i class="bi bi-calendar3"></i></span>
                            {{ now()->isoFormat('DD MMMM Y') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── STAT CARDS ── -->
<div class="row">
    <div class="col-lg-3 col-sm-6 mb-3">
        <div class="card card-custom">
            <div class="card-body d-flex align-items-center p-3">
                <div class="stat-icon-box green mr-3"><i class="bi bi-wallet2"></i></div>
                <div>
                    <div class="revenue-label">Total Pemasukan</div>
                    <div class="revenue-value-sm">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
                    <small class="text-muted">Semua status pembayaran</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <div class="card card-custom">
            <div class="card-body d-flex align-items-center p-3">
                <div class="stat-icon-box blue mr-3"><i class="bi bi-check-circle-fill"></i></div>
                <div>
                    <div class="revenue-label">Pendapatan Selesai</div>
                    <div class="revenue-value-sm">Rp {{ number_format($pendapatanSelesai, 0, ',', '.') }}</div>
                    <small class="text-muted">Dari {{ $pemesananSelesai }} transaksi</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <div class="card card-custom">
            <div class="card-body d-flex align-items-center p-3">
                <div class="stat-icon-box orange mr-3"><i class="bi bi-clock-history"></i></div>
                <div>
                    <div class="revenue-label">Tertunda / Diproses</div>
                    <div class="revenue-value-sm">Rp {{ number_format($pendapatanTertunda, 0, ',', '.') }}</div>
                    <small class="text-muted">{{ $totalTertunda }} pemesanan</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <div class="card card-custom">
            <div class="card-body d-flex align-items-center p-3">
                <div class="stat-icon-box purple mr-3"><i class="bi bi-building"></i></div>
                <div>
                    <div class="revenue-label">Total Kamar</div>
                    <div class="revenue-value-sm">{{ $totalKamar }}</div>
                    <small class="text-muted">{{ $totalKamarTerisi }} terisi &middot; {{ $totalKamar - $totalKamarTerisi }} kosong</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- ── PENDAPATAN PER KAMAR ── -->
    <div class="col-lg-7 mb-4">
        <div class="card card-custom h-100">
            <div class="card-body p-4">
                <div class="icon-text mb-3">
                    <span class="section-icon" style="color:#4caf50;"><i class="bi bi-pie-chart-fill"></i></span>
                    <h5 class="section-title mb-0">Pendapatan per Kamar</h5>
                </div>

                <table class="table table-kost mb-0">
                    <thead>
                        <tr>
                            <th style="width:40px;">#</th>
                            <th>Kamar</th>
                            <th style="text-align:center;">Pemesanan</th>
                            <th style="text-align:right;">Total Pendapatan</th>
                            <th style="width:35%;">Kontribusi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendapatanPerKamar as $i => $item)
                        <tr>
                            <td class="text-muted">{{ $i + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="room-color-dot" {{ 'style="background: ' . $item->warna . ';"' }}></span>
                                    <strong>{{ $item->nama }}</strong>
                                </div>
                            </td>
                            <td style="text-align:center;">{{ $item->totalPemesanan }}</td>
                            <td style="text-align:right;font-weight:600;color:#2e7d32;">
                                Rp {{ number_format($item->totalPendapatan, 0, ',', '.') }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center" style="gap:8px;">
                                    <div class="progress-hijau flex-grow-1">
                                        @php $progressBarHtml = sprintf('<div class="progress-bar" role="progressbar" %s="width: %s%%;"></div>', 'style', $item->persen); @endphp
                                        {!! $progressBarHtml !!}
                                    </div>
                                    <small style="font-size:0.72rem;color:#888;min-width:32px;text-align:right;">
                                        {{ $item->persen }}%
                                    </small>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <span class="icon-wrapper" style="font-size:1.5rem;margin-bottom:8px;"><i class="bi bi-inbox"></i></span>
                                Belum ada data pemesanan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if(count($pendapatanPerKamar) > 0)
                    <tfoot>
                        <tr class="total-row">
                            <td colspan="2"><strong>Total</strong></td>
                            <td style="text-align:center;"><strong>{{ $totalPemesanan }}</strong></td>
                            <td style="text-align:right;">
                                <strong>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</strong>
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <!-- ── STATUS PEMBAYARAN ── -->
    <div class="col-lg-5 mb-4">
        <div class="card card-custom h-100">
            <div class="card-body p-4">
                <div class="icon-text mb-3">
                    <span class="section-icon" style="color:#4caf50;"><i class="bi bi-bar-chart-fill"></i></span>
                    <h5 class="section-title mb-0">Status Pemesanan</h5>
                </div>

                <table class="table table-kost mb-0">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th style="text-align:center;">Jumlah</th>
                            <th style="text-align:right;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="badge badge-hijau px-3 py-2">
                                <span class="badge-icon"><i class="bi bi-check-circle"></i></span>
                                Selesai
                            </span></td>
                            <td style="text-align:center;font-weight:600;">{{ $pemesananSelesai }}</td>
                            <td style="text-align:right;font-weight:600;color:#2e7d32;">
                                Rp {{ number_format($pendapatanSelesai, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td><span class="badge badge-biru px-3 py-2">
                                <span class="badge-icon"><i class="bi bi-arrow-repeat"></i></span>
                                Diproses
                            </span></td>
                            <td style="text-align:center;font-weight:600;">{{ $diprosesCount }}</td>
                            <td style="text-align:right;font-weight:600;color:#1565c0;">
                                Rp {{ number_format($diprosesTotal, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td><span class="badge badge-kuning px-3 py-2">
                                <span class="badge-icon"><i class="bi bi-clock"></i></span>
                                Menunggu Konfirmasi
                            </span></td>
                            <td style="text-align:center;font-weight:600;">{{ $menungguCount }}</td>
                            <td style="text-align:right;font-weight:600;color:#856404;">
                                Rp {{ number_format($menungguTotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="total-row">
                            <td><strong>Total Keseluruhan</strong></td>
                            <td style="text-align:center;"><strong>{{ $totalPemesanan }}</strong></td>
                            <td style="text-align:right;">
                                <strong>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</strong>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ── TRANSAKSI TERBARU ── -->
<div class="row">
    <div class="col-12 mb-4">
        <div class="card card-custom">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="icon-text">
                        <span class="section-icon" style="color:#4caf50;"><i class="bi bi-receipt-cutoff"></i></span>
                        <h5 class="section-title mb-0">Transaksi Terbaru</h5>
                    </div>
                    <span class="text-muted" style="font-size:0.78rem;">{{ count($transaksiTerbaru) }} transaksi</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-kost mb-0">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Penyewa</th>
                                <th>Kamar</th>
                                <th>Check In</th>
                                <th>Durasi</th>
                                <th style="text-align:right;">Total</th>
                                <th style="text-align:center;">Status</th>
                                <th style="text-align:right;">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksiTerbaru as $tx)
                            <tr>
                                <td style="font-family:monospace;font-size:0.8rem;color:#555;">
                                    {{ $tx->invoice_format }}
                                </td>
                                <td><strong>{{ $tx->user->name }}</strong></td>
                                <td>{{ $tx->room->nama }}</td>
                                <td>{{ \Carbon\Carbon::parse($tx->check_in_date)->isoFormat('DD MMM YYYY') }}</td>
                                <td>{{ $tx->duration }} bln</td>
                                <td style="text-align:right;font-weight:600;color:#2e7d32;">
                                    Rp {{ number_format($tx->total_price, 0, ',', '.') }}
                                </td>
                                <td style="text-align:center;">
                                    @if($tx->status === 'Selesai')
                                        <span class="badge badge-hijau px-3">{{ $tx->status }}</span>
                                    @elseif($tx->status === 'Diproses')
                                        <span class="badge badge-biru px-3">{{ $tx->status }}</span>
                                    @elseif($tx->status === 'Menunggu Konfirmasi')
                                        <span class="badge badge-kuning px-3">{{ $tx->status }}</span>
                                    @else
                                        <span class="badge badge-abu px-3">{{ $tx->status }}</span>
                                    @endif
                                </td>
                                <td style="text-align:right;font-size:0.78rem;color:#888;">
                                    {{ $tx->created_at->isoFormat('DD MMM YYYY') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <span class="icon-wrapper" style="font-size:1.5rem;margin-bottom:8px;"><i class="bi bi-inbox"></i></span>
                                    Belum ada transaksi
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bottom-spacer"></div>
@endsection
