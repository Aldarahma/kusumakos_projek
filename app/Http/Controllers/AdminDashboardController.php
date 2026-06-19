<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Booking;

class AdminDashboardController extends Controller
{
    /**
     * Display the admin dashboard with real data.
     */
    public function index()
    {
        // ── Kamar Stats ──
        $totalKamar   = Room::count();
        $kamarTerisi  = Room::where('status', 'Tidak Tersedia')->count();
        $kamarKosong  = Room::where('status', 'Tersedia')->count();
        $okupansi     = $totalKamar > 0 ? round(($kamarTerisi / $totalKamar) * 100) : 0;

        // ── Penghuni Stats ──
        $totalPenghuni    = Booking::where('status', 'Selesai')
            ->distinct('user_id')
            ->count('user_id');
        $penghuniAktif    = Booking::whereIn('status', ['Menunggu Konfirmasi', 'Diproses'])
            ->distinct('user_id')
            ->count('user_id');

        // ── Booking Stats ──
        $totalPemesanan     = Booking::count();
        $pemesananBaru      = Booking::where('status', 'Menunggu Konfirmasi')->count();
        $pemesananDiproses  = Booking::where('status', 'Diproses')->count();
        $pemesananSelesai   = Booking::where('status', 'Selesai')->count();

        // ── Revenue Stats ──
        $totalPendapatan    = Booking::where('status', 'Selesai')
            ->sum('total_price');

        $range           = (int) request('range', 6);
        $allowed         = [3, 6, 12];
        $range           = in_array($range, $allowed) ? $range : 6;
        $rangeLabel      = $range . ' Bulan Terakhir';

        $revenue = $this->getRevenueMonthly($range);

        return view('admin.dashboard', compact(
            'totalKamar',
            'kamarTerisi',
            'kamarKosong',
            'okupansi',
            'totalPenghuni',
            'penghuniAktif',
            'totalPemesanan',
            'pemesananBaru',
            'pemesananDiproses',
            'pemesananSelesai',
            'totalPendapatan',
            'range',
            'rangeLabel'
        ) + $revenue);
    }

    /**
     * Export revenue report as CSV.
     */
    public function exportRevenue()
    {
        $range     = (int) request('range', 6);
        $allowed   = [3, 6, 12];
        $range     = in_array($range, $allowed) ? $range : 6;

        $revenue   = $this->getRevenueMonthly($range);
        $labels    = $revenue['labelsRevenue'];
        $data      = $revenue['dataRevenue'];
        $total     = array_sum($data);
        $rata      = $revenue['rataRevenue'];
        $kenaikan  = $revenue['kenaikan'];

        $filename = 'laporan-pendapatan-' . $range . '-bulan-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($labels, $data, $total, $rata, $kenaikan, $range) {
            $handle = fopen('php://output', 'w');

            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, ['Laporan Pendapatan Kusuma Kost']);
            fputcsv($handle, ['Periode: ' . $range . ' Bulan Terakhir']);
            fputcsv($handle, []);
            fputcsv($handle, ['Bulan', 'Pendapatan']);

            foreach ($labels as $i => $label) {
                fputcsv($handle, [$label, 'Rp ' . number_format($data[$i], 0, ',', '.')]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['Total Pendapatan', 'Rp ' . number_format($total, 0, ',', '.')]);
            fputcsv($handle, ['Rata-rata per Bulan', 'Rp ' . number_format($rata, 0, ',', '.')]);
            fputcsv($handle, ['Kenaikan (bulan ini vs lalu)', ($kenaikan > 0 ? '+' : '') . $kenaikan . '%']);

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get monthly revenue data for the specified number of months.
     *
     * @return array{labelsRevenue: string[], dataRevenue: int[], rataRevenue: float, kenaikan: int}
     */
    private function getRevenueMonthly(int $months = 6): array
    {
        $revenueRaw = Booking::where('status', 'Selesai')
            ->where('created_at', '>=', now()->subMonths($months)->startOfMonth())
            ->get(['total_price', 'created_at']);

        $revenueBulanan = [];
        foreach ($revenueRaw as $r) {
            $bulan = $r->created_at->format('Y-m');
            $revenueBulanan[$bulan] = ($revenueBulanan[$bulan] ?? 0) + $r->total_price;
        }

        $labelsRevenue = [];
        $dataRevenue   = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $bulan     = now()->subMonths($i)->format('Y-m');
            $labelsRevenue[] = now()->subMonths($i)->isoFormat('MMM Y');
            $dataRevenue[]   = (int) ($revenueBulanan[$bulan] ?? 0);
        }

        $rataRevenue = count($dataRevenue) > 0
            ? array_sum($dataRevenue) / count($dataRevenue)
            : 0;

        $bulanIni  = $dataRevenue[count($dataRevenue) - 1] ?? 0;
        $bulanLalu = $dataRevenue[count($dataRevenue) - 2] ?? 0;
        $kenaikan  = $bulanLalu > 0
            ? round((($bulanIni - $bulanLalu) / $bulanLalu) * 100)
            : 0;

        return compact('labelsRevenue', 'dataRevenue', 'rataRevenue', 'kenaikan');
    }
}
