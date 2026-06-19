<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    /**
     * Store a newly created booking.
     */
    public function store(Request $request)
    {
        $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'check_in_date' => ['required', 'date', 'after_or_equal:today'],
            'duration' => ['required', 'integer', 'min:1', 'max:24'],
            'payment_method' => ['nullable', 'string', 'max:255'],
        ]);

        $room = Room::findOrFail($request->room_id);

        if ($room->status === 'Tidak Tersedia') {
            return back()->with('error', 'Maaf, kamar ini sedang tidak tersedia.');
        }

        $totalPrice = $room->harga * $request->duration;

        $booking = Booking::create([
            'invoice_number' => Booking::generateInvoiceNumber(),
            'user_id' => Auth::id(),
            'room_id' => $request->room_id,
            'check_in_date' => $request->check_in_date,
            'duration' => $request->duration,
            'total_price' => $totalPrice,
            'payment_method' => $request->payment_method ?? 'Transfer Bank',
            'status' => 'Menunggu Konfirmasi',
        ]);

        // Notifikasi untuk admin
        $admins = \App\Models\User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            \App\Models\Notification::create([
                'user_id' => $admin->id,
                'type' => 'booking',
                'title' => 'Pemesanan Baru: ' . $room->nama,
                'message' => Auth::user()->name . ' memesan kamar ' . $room->nama . ' selama ' . $request->duration . ' bulan',
                'link' => '/admin/pemesanan',
            ]);
        }

        return redirect('/kusumakos')->with('success', 'Pemesanan berhasil, silakan lakukan pembayaran dan upload bukti transfer di halaman Riwayat.');
    }

    /**
     * Cancel a booking that is still pending.
     */
    public function cancel(int $id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', Auth::id())
            ->where('status', 'Menunggu Konfirmasi')
            ->firstOrFail();

        $booking->update(['status' => 'Dibatalkan']);

        // Delete payment proof if any
        if ($booking->payment_proof) {
            Storage::disk('public')->delete($booking->payment_proof);
        }

        return redirect('/riwayat')->with('success', 'Pemesanan berhasil dibatalkan.');
    }

    /**
     * Upload payment proof for a booking.
     */
    public function uploadProof(Request $request, int $id)
    {
        $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $booking = Booking::where('id', $id)
            ->where('user_id', Auth::id())
            ->where('status', 'Menunggu Konfirmasi')
            ->firstOrFail();

        // Delete old proof if exists
        if ($booking->payment_proof) {
            Storage::disk('public')->delete($booking->payment_proof);
        }

        $path = $request->file('payment_proof')->store('payment-proofs', 'public');

        $booking->update(['payment_proof' => $path]);

        return redirect('/riwayat')->with('success', 'Bukti pembayaran berhasil diupload. Admin akan memverifikasinya.');
    }
}
