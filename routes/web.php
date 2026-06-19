<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\DaftarKamarController;
use App\Http\Controllers\RincianKamarController;
use App\Http\Controllers\PemesananKamarController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminRoomController;

Route::get('/', function () {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return redirect('/dashboard');
    }
    return redirect('/kusumakos');
});

Route::get('kusumakos', function () {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return redirect('/dashboard');
    }
    return view('dashboard');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/daftar', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/daftar', [AuthController::class, 'register']);
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// ── Password Reset ──
Route::get('/lupa-password', function () {
    return view('auth.lupa-password');
})->name('password.request');

Route::post('/lupa-password', function (Request $request) {
    $request->validate(['email' => 'required|email|exists:users,email']);

    $status = Password::sendResetLink($request->only('email'));

    if ($status === Password::RESET_LINK_SENT) {
        // Karena mail driver default 'log', link reset akan muncul di storage/logs/laravel.log
        return back()->with('success', 'Link reset password telah dikirim ke email Anda. Cek file log jika menggunakan mail driver log.');
    }

    return back()->with('error', __($status));
})->name('password.email');

Route::get('/reset-password/{token}', function (string $token) {
    return view('auth.reset-password', [
        'token' => $token,
        'email' => request('email'),
    ]);
})->name('password.reset');

Route::post('/reset-password', function (Request $request) {
    $request->validate([
        'token' => 'required',
        'email' => 'required|email|exists:users,email',
        'password' => 'required|string|min:6|confirmed',
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function (\App\Models\User $user, $password) {
            $user->password = Hash::make($password);
            $user->save();
        }
    );

    if ($status === Password::PASSWORD_RESET) {
        return redirect('/login')->with('success', 'Password berhasil direset. Silakan login dengan password baru.');
    }

    return back()->with('error', __($status));
})->name('password.update');

// Protected routes (need login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->middleware('can:admin');
    Route::get('/dashboard/export-revenue', [AdminDashboardController::class, 'exportRevenue'])->name('admin.dashboard.export-revenue')->middleware('can:admin');

    // User booking
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::put('/booking/{id}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');
    Route::post('/booking/{id}/upload-proof', [BookingController::class, 'uploadProof'])->name('booking.upload-proof');

    // Admin booking management
    Route::get('/admin/pemesanan', [AdminBookingController::class, 'index'])->name('admin.booking.index')->middleware('can:admin');
    Route::put('/admin/booking/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('admin.booking.update-status')->middleware('can:admin');

    // User pages (need login)
    $getUserBookings = function () {
        $statusFilter = request('status');
        $allowedStatuses = ['Menunggu Konfirmasi', 'Diproses', 'Selesai', 'Dibatalkan'];

        $query = \App\Models\Booking::with('room')
            ->where('user_id', Auth::id());

        if ($statusFilter && in_array($statusFilter, $allowedStatuses)) {
            $query->where('status', $statusFilter);
        }

        $bookings = $query->latest()->get();

        return [$bookings, $statusFilter];
    };

    Route::get('/riwayat', function () use ($getUserBookings) {
        [$bookings, $statusFilter] = $getUserBookings();
        return view('riwayat', compact('bookings', 'statusFilter'));
    });

    Route::get('/riwayat/pdf', function () use ($getUserBookings) {
        [$bookings, $statusFilter] = $getUserBookings();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('riwayat-pdf', compact('bookings', 'statusFilter'));

        return $pdf->download('riwayat-pemesanan-' . now()->format('Y-m-d') . '.pdf');
    });

    Route::get('/pengaturan', function () { return view('pengaturan'); });
    Route::post('/pengaturan', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Verify current password
        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Password saat ini tidak sesuai.');
        }

        // Check that new password is different from current
        if (\Illuminate\Support\Facades\Hash::check($request->new_password, $user->password)) {
            return back()->with('error', 'Password baru tidak boleh sama dengan password saat ini.');
        }

        // Update password
        $user->password = $request->new_password;
        $user->save();

        return back()->with('success', 'Password berhasil diubah.');
    });
    Route::put('/pengaturan/profil', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', \Illuminate\Validation\Rule::unique('users', 'email')->ignore(Auth::id())],
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    });
    Route::get('/profil', function () { return view('profil'); });
    Route::get('/laporan', function () {
        $userReviews = \App\Models\Review::with('room')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $totalUlasan = $userReviews->count();
        $rataRating = $totalUlasan > 0 ? round($userReviews->avg('rating'), 1) : 0;

        // Semua booking selesai milik user ini
        $allCompletedBookings = \App\Models\Booking::with('room')
            ->where('user_id', Auth::id())
            ->where('status', 'Selesai')
            ->latest()
            ->get();

        $totalCompletedBookings = $allCompletedBookings->count();

        // Semua review milik user, keyed by room_id for easy lookup
        $userReviewsByRoom = $userReviews->keyBy('room_id');

        // Ulasan dari semua user (untuk ditampilkan di publik)
        $publicReviews = \App\Models\Review::with(['user', 'room'])
            ->latest()
            ->take(50)
            ->get();

        $totalPublicUlasan = \App\Models\Review::count();
        $publicRataRating = $totalPublicUlasan > 0 ? round(\App\Models\Review::avg('rating'), 1) : 0;

        // Distribusi rating publik
        $publicDistribusiRating = [];
        for ($s = 1; $s <= 5; $s++) {
            $publicDistribusiRating[$s] = \App\Models\Review::where('rating', $s)->count();
        }

        // ── Hitung user inisial ──
        $userInisial = collect(explode(' ', Auth::user()->name))->take(2)->map(fn($s) => strtoupper(substr($s, 0, 1)))->implode('');

        // ── Distribusi rating user ──
        $distribusiRatingUser = [];
        for ($s = 1; $s <= 5; $s++) {
            $distribusiRatingUser[$s] = $userReviews->where('rating', $s)->count();
        }

        // ── Generate dynamic CSS ──
        $dynamicStyles = '<style>';

        $warnaInisial = ['#dcedc8','#c8e6c9','#f0f4c3','#d7ccc8','#e1bee7','#b3e5fc','#b2dfdb','#ffe0b2','#ffccbc','#c5cae9'];

        // User's own rating distribution bar widths
        for ($star = 5; $star >= 1; $star--) {
            $count = $distribusiRatingUser[$star] ?? 0;
            $persen = $totalUlasan > 0 ? round(($count / $totalUlasan) * 100) : 0;
            $dynamicStyles .= '#urp' . $star . '{width:' . $persen . '%!important;}';
        }

        // User reviews avatar colors
        foreach ($userReviews as $review) {
            $bg = $warnaInisial[crc32($review->id . $review->created_at) % count($warnaInisial)];
            $dynamicStyles .= '.av' . $review->id . '{background:' . $bg . '!important;width:36px;height:36px;font-size:0.8rem;}';
        }

        // Public rating distribution bar widths
        for ($star = 5; $star >= 1; $star--) {
            $count = $publicDistribusiRating[$star] ?? 0;
            $persen = $totalPublicUlasan > 0 ? round(($count / $totalPublicUlasan) * 100) : 0;
            $dynamicStyles .= '#rp' . $star . '{width:' . $persen . '%!important;}';
        }

        // Public reviews avatar colors
        $warnaPub = ['#dcedc8','#c8e6c9','#f0f4c3','#d7ccc8','#e1bee7','#b3e5fc','#b2dfdb','#ffe0b2','#ffccbc','#c5cae9'];
        foreach ($publicReviews as $review) {
            $bg = $warnaPub[crc32($review->id . $review->user_id) % count($warnaPub)];
            $dynamicStyles .= '.ap' . $review->id . '{background:' . $bg . '!important;}';
        }

        $dynamicStyles .= '</style>';

        return view('laporan', compact(
            'userReviews', 'totalUlasan', 'rataRating',
            'allCompletedBookings', 'totalCompletedBookings',
            'userReviewsByRoom',
            'publicReviews', 'totalPublicUlasan', 'publicRataRating', 'publicDistribusiRating',
            'userInisial', 'distribusiRatingUser', 'dynamicStyles'
        ));
    });

    // Notifikasi
    Route::get('/notifikasi', function () {
        $user = Auth::user();

        $query = \App\Models\Notification::query();

        if ($user->role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        $notifications = (clone $query)->latest()->get();
        $totalNotif = $notifications->count();
        $totalBaru = $notifications->where('is_read', false)->count();

        return view('notifikasi', compact('notifications', 'totalNotif', 'totalBaru'));
    });

    Route::post('/laporan', function (\Illuminate\Http\Request $request) {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'in:Masukan,Laporan Kerusakan,Keluhan,Lainnya'],
            'pesan' => ['required', 'string', 'max:5000'],
        ]);

        \App\Models\Report::create([
            'user_id' => Auth::id(),
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'],
            'pesan' => $validated['pesan'],
        ]);

        // Notifikasi untuk admin
        $admins = \App\Models\User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            \App\Models\Notification::create([
                'user_id' => $admin->id,
                'type' => 'report',
                'title' => 'Laporan Baru: ' . $validated['judul'],
                'message' => Auth::user()->name . ' mengirim ' . $validated['kategori'],
                'link' => '/admin/laporan',
            ]);
        }

        return back()->with('success', 'Laporan berhasil dikirim. Terima kasih atas masukan Anda!');
    });

    // Review
    Route::post('/ulasan', function (\Illuminate\Http\Request $request) {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'rating' => 'required|integer|min:1|max:5',
            'judul' => 'nullable|string|max:255',
            'komentar' => 'nullable|string|max:1000',
        ]);

        $booking = \App\Models\Booking::findOrFail($validated['booking_id']);

        // Ensure the booking belongs to the authenticated user
        if ($booking->user_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki akses ke pemesanan ini.');
        }

        // Only allow reviews for completed bookings
        if ($booking->status !== 'Selesai') {
            return back()->with('error', 'Ulasan hanya dapat diberikan untuk pemesanan yang sudah selesai.');
        }

        // Check if user already reviewed this room
        $existing = \App\Models\Review::where('user_id', Auth::id())
            ->where('room_id', $booking->room_id)
            ->first();

        if ($existing) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk kamar ini. Silakan edit ulasan Anda yang sudah ada.');
        }

        \App\Models\Review::create([
            'user_id' => Auth::id(),
            'room_id' => $booking->room_id,
            'judul' => $validated['judul'] ?? null,
            'rating' => $validated['rating'],
            'komentar' => $validated['komentar'] ?? null,
        ]);

        // Notifikasi untuk admin
        $admins = \App\Models\User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            \App\Models\Notification::create([
                'user_id' => $admin->id,
                'type' => 'review',
                'title' => 'Ulasan Baru: ' . ($booking->room->nama ?? 'Kamar #' . $booking->room_id),
                'message' => Auth::user()->name . ' memberikan ulasan ' . $validated['rating'] . ' bintang',
                'link' => '/admin/ulasan',
            ]);
        }

        return back()->with('success', 'Terima kasih! Ulasan Anda berhasil dikirim.');
    })->name('ulasan.store');

    // Update review
    Route::put('/ulasan/{review}', function (\Illuminate\Http\Request $request, \App\Models\Review $review) {
        // Ensure review belongs to the authenticated user
        if ($review->user_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki akses ke ulasan ini.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'judul' => 'nullable|string|max:255',
            'komentar' => 'nullable|string|max:1000',
        ]);

        $review->update([
            'rating' => $validated['rating'],
            'judul' => $validated['judul'] ?? null,
            'komentar' => $validated['komentar'] ?? null,
        ]);

        return back()->with('success', 'Ulasan Anda berhasil diperbarui. Terima kasih!');
    })->name('ulasan.update');

    // Admin room management
    Route::get('/admin/kamar', [AdminRoomController::class, 'index'])->name('admin.rooms.index')->middleware('can:admin');
    Route::post('/admin/kamar', [AdminRoomController::class, 'store'])->name('admin.rooms.store')->middleware('can:admin');
    Route::put('/admin/kamar/{room}', [AdminRoomController::class, 'update'])->name('admin.rooms.update')->middleware('can:admin');
    Route::delete('/admin/kamar/{room}', [AdminRoomController::class, 'destroy'])->name('admin.rooms.destroy')->middleware('can:admin');

    // Mark notification as read (AJAX)
    Route::put('/notifikasi/{notification}/read', function (\App\Models\Notification $notification) {
        $user = Auth::user();

        if ($user->role !== 'admin' && $notification->user_id !== $user->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if (!$notification->is_read) {
            $notification->update(['is_read' => true]);
        }

        return response()->json(['success' => true]);
    })->middleware('auth');

    // Admin Reports
    Route::get('/admin/laporan', function () {
        $search = request('search');
        $statusFilter = request('status');
        $kategoriFilter = request('kategori');

        // Global stats (unfiltered) untuk banner statistik
        $allReports = \App\Models\Report::select('status')->get();
        $totalLaporan = $allReports->count();
        $totalBaru = $allReports->where('status', 'baru')->count();
        $totalDibaca = $allReports->where('status', 'dibaca')->count();
        $totalSelesai = $allReports->where('status', 'selesai')->count();

        // Filtered query untuk daftar laporan
        $query = \App\Models\Report::with('user');

        if ($search) {
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%"));
        }

        if ($statusFilter && in_array($statusFilter, ['baru', 'dibaca', 'selesai'])) {
            $query->where('status', $statusFilter);
        }

        if ($kategoriFilter && in_array($kategoriFilter, ['Masukan', 'Laporan Kerusakan', 'Keluhan', 'Lainnya'])) {
            $query->where('kategori', $kategoriFilter);
        }

        $reports = $query->latest()->get();

        return view('admin.laporan', compact('reports', 'totalLaporan', 'totalBaru', 'totalDibaca', 'totalSelesai'));
    })->middleware('can:admin');

    Route::put('/admin/laporan/{report}/status', function (\App\Models\Report $report) {
        $report->update(['status' => request('status', 'dibaca')]);
        return back()->with('success', 'Status laporan berhasil diubah.');
    })->name('admin.laporan.update-status')->middleware('can:admin');

    Route::delete('/admin/laporan/{report}', function (\App\Models\Report $report) {
        $report->delete();
        return back()->with('success', 'Laporan berhasil dihapus.');
    })->name('admin.laporan.destroy')->middleware('can:admin');
});

