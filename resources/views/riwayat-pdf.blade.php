<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Riwayat Pemesanan</title>
    <style>
        @page {
            margin: 20mm 15mm;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            color: #333;
            line-height: 1.5;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #5f8f3d;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 20px;
            color: #2f5233;
            margin: 0 0 4px 0;
        }
        .header p {
            font-size: 11px;
            color: #888;
            margin: 0;
        }

        .filter-info {
            text-align: right;
            font-size: 9px;
            color: #999;
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        thead th {
            background: #5f8f3d;
            color: white;
            padding: 8px 6px;
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        tbody td {
            padding: 7px 6px;
            border-bottom: 1px solid #e0e0e0;
            vertical-align: top;
        }
        tbody tr:nth-child(even) {
            background: #f8fbf6;
        }

        .num { text-align: center; width: 30px; }
        .harga { text-align: right; font-weight: bold; width: 90px; }
        .tgl { white-space: nowrap; width: 80px; }

        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .st-warning { background: #fff3cd; color: #856404; }
        .st-info { background: #d1ecf1; color: #0c5460; }
        .st-success { background: #d4edda; color: #155724; }
        .st-danger { background: #f8d7da; color: #721c24; }
        .st-secondary { background: #e2e3e5; color: #383d41; }

        .footer {
            text-align: center;
            font-size: 9px;
            color: #aaa;
            margin-top: 20px;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
        .footer strong {
            color: #5f8f3d;
        }

        .summary {
            text-align: right;
            font-size: 10px;
            font-weight: bold;
            color: #2f5233;
            margin-top: 8px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Kusuma Kost</h1>
        <p>Riwayat Pemesanan Kamar</p>
    </div>

    @if($statusFilter)
    <div class="filter-info">
        Filter: <strong>{{ $statusFilter }}</strong> &mdash; Dicetak: {{ now()->isoFormat('DD MMM YYYY, HH:mm') }}
    </div>
    @else
    <div class="filter-info">
        Semua Status &mdash; Dicetak: {{ now()->isoFormat('DD MMM YYYY, HH:mm') }}
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th class="num">No</th>
                <th>Invoice</th>
                <th>Kamar</th>
                <th>Check In</th>
                <th>Durasi</th>
                <th class="harga">Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $index => $b)
            <tr>
                <td class="num">{{ $index + 1 }}</td>
                <td style="font-size: 9px; color: #666;">{{ $b->invoice_format }}</td>
                <td><strong>{{ $b->room->nama ?? '-' }}</strong></td>
                <td class="tgl">{{ \Carbon\Carbon::parse($b->check_in_date)->isoFormat('DD MMM YYYY') }}</td>
                <td>{{ $b->duration }} bln</td>
                <td class="harga">{{ $b->total_price_format }}</td>
                <td>
                    @php
                        $st = match($b->status) {
                            'Menunggu Konfirmasi' => 'st-warning',
                            'Diproses' => 'st-info',
                            'Selesai' => 'st-success',
                            'Dibatalkan' => 'st-danger',
                            default => 'st-secondary',
                        };
                    @endphp
                    <span class="status-badge {{ $st }}">{{ $b->status }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; color: #999; padding: 30px 0;">
                    Tidak ada data pemesanan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($bookings->count() > 0)
    <div class="summary">
        Total: {{ $bookings->count() }} pemesanan
    </div>
    @endif

    <div class="footer">
        Dicetak dari <strong>Kusuma Kost</strong> &mdash; {{ now()->isoFormat('DD MMM YYYY, HH:mm') }}
    </div>
</body>
</html>
