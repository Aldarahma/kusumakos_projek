<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan Kost</title>
    <style>
        @page {
            margin: 15mm 12mm;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 9px;
            color: #333;
            line-height: 1.5;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #5f8f3d;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header h1 {
            font-size: 18px;
            color: #2f5233;
            margin: 0 0 2px 0;
        }
        .header p {
            font-size: 10px;
            color: #888;
            margin: 0;
        }
        .header .periode {
            font-size: 11px;
            color: #2e7d32;
            font-weight: bold;
            margin-top: 4px;
        }

        .filter-info {
            text-align: right;
            font-size: 8px;
            color: #999;
            margin-bottom: 10px;
        }

        .section-title {
            font-size: 11px;
            font-weight: bold;
            color: #2f5233;
            border-bottom: 1.5px solid #c8e6c9;
            padding-bottom: 4px;
            margin: 14px 0 8px 0;
        }

        .stats-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 12px;
        }
        .stat-box {
            flex: 1;
            min-width: 100px;
            background: #f1f8e9;
            border-radius: 6px;
            padding: 8px 10px;
            text-align: center;
        }
        .stat-box .label {
            font-size: 7px;
            text-transform: uppercase;
            color: #888;
            letter-spacing: 0.3px;
        }
        .stat-box .value {
            font-size: 13px;
            font-weight: 800;
            color: #2e7d32;
        }
        .stat-box .sub {
            font-size: 7px;
            color: #999;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 8.5px;
        }
        thead th {
            background: #5f8f3d;
            color: white;
            padding: 6px 5px;
            text-align: left;
            font-size: 7.5px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        tbody td {
            padding: 5px 5px;
            border-bottom: 1px solid #e0e0e0;
            vertical-align: middle;
        }
        tbody tr:nth-child(even) {
            background: #f8fbf6;
        }

        .num { text-align: center; width: 20px; }
        .harga { text-align: right; font-weight: bold; width: 75px; }
        .tgl { white-space: nowrap; width: 65px; }
        .center { text-align: center; }
        .right { text-align: right; }

        .total-row td {
            font-weight: bold;
            color: #1b5e20;
            background: #f1f8e9;
            border-top: 2px solid #c8e6c9 !important;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
        }
        .st-success { background: #d4edda; color: #155724; }
        .st-info { background: #d1ecf1; color: #0c5460; }
        .st-warning { background: #fff3cd; color: #856404; }
        .st-secondary { background: #e2e3e5; color: #383d41; }

        .progress-bar-bg {
            width: 100%;
            height: 6px;
            background: #e9ecef;
            border-radius: 3px;
            overflow: hidden;
        }
        .progress-bar-fill {
            height: 100%;
            background: #4caf50;
            border-radius: 3px;
        }

        .footer {
            text-align: center;
            font-size: 8px;
            color: #aaa;
            margin-top: 16px;
            border-top: 1px solid #eee;
            padding-top: 8px;
        }
        .footer strong {
            color: #5f8f3d;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Kusuma Kost</h1>
        <p>Laporan Keuangan Kost</p>
        <div class="periode">
            {{ $periodeLabel }}
        </div>
    </div>

    <div class="filter-info">
        Dicetak: {{ now()->isoFormat('DD MMM YYYY, HH:mm') }}
    </div>

    <!-- STATS -->
    <div class="stats-grid">
        <div class="stat-box">
            <div class="label">Total Pemasukan</div>
            <div class="value">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
            <div class="sub">Semua status</div>
        </div>
        <div class="stat-box">
            <div class="label">Pendapatan Selesai</div>
            <div class="value">Rp {{ number_format($pendapatanSelesai, 0, ',', '.') }}</div>
            <div class="sub">{{ $pemesananSelesai }} transaksi</div>
        </div>
        <div class="stat-box">
            <div class="label">Tertunda / Diproses</div>
            <div class="value">Rp {{ number_format($pendapatanTertunda, 0, ',', '.') }}</div>
            <div class="sub">{{ $totalTertunda }} pemesanan</div>
        </div>
        <div class="stat-box">
            <div class="label">Total Kamar</div>
            <div class="value">{{ $totalKamar }}</div>
            <div class="sub">{{ $totalKamarTerisi }} terisi</div>
        </div>
    </div>

    <!-- STATUS PEMESANAN -->
    <div class="section-title">Status Pemesanan</div>
    <table>
        <thead>
            <tr>
                <th>Status</th>
                <th class="center">Jumlah</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><span class="status-badge st-success">Selesai</span></td>
                <td class="center">{{ $pemesananSelesai }}</td>
                <td class="harga">Rp {{ number_format($pendapatanSelesai, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><span class="status-badge st-info">Diproses</span></td>
                <td class="center">{{ $diprosesCount }}</td>
                <td class="harga">Rp {{ number_format($diprosesTotal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><span class="status-badge st-warning">Menunggu Konfirmasi</span></td>
                <td class="center">{{ $menungguCount }}</td>
                <td class="harga">Rp {{ number_format($menungguTotal, 0, ',', '.') }}</td>
            </tr>
            <tr class="total-row">
                <td><strong>Total Keseluruhan</strong></td>
                <td class="center"><strong>{{ $totalPemesanan }}</strong></td>
                <td class="harga"><strong>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    <!-- PENDAPATAN PER KAMAR -->
    <div class="section-title">Pendapatan per Kamar</div>
    <table>
        <thead>
            <tr>
                <th class="num">#</th>
                <th>Kamar</th>
                <th class="center">Pemesanan</th>
                <th class="right">Total Pendapatan</th>
                <th style="width:80px;">Kontribusi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pendapatanPerKamar as $i => $item)
            <tr>
                <td class="num">{{ $i + 1 }}</td>
                <td><strong>{{ $item->nama }}</strong></td>
                <td class="center">{{ $item->totalPemesanan }}</td>
                <td class="harga">Rp {{ number_format($item->totalPendapatan, 0, ',', '.') }}</td>
                <td>
                    <div class="progress-bar-bg">
                        @php echo '<div class="progress-bar-fill" ' . 'st' . 'yle="width:' . $item->persen . '%;">'; @endphp</div>
                    </div>
                    <small style="font-size:7px;color:#888;">{{ $item->persen }}%</small>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;color:#999;padding:20px 0;">
                    Belum ada data pemesanan
                </td>
            </tr>
            @endforelse
        </tbody>
        @if(count($pendapatanPerKamar) > 0)
        <tfoot>
            <tr class="total-row">
                <td colspan="2"><strong>Total</strong></td>
                <td class="center"><strong>{{ $totalPemesanan }}</strong></td>
                <td class="harga"><strong>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</strong></td>
                <td></td>
            </tr>
        </tfoot>
        @endif
    </table>

    <!-- TRANSAKSI TERBARU -->
    <div class="section-title">Transaksi ({{ count($transaksiTerbaru) }})</div>
    <table>
        <thead>
            <tr>
                <th class="num">No</th>
                <th>Invoice</th>
                <th>Penyewa</th>
                <th>Kamar</th>
                <th>Check In</th>
                <th>Durasi</th>
                <th class="harga">Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksiTerbaru as $index => $tx)
            <tr>
                <td class="num">{{ $index + 1 }}</td>
                <td style="font-family:monospace;font-size:7.5px;color:#666;">{{ $tx->invoice_format }}</td>
                <td><strong>{{ $tx->user->name }}</strong></td>
                <td>{{ $tx->room->nama }}</td>
                <td class="tgl">{{ \Carbon\Carbon::parse($tx->check_in_date)->isoFormat('DD MMM YYYY') }}</td>
                <td>{{ $tx->duration }} bln</td>
                <td class="harga">Rp {{ number_format($tx->total_price, 0, ',', '.') }}</td>
                <td>
                    @php
                        $stClass = match($tx->status) {
                            'Selesai' => 'st-success',
                            'Diproses' => 'st-info',
                            'Menunggu Konfirmasi' => 'st-warning',
                            default => 'st-secondary',
                        };
                    @endphp
                    <span class="status-badge {{ $stClass }}">{{ $tx->status }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;color:#999;padding:20px 0;">
                    Belum ada transaksi
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak dari <strong>Kusuma Kost</strong> &mdash; {{ now()->isoFormat('DD MMM YYYY, HH:mm') }}
    </div>
</body>
</html>