Route::get(
    '/daftar-kamar',
    [DaftarKamarController::class, 'index']
);

Route::get(
    '/rincian-kamar',
    [RincianKamarController::class, 'index']
);

Route::get(
    '/pemesanan-kamar',
    [PemesananKamarController::class, 'index']
);

Route::get('/detail-kamar/{id}', [DaftarKamarController::class, 'show']);

Route::get('/pemesanan-kamar/{id}', [PemesananKamarController::class, 'show']);



Route::get('/admin/penghuni', function () {
    $search = request('search');
    $statusFilter = request('status');

    $query = \App\Models\User::where('role', 'user')
        ->with(['bookings' => function ($q) {
            $q->with('room')->latest();
        }]);

    // Filter by name search
    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('username', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    $users = $query->get();

    $penghuni = $users->map(function ($user) {
        $activeBooking = $user->bookings->firstWhere('status', '!=', 'Selesai');
        $lastBooking = $user->bookings->first();
        return (object) [
            'user' => $user,
            'activeBooking' => $activeBooking,
            'lastBooking' => $lastBooking,
            'totalBookings' => $user->bookings->count(),
        ];
    });

    // Filter by status (aktif/nonaktif)
    if ($statusFilter === 'aktif') {
        $penghuni = $penghuni->filter(fn($p) => $p->activeBooking);
    } elseif ($statusFilter === 'nonaktif') {
        $penghuni = $penghuni->filter(fn($p) => !$p->activeBooking);
    }

    $totalPenghuni = $penghuni->count();
    $penghuniAktif = $users->filter(fn($u) => $u->bookings->firstWhere('status', '!=', 'Selesai'))->count();
    $totalKamarTerisi = \App\Models\Room::where('status', 'Tidak Tersedia')->count();

    return view('admin.penghuni', compact('penghuni', 'totalPenghuni', 'penghuniAktif', 'totalKamarTerisi'));
});

// ── Admin Penghuni: Update & Delete ──
Route::put('/admin/penghuni/{user}', function (\App\Models\User $user) {
    $validated = request()->validate([
        'name' => ['required', 'string', 'max:255'],
        'username' => ['required', 'string', 'max:255', \Illuminate\Validation\Rule::unique('users', 'username')->ignore($user->id)],
        'email' => ['required', 'string', 'email', 'max:255', \Illuminate\Validation\Rule::unique('users', 'email')->ignore($user->id)],
        'password' => ['nullable', 'string', 'min:6'],
    ]);

    $user->update([
        'name' => $validated['name'],
        'username' => $validated['username'],
        'email' => $validated['email'],
    ]);

    if (!empty($validated['password'])) {
        $user->password = \Illuminate\Support\Facades\Hash::make($validated['password']);
        $user->save();
    }

    return back()->with('success', 'Data penghuni berhasil diperbarui.');
})->name('admin.penghuni.update')->middleware('can:admin');

Route::delete('/admin/penghuni/{user}', function (\App\Models\User $user) {
    if ($user->bookings()->exists()) {
        return back()->with('error', 'Penghuni tidak bisa dihapus karena masih memiliki riwayat pemesanan.');
    }

    $user->delete();

    return back()->with('success', 'Penghuni berhasil dihapus.');
})->name('admin.penghuni.destroy')->middleware('can:admin');

// ── Admin Ulasan ──
Route::get('/admin/ulasan', function () {
    $search = request('search');
    $statusFilter = request('status'); // baru / dibaca
    $ratingFilter = request('rating');

    $query = \App\Models\Review::with(['user', 'room']);

    if ($search) {
        $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%"));
    }

    if ($statusFilter && in_array($statusFilter, ['baru', 'dibaca'])) {
        $query->where('status', $statusFilter);
    }

    if ($ratingFilter && in_array((int)$ratingFilter, [1,2,3,4,5])) {
        $query->where('rating', $ratingFilter);
    }

    $reviews = $query->latest()->get();

    $totalUlasan = $reviews->count();
    $rataRating = $totalUlasan > 0 ? round($reviews->avg('rating'), 1) : 0;
    $totalKomentar = $reviews->whereNotNull('komentar')->count();
    $totalKamarDiulas = $reviews->pluck('room_id')->unique()->count();
    $totalBaru = $reviews->where('status', 'baru')->count();
    $totalPenggunaAktif = \App\Models\Review::distinct('user_id')->count('user_id');
    $distribusiRating = [
        5 => $reviews->where('rating', 5)->count(),
        4 => $reviews->where('rating', 4)->count(),
        3 => $reviews->where('rating', 3)->count(),
        2 => $reviews->where('rating', 2)->count(),
        1 => $reviews->where('rating', 1)->count(),
    ];

    return view('admin.ulasan', compact(
        'reviews', 'totalUlasan', 'rataRating', 'totalKomentar', 'totalKamarDiulas', 'totalBaru', 'totalPenggunaAktif', 'distribusiRating'
    ));
})->middleware('can:admin');

Route::put('/admin/ulasan/{review}/mark-read', function (\App\Models\Review $review) {
    $review->update(['status' => 'dibaca']);
    return back()->with('success', 'Ulasan ditandai sebagai dibaca.');
})->name('admin.ulasan.mark-read')->middleware('can:admin');

Route::delete('/admin/ulasan/{review}', function (\App\Models\Review $review) {
    $review->delete();
    return back()->with('success', 'Ulasan berhasil dihapus.');
})->name('admin.ulasan.destroy')->middleware('can:admin');

// ── Public user-side pages ──
Route::get('/peraturan', function () {
    return view('peraturan');
});

Route::get('/tentang-kami', function () {
    return view('tentang-kami');
});

Route::get('/admin/laporan-kost', function () {
    $bookings = \App\Models\Booking::with(['user', 'room'])->latest()->get();

    // ── Stats ──
    $totalPemasukan      = $bookings->sum('total_price');
    $pendapatanSelesai   = $bookings->where('status', 'Selesai')->sum('total_price');
    $pemesananSelesai    = $bookings->where('status', 'Selesai')->count();
    $pendapatanTertunda  = $bookings->whereIn('status', ['Menunggu Konfirmasi', 'Diproses'])->sum('total_price');
    $totalTertunda       = $bookings->whereIn('status', ['Menunggu Konfirmasi', 'Diproses'])->count();

    $diprosesCount   = $bookings->where('status', 'Diproses')->count();
    $diprosesTotal   = $bookings->where('status', 'Diproses')->sum('total_price');
    $menungguCount   = $bookings->where('status', 'Menunggu Konfirmasi')->count();
    $menungguTotal   = $bookings->where('status', 'Menunggu Konfirmasi')->sum('total_price');

    $totalPemesanan     = $bookings->count();
    $totalKamar         = \App\Models\Room::count();
    $totalKamarTerisi   = \App\Models\Room::where('status', 'Tidak Tersedia')->count();

    // ── Revenue per Room ──
    $rooms = \App\Models\Room::all();
    $totalPemasukanSafe = $totalPemasukan > 0 ? $totalPemasukan : 1;
    $colorPalette = ['#4caf50','#2196f3','#ff9800','#9c27b0','#00bcd4','#e91e63','#3f51b5','#8bc34a','#795548','#607d8b'];
    $pendapatanPerKamar = $rooms->map(function ($room) use ($bookings, $totalPemasukanSafe, $colorPalette, $rooms) {
        $roomBookings = $bookings->where('room_id', $room->id);
        $total = $roomBookings->sum('total_price');
        $count = $roomBookings->count();
        return (object) [
            'nama' => $room->nama,
            'totalPendapatan' => $total,
            'totalPemesanan' => $count,
            'warna' => $colorPalette[array_search($room->id, $rooms->pluck('id')->toArray()) % count($colorPalette)],
            'persen' => round(($total / $totalPemasukanSafe) * 100),
        ];
    })->filter(fn($i) => $i->totalPemesanan > 0)->sortByDesc('totalPendapatan')->values();

    // ── Recent Transactions ──
    $transaksiTerbaru = $bookings->take(15);

    return view('admin.laporan-kost', compact(
        'totalPemasukan',
        'pendapatanSelesai',
        'pemesananSelesai',
        'pendapatanTertunda',
        'totalTertunda',
        'diprosesCount',
        'diprosesTotal',
        'menungguCount',
        'menungguTotal',
        'totalPemesanan',
        'totalKamar',
        'totalKamarTerisi',
        'pendapatanPerKamar',
        'transaksiTerbaru'
    ));
});

Route::get('/admin/laporan-kost/pdf', function () {
    $month = request('month');
    $year = request('year', now()->year);
    $period = request('period', 'bulanan'); // 'bulanan' or 'tahunan'

    $query = \App\Models\Booking::with(['user', 'room']);

    if ($period === 'bulanan' && $month) {
        $query->whereYear('created_at', $year)->whereMonth('created_at', $month);
        $monthName = \Carbon\Carbon::create()->month($month)->isoFormat('MMMM');
        $periodeLabel = "Bulan {$monthName} {$year}";
    } elseif ($period === 'tahunan') {
        $query->whereYear('created_at', $year);
        $periodeLabel = "Tahun {$year}";
    } else {
        $periodeLabel = 'Semua Periode';
    }

    $bookings = $query->latest()->get();

    // ── Stats ──
    $totalPemasukan      = $bookings->sum('total_price');
    $pendapatanSelesai   = $bookings->where('status', 'Selesai')->sum('total_price');
    $pemesananSelesai    = $bookings->where('status', 'Selesai')->count();
    $pendapatanTertunda  = $bookings->whereIn('status', ['Menunggu Konfirmasi', 'Diproses'])->sum('total_price');
    $totalTertunda       = $bookings->whereIn('status', ['Menunggu Konfirmasi', 'Diproses'])->count();

    $diprosesCount   = $bookings->where('status', 'Diproses')->count();
    $diprosesTotal   = $bookings->where('status', 'Diproses')->sum('total_price');
    $menungguCount   = $bookings->where('status', 'Menunggu Konfirmasi')->count();
    $menungguTotal   = $bookings->where('status', 'Menunggu Konfirmasi')->sum('total_price');

    $totalPemesanan     = $bookings->count();
    $totalKamar         = \App\Models\Room::count();
    $totalKamarTerisi   = \App\Models\Room::where('status', 'Tidak Tersedia')->count();

    // ── Revenue per Room ──
    $rooms = \App\Models\Room::all();
    $totalPemasukanSafe = $totalPemasukan > 0 ? $totalPemasukan : 1;
    $colorPalette = ['#4caf50','#2196f3','#ff9800','#9c27b0','#00bcd4','#e91e63','#3f51b5','#8bc34a','#795548','#607d8b'];
    $pendapatanPerKamar = $rooms->map(function ($room) use ($bookings, $totalPemasukanSafe, $colorPalette, $rooms) {
        $roomBookings = $bookings->where('room_id', $room->id);
        $total = $roomBookings->sum('total_price');
        $count = $roomBookings->count();
        return (object) [
            'nama' => $room->nama,
            'totalPendapatan' => $total,
            'totalPemesanan' => $count,
            'warna' => $colorPalette[array_search($room->id, $rooms->pluck('id')->toArray()) % count($colorPalette)],
            'persen' => round(($total / $totalPemasukanSafe) * 100),
        ];
    })->filter(fn($i) => $i->totalPemesanan > 0)->sortByDesc('totalPendapatan')->values();

    // ── Recent Transactions ──
    $transaksiTerbaru = $bookings->take(15);

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan-kost-pdf', compact(
        'totalPemasukan', 'pendapatanSelesai', 'pemesananSelesai',
        'pendapatanTertunda', 'totalTertunda',
        'diprosesCount', 'diprosesTotal',
        'menungguCount', 'menungguTotal',
        'totalPemesanan', 'totalKamar', 'totalKamarTerisi',
        'pendapatanPerKamar', 'transaksiTerbaru', 'periodeLabel'
    ));

    $filename = 'laporan-keuangan-' . ($period === 'bulanan' ? $month . '-' : '') . $year . '.pdf';

    return $pdf->download($filename);
})->middleware('can:admin');

Route::get('/admin/tentang-kami', function () {
    return view('admin.tentang-kami');
});
