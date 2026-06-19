<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class AdminBookingController extends Controller
{
    /**
     * Display all bookings with search & status filter for admin confirmation.
     */
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'room']);

        // Filter by status
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // Search by user name or room name
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('room', fn($r) => $r->where('nama', 'like', "%{$search}%"));
            });
        }

        // Filter by period (Bulan Ini)
        if ($request->input('period') === 'bulan_ini') {
            $query->whereMonth('created_at', now()->month)
                  ->whereYear('created_at', now()->year);
        }

        // Filter by date
        if ($date = $request->input('date')) {
            $query->whereDate('created_at', $date);
        }

        $bookings = $query->latest()->get();

        // Stats for cards
        $totalMenunggu = Booking::where('status', 'Menunggu Konfirmasi')->count();
        $totalDiproses = Booking::where('status', 'Diproses')->count();
        $totalSelesai  = Booking::where('status', 'Selesai')->count();
        $totalBulanIni = Booking::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return view('admin.pemesanan', compact(
            'bookings',
            'totalMenunggu',
            'totalDiproses',
            'totalSelesai',
            'totalBulanIni'
        ));
    }

    /**
     * Update booking status (confirm / process / finish).
     */
    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => ['required', 'in:Diproses,Selesai,Dibatalkan'],
        ]);

        $booking->update([
            'status' => $request->status,
        ]);

        // Notifikasi untuk user
        $statusLabels = [
            'Diproses' => 'dikonfirmasi dan sedang diproses',
            'Selesai'  => 'telah selesai',
            'Dibatalkan' => 'telah dibatalkan',
        ];
        $statusLabel = $statusLabels[$request->status] ?? 'diperbarui';

        \App\Models\Notification::create([
            'user_id' => $booking->user_id,
            'type' => 'booking_status',
            'title' => 'Pemesanan ' . $statusLabel,
            'message' => 'Pemesanan kamar ' . ($booking->room->nama ?? '') . ' (' . $booking->invoice_format . ') ' . $statusLabel . '.',
            'link' => '/riwayat',
        ]);

        $messages = [
            'Diproses' => 'Pemesanan #' . str_pad($booking->id, 4, '0', STR_PAD_LEFT) . ' berhasil dikonfirmasi dan sedang diproses.',
            'Selesai'  => 'Pemesanan #' . str_pad($booking->id, 4, '0', STR_PAD_LEFT) . ' telah selesai.',
            'Dibatalkan' => 'Pemesanan #' . str_pad($booking->id, 4, '0', STR_PAD_LEFT) . ' telah dibatalkan.',
        ];

        return back()->with('success', $messages[$request->status] ?? 'Status pemesanan berhasil diperbarui.');
    }
}
