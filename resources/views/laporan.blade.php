@extends('layout.app')
@section('content')

{!! $dynamicStyles !!}

<style>
    /* ── Global ── */
    .card-laporan {
        background: #fff;
        border: none !important;
        border-radius: 18px !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        transition: all 0.25s ease;
    }
    .card-laporan:hover {
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        transform: translateY(-2px);
    }
    .section-title {
        font-size: 1.05rem; font-weight: 700; color: #2f5233;
    }

    /* ── Banner ── */
    .banner-laporan {
        background: linear-gradient(135deg, #e8f5e9 0%, #f1f8e9 100%);
        border-radius: 20px;
        padding: 24px 28px;
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 28px;
        border: 1px solid #c8e6c9;
    }
    .banner-laporan-icon {
        width: 52px; height: 52px;
        border-radius: 14px;
        background: #4caf50;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .banner-laporan-icon i {
        font-size: 24px; color: #fff;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .banner-laporan h4 {
        font-weight: 700; color: #1b5e20; margin-bottom: 2px; line-height: 1.3;
    }
    .banner-laporan p {
        color: #558b2f; margin: 0; font-size: 0.88rem; line-height: 1.4;
    }

    /* ── Form Laporan ── */
    .form-laporan .form-group label {
        font-weight: 600; font-size: 0.85rem; color: #444; margin-bottom: 6px;
    }
    .form-laporan .form-control {
        border: 1.5px solid #e0e0e0; border-radius: 12px;
        padding: 10px 14px; font-size: 0.9rem;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-laporan .form-control:focus {
        border-color: #4caf50;
        box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
    }
    .btn-kirim {
        background: #4caf50 !important; border: none !important;
        border-radius: 12px !important; padding: 10px 28px;
        font-weight: 700; font-size: 0.95rem; color: #fff !important;
        transition: background 0.2s;
        display: inline-flex; align-items: center; gap: 8px;
    }
    .btn-kirim:hover { background: #43a047 !important; }

    /* ── Stat Icon Box ── */
    .stat-icon-box {
        width: 50px; height: 50px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem; flex-shrink: 0;
    }
    .stat-icon-box i {
        display: inline-flex; align-items: center; justify-content: center;
        line-height: 1;
    }
    .stat-icon-box.green  { background: #e8f5e9; color: #2e7d32; }
    .stat-icon-box.blue   { background: #e3f2fd; color: #1565c0; }
    .stat-icon-box.orange { background: #fff3e0; color: #e65100; }
    .stat-icon-box.purple { background: #f3e5f5; color: #6a1b9a; }
    .stat-icon-box.teal   { background: #e0f2f1; color: #00695c; }

    .stat-label-top {
        font-size: 0.72rem; color: #888; font-weight: 600;
        text-transform: uppercase; letter-spacing: 0.3px;
    }
    .stat-angka-besar {
        font-size: 1.4rem; font-weight: 800; color: #2e7d32; line-height: 1.2;
    }

    /* ── Rating Distribution ── */
    .rating-progress {
        height: 8px; border-radius: 50rem; background: #e9ecef; overflow: hidden;
    }
    .rating-progress-bar {
        height: 100%; border-radius: 50rem; background: #4caf50; transition: width .3s;
    }

    /* ── Review Item ── */
    .review-item {
        background: #fafff5;
        border: 1px solid #e8f5e9;
        border-radius: 14px;
        padding: 16px 18px;
        transition: all 0.2s;
    }
    .review-item:hover {
        border-color: #a5d6a7;
        box-shadow: 0 2px 12px rgba(76, 175, 80, 0.08);
    }
    .review-item .star {
        color: #ffc107; font-size: 0.9rem;
    }
    .review-item .star .bi-star { color: #ddd; }
    .review-item .avatar-review {
        width: 42px; height: 42px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 0.95rem;
        flex-shrink: 0; color: #33691e;
    }
    .review-komentar {
        background: #fff;
        border: 1px solid #e8f5e9;
        border-radius: 10px;
        padding: 12px 16px;
        color: #444; font-size: 0.88rem;
        line-height: 1.6; font-style: italic;
    }
    .rating-badge {
        display: inline-flex; align-items: center; gap: 4px;
        background: #fff8e1; color: #f57f17;
        border-radius: 50rem; padding: 3px 12px;
        font-weight: 700; font-size: 0.85rem;
    }
    .empty-state {
        text-align: center; padding: 40px 20px;
    }
    .empty-state i {
        font-size: 2.5rem; color: #c8e6c9; margin-bottom: 12px;
    }
    .empty-state h6 { color: #558b2f; font-weight: 600; }
    .empty-state p { color: #aaa; font-size: 0.85rem; }

    /* ── Star Rating Interactive ── */
    .star-rating-input {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 2px;
    }
    .star-rating-input input { display: none; }
    .star-rating-input label {
        cursor: pointer; font-size: 2rem; color: #ddd;
        transition: color 0.15s; line-height: 1; margin-bottom: 0;
    }
    .star-rating-input label:hover,
    .star-rating-input label:hover ~ label,
    .star-rating-input input:checked ~ label { color: #ffc107; }
    .star-rating-input label i { font-size: 2rem; line-height: 1; }

    /* ── Review CTA Card ── */
    .review-cta-card {
        background: linear-gradient(135deg, #fff8e1 0%, #fffde7 100%);
        border: 1.5px dashed #ffc107;
        border-radius: 16px;
        padding: 20px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px; flex-wrap: wrap;
    }
    .review-cta-card .cta-text h6 {
        font-weight: 700; color: #e65100; margin-bottom: 2px;
    }
    .review-cta-card .cta-text p {
        color: #888; font-size: 0.82rem; margin: 0;
    }
    .btn-star {
        background: #ffc107 !important; border: none !important;
        color: #333 !important; border-radius: 12px !important;
        padding: 10px 24px; font-weight: 700;
        display: inline-flex; align-items: center; gap: 8px;
        transition: all 0.2s;
    }
    .btn-star:hover {
        background: #ffb300 !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(255, 193, 7, 0.3);
    }

    .bottom-spacer { height: 32px; }

    /* ── Divider ── */
    .section-divider {
        height: 1px; background: #e8e8e8; margin: 24px 0;
    }

    /* ── Avatar for public reviews ── */
    .avatar-pub {
        width: 40px; height: 40px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 0.85rem;
        flex-shrink: 0; color: #33691e;
    }
</style>

<!-- ── BANNER ── -->
<div class="banner-laporan">
    <div class="banner-laporan-icon">
        <i class="bi bi-chat-dots"></i>
    </div>
    <div>
        <h4>Masukan, Laporan & Ulasan</h4>
        <p>Sampaikan masukan, laporan kerusakan, atau kelola ulasan kamar Anda</p>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show border-0 rounded-3 py-3 mb-4" style="background:#e8f5e9;color:#2e7d32;">
    <i class="bi bi-check-circle mr-1"></i> {{ session('success') }}
    <button type="button" class="close" data-dismiss="alert" style="color:#2e7d32;">&times;</button>
</div>
@endif
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 py-3 mb-4" style="background:#ffebee;color:#c62828;">
    <i class="bi bi-exclamation-circle mr-1"></i> {{ session('error') }}
    <button type="button" class="close" data-dismiss="alert" style="color:#c62828;">&times;</button>
</div>
@endif

<!-- ============================================================
     ROW 1: ULASAN SAYA — mirip admin
     ============================================================ -->
<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card card-laporan h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-bar-chart mr-2" style="color:#4caf50;font-size:1.2rem;display:flex;align-items:center;line-height:1;"></i>
                    <h5 class="section-title mb-0">Rating Saya</h5>
                </div>

                @if($totalUlasan > 0)
                <div class="d-flex align-items-center mb-4">
                    <div class="text-center mr-4">
                        <div style="font-size:2.5rem;font-weight:800;color:#2e7d32;line-height:1;">{{ $rataRating }}</div>
                        <div class="star" style="font-size:0.9rem;">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($rataRating))
                                <i class="bi bi-star-fill"></i>
                                @elseif($i - 0.5 <= $rataRating)
                                <i class="bi bi-star-half"></i>
                                @else
                                <i class="bi bi-star"></i>
                                @endif
                            @endfor
                        </div>
                        <small class="text-muted">{{ $totalUlasan }} ulasan</small>
                    </div>
                </div>

                @for($star = 5; $star >= 1; $star--)
                @php
                $count = $distribusiRatingUser[$star] ?? 0;
                @endphp
                <div class="d-flex align-items-center mb-2" style="gap:8px;">
                    <span style="font-size:0.85rem;font-weight:600;color:#555;min-width:20px;">{{ $star }}</span>
                    <i class="bi bi-star-fill" style="color:#ffc107;font-size:0.75rem;"></i>
                    <div class="rating-progress flex-grow-1">
                        <div class="rating-progress-bar" id="urp{{ $star }}"></div>
                    </div>
                    <span style="font-size:0.8rem;color:#888;min-width:30px;text-align:right;">{{ $count }}</span>
                </div>
                @endfor
                @else
                <div class="empty-state" style="padding:30px 10px;">
                    <i class="bi bi-star" style="font-size:2rem;"></i>
                    <h6 style="font-size:1rem;">Belum Ada Rating</h6>
                    <p style="font-size:0.85rem;">Anda belum memberikan ulasan.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-7 mb-4">
        <div class="card card-laporan h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-star-fill mr-2" style="color:#ffc107;font-size:1.2rem;display:flex;align-items:center;line-height:1;"></i>
                        <h5 class="section-title mb-0">Ulasan Saya</h5>
                        @if($totalUlasan > 0)
                        <span class="badge ml-2 px-3 py-2" style="border-radius:50rem;font-size:0.7rem;font-weight:600;background:#e8f5e9;color:#2e7d32;border:1px solid #c8e6c9;">
                            {{ $totalUlasan }} ulasan
                        </span>
                        @endif
                    </div>
                </div>

                @if($totalUlasan > 0)
                <div class="d-flex mb-3" style="gap:10px;flex-wrap:wrap;">
                    <div class="d-flex align-items-center px-3 py-2" style="background:#e8f5e9;border-radius:10px;">
                        <i class="bi bi-star-fill mr-2" style="color:#ffc107;"></i>
                        <strong style="font-size:1.1rem;color:#2e7d32;">{{ $rataRating }}</strong>
                        <span class="ml-1 text-muted" style="font-size:0.78rem;">rata-rata</span>
                    </div>
                    <div class="d-flex align-items-center px-3 py-2" style="background:#e3f2fd;border-radius:10px;">
                        <i class="bi bi-chat-square-text mr-2" style="color:#1565c0;"></i>
                        <strong style="font-size:1.1rem;color:#1565c0;">{{ $userReviews->whereNotNull('komentar')->count() }}</strong>
                        <span class="ml-1 text-muted" style="font-size:0.78rem;">komentar</span>
                    </div>
                </div>

                <div style="display:flex;flex-direction:column;gap:10px;max-height:400px;overflow-y:auto;padding-right:4px;">
                    @foreach($userReviews as $review)
                    <div class="review-item" style="padding:14px 16px;">
                        <div class="d-flex align-items-start" style="gap:10px;">
                            <div class="avatar-review av{{ $review->id }}">{{ $userInisial }}</div>
                            <div style="flex:1;min-width:0;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <strong style="color:#2f5233;font-size:0.85rem;">
                                        {{ $review->room ? $review->room->nama : 'Kamar dihapus' }}
                                    </strong>
                                    <div class="d-flex align-items-center" style="gap:8px;">
                                        <span class="rating-badge" style="font-size:0.75rem;padding:2px 10px;">
                                            <i class="bi bi-star-fill" style="font-size:0.65rem;"></i> {{ number_format($review->rating, 1) }}
                                        </span>
                                        <small class="text-muted" style="font-size:0.68rem;white-space:nowrap;">
                                            {{ $review->created_at->isoFormat('DD MMM YYYY') }}
                                        </small>
                                    </div>
                                </div>
                                @if($review->komentar)
                                <div class="review-komentar mt-2" style="padding:8px 12px;font-size:0.83rem;">
                                    <i class="bi bi-quote" style="color:#a5d6a7;margin-right:4px;"></i>
                                    {{ $review->komentar }}
                                </div>
                                @else
                                <div style="font-size:0.78rem;color:#aaa;font-style:italic;margin-top:4px;">
                                    Tidak ada komentar
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state">
                    <i class="bi bi-star"></i>
                    <h6>Belum Ada Ulasan</h6>
                    <p>Anda belum memberikan ulasan untuk kamar yang pernah ditempati.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     ROW 2: BERI / EDIT ULASAN
     ============================================================ -->
<div class="row">
    <div class="col-12 mb-4">
        <div class="card card-laporan">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-pencil-square mr-2" style="color:#ffc107;font-size:1.2rem;display:flex;align-items:center;line-height:1;"></i>
                    <h5 class="section-title mb-0">Beri / Edit Ulasan</h5>
                </div>

                @if($totalCompletedBookings > 0)
                <p class="text-muted mb-3" style="font-size:0.85rem;">
                    Pilih kamar yang pernah Anda tempati, lalu beri rating dan ulasan.
                </p>

                <form method="POST" action="{{ route('ulasan.store') }}" id="ulasanForm" class="form-laporan">
                    @csrf
                    <input type="hidden" id="formMethod" name="_method" value="POST">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Pilih Kamar <small class="text-danger">*</small></label>
                                <select name="booking_id" id="bookingSelect" class="form-control" required onchange="onBookingChange()">
                                    <option value="">-- Pilih Kamar --</option>
                                    @foreach($allCompletedBookings as $booking)
                                    @php
                                    $hasReview = isset($userReviewsByRoom[$booking->room_id]);
                                    $reviewData = $hasReview ? $userReviewsByRoom[$booking->room_id] : null;
                                    @endphp
                                    <option value="{{ $booking->id }}"
                                        data-has-review="{{ $hasReview ? '1' : '0' }}"
                                        data-review-id="{{ $hasReview ? $reviewData->id : '' }}"
                                        data-rating="{{ $hasReview ? $reviewData->rating : '' }}"
                                        data-judul="{{ $hasReview ? e($reviewData->judul) : '' }}"
                                        data-komentar="{{ $hasReview ? e($reviewData->komentar) : '' }}"
                                        data-room="{{ $booking->room ? $booking->room->nama : 'Kamar #' . $booking->room_id }}">
                                        {{ $booking->room ? $booking->room->nama : 'Kamar #' . $booking->room_id }}
                                        ({{ \Carbon\Carbon::parse($booking->check_in_date)->isoFormat('MMM YYYY') }})
                                        @if($hasReview) ✓ Sudah Diulas @endif
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div id="reviewFormContent" style="display:none;">
                        <div class="form-group">
                            <label>Rating <small class="text-danger">*</small></label>
                            <div class="star-rating-input" id="formStarRating">
                                <input type="radio" name="rating" value="5" id="formStar5" required>
                                <label for="formStar5" title="5 bintang"><i class="bi bi-star-fill"></i></label>
                                <input type="radio" name="rating" value="4" id="formStar4">
                                <label for="formStar4" title="4 bintang"><i class="bi bi-star-fill"></i></label>
                                <input type="radio" name="rating" value="3" id="formStar3">
                                <label for="formStar3" title="3 bintang"><i class="bi bi-star-fill"></i></label>
                                <input type="radio" name="rating" value="2" id="formStar2">
                                <label for="formStar2" title="2 bintang"><i class="bi bi-star-fill"></i></label>
                                <input type="radio" name="rating" value="1" id="formStar1">
                                <label for="formStar1" title="1 bintang"><i class="bi bi-star-fill"></i></label>
                            </div>
                            <small class="text-muted" id="formRatingLabel" style="font-size:0.78rem;">Klik bintang untuk memberi rating</small>
                        </div>

                        <div class="form-group">
                            <label>Judul Ulasan <small class="text-muted">(opsional)</small></label>
                            <input type="text" name="judul" id="formJudul" class="form-control"
                                placeholder="Contoh: Kamar nyaman dan bersih" maxlength="255">
                        </div>

                        <div class="form-group">
                            <label>Isi Ulasan <small class="text-muted">(opsional)</small></label>
                            <textarea name="komentar" id="formKomentar" class="form-control" rows="3"
                                placeholder="Ceritakan pengalaman Anda selama tinggal di kamar ini..."></textarea>
                        </div>

                        <div id="formExistingAlert" class="alert alert-info border-0 rounded-3 py-2 mb-3" style="background:#e3f2fd;color:#1565c0;display:none;">
                            <i class="bi bi-info-circle mr-1"></i> Anda sudah pernah mengulas kamar ini. <strong>Perbarui ulasan Anda di bawah.</strong>
                        </div>

                        <button type="submit" class="btn btn-kirim" id="formSubmitBtn">
                            <i class="bi bi-send"></i> <span id="formSubmitText">Kirim Ulasan</span>
                        </button>
                        <button type="button" class="btn btn-abu-outline ml-2" onclick="resetForm()" style="border-radius:12px;padding:10px 20px;">
                            <i class="bi bi-x-circle"></i> Batal
                        </button>
                    </div>

                    <div id="noBookingSelected" class="empty-state" style="padding:20px;">
                        <i class="bi bi-hand-index" style="font-size:2rem;"></i>
                        <h6 style="font-size:1rem;">Pilih Kamar Terlebih Dahulu</h6>
                        <p style="font-size:0.85rem;">Silakan pilih kamar dari daftar di atas untuk memberikan ulasan.</p>
                    </div>
                </form>
                @else
                <div class="empty-state">
                    <i class="bi bi-clock-history"></i>
                    <h6>Belum Ada Pemesanan Selesai</h6>
                    <p>Anda harus menyelesaikan masa sewa terlebih dahulu sebelum memberikan ulasan.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     ROW 3: ULASAN DARI PENGHUNI LAIN
     ============================================================ -->
<div class="row">
    <div class="col-12 mb-4">
        <div class="card card-laporan">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-people-fill mr-2" style="color:#4caf50;font-size:1.2rem;display:flex;align-items:center;line-height:1;"></i>
                        <h5 class="section-title mb-0">Ulasan Penghuni Lain</h5>
                    </div>
                    <div class="d-flex align-items-center" style="gap:12px;">
                        <span style="font-size:1.2rem;font-weight:800;color:#2e7d32;">{{ number_format($publicRataRating, 1) }}</span>
                        <span class="star" style="font-size:0.9rem;">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($publicRataRating))
                                <i class="bi bi-star-fill"></i>
                                @elseif($i - 0.5 <= $publicRataRating)
                                <i class="bi bi-star-half"></i>
                                @else
                                <i class="bi bi-star"></i>
                                @endif
                            @endfor
                        </span>
                        <span class="badge px-3 py-2" style="border-radius:50rem;font-size:0.7rem;font-weight:600;background:#e8f5e9;color:#2e7d32;border:1px solid #c8e6c9;">
                            {{ $totalPublicUlasan }} ulasan
                        </span>
                    </div>
                </div>

                @if($publicReviews->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-star"></i>
                    <h6>Belum Ada Ulasan</h6>
                    <p>Belum ada ulasan dari penghuni kost lainnya.</p>
                </div>
                @else
                {{-- Rating Distribution Public --}}
                @if($totalPublicUlasan > 0)
                <div class="d-flex align-items-center mb-4" style="gap:16px;flex-wrap:wrap;">
                    @for($star = 5; $star >= 1; $star--)
                    @php
                    $count = $publicDistribusiRating[$star] ?? 0;
                    $persen = $totalPublicUlasan > 0 ? round(($count / $totalPublicUlasan) * 100) : 0;
                    @endphp
                    <div class="d-flex align-items-center" style="gap:6px;">
                        <span style="font-size:0.8rem;font-weight:600;color:#555;min-width:16px;">{{ $star }}</span>
                        <i class="bi bi-star-fill" style="color:#ffc107;font-size:0.7rem;"></i>
                        <div class="rating-progress" style="width:80px;">
                            <div class="rating-progress-bar" id="rp{{ $star }}"></div>
                        </div>
                        <span style="font-size:0.75rem;color:#888;min-width:24px;text-align:right;">{{ $count }}</span>
                    </div>
                    @endfor
                </div>
                @endif
                <div class="section-divider"></div>
                <div class="row" style="margin:0 -6px;">
                    @foreach($publicReviews as $review)
                    @php
                    $inisial = collect(explode(' ', $review->user->name))->take(2)->map(fn($s) => strtoupper(substr($s, 0, 1)))->implode('');
                    $waktu = $review->created_at->isoFormat('DD MMM YYYY');
                    @endphp
                    <div class="col-lg-6 col-xl-4" style="padding:6px;">
                        <div class="review-item" style="height:100%;padding:14px 16px;">
                            <div class="d-flex align-items-start" style="gap:10px;">
                                <div class="avatar-pub ap{{ $review->id }}">{{ $inisial }}</div>
                                <div style="flex:1;min-width:0;">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <strong style="color:#2f5233;font-size:0.85rem;">{{ $review->user->name }}</strong>
                                            @if($review->room)
                                            <br><small class="text-muted" style="font-size:0.7rem;">{{ $review->room->nama }}</small>
                                            @endif
                                        </div>
                                        <div class="d-flex align-items-center" style="gap:6px;">
                                            <span class="rating-badge" style="font-size:0.7rem;padding:2px 8px;">
                                                <i class="bi bi-star-fill" style="font-size:0.6rem;"></i> {{ number_format($review->rating, 1) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="star my-1" style="font-size:0.8rem;">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $review->rating)
                                            <i class="bi bi-star-fill"></i>
                                            @else
                                            <i class="bi bi-star"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    @if($review->komentar)
                                    <div class="review-komentar" style="padding:8px 12px;font-size:0.83rem;">
                                        <i class="bi bi-quote" style="color:#a5d6a7;margin-right:4px;"></i>
                                        {{ $review->komentar }}
                                    </div>
                                    @endif
                                    <small class="text-muted" style="font-size:0.65rem;display:block;margin-top:4px;">{{ $waktu }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     ROW 4: FORM LAPORAN
     ============================================================ -->
<div class="row">
    <div class="col-12 mb-4">
        <div class="card card-laporan">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-send mr-2" style="color:#4caf50;font-size:1.2rem;display:flex;align-items:center;line-height:1;"></i>
                    <h5 class="section-title mb-0">Kirim Masukan & Laporan</h5>
                </div>
                <p class="text-muted mb-3" style="font-size:0.85rem;">
                    Punya masukan, laporan kerusakan, atau keluhan? Sampaikan kepada kami.
                </p>

                <form method="POST" action="/laporan" class="form-laporan">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Judul</label>
                                <input type="text" name="judul" class="form-control"
                                    placeholder="Misalnya: AC kamar kurang dingin"
                                    value="{{ old('judul') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kategori</label>
                                <select name="kategori" class="form-control" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="Masukan" {{ old('kategori') == 'Masukan' ? 'selected' : '' }}>Masukan</option>
                                    <option value="Laporan Kerusakan" {{ old('kategori') == 'Laporan Kerusakan' ? 'selected' : '' }}>Laporan Kerusakan</option>
                                    <option value="Keluhan" {{ old('kategori') == 'Keluhan' ? 'selected' : '' }}>Keluhan</option>
                                    <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Pesan</label>
                        <textarea name="pesan" class="form-control" rows="3"
                            placeholder="Tulis pesan Anda secara detail..." required>{{ old('pesan') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-kirim">
                        <i class="bi bi-send"></i> Kirim Laporan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="bottom-spacer"></div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ── Star Rating Label (for both inline form and other star inputs) ──
        document.querySelectorAll('.star-rating-input').forEach(function(container) {
            var stars = container.querySelectorAll('input[name="rating"]');
            var labelId = container.id === 'formStarRating' ? 'formRatingLabel' : 'ratingLabel';
            var label = document.getElementById(labelId);
            var labels = ['', '1 - Sangat Kurang', '2 - Kurang', '3 - Cukup', '4 - Baik', '5 - Sangat Baik'];
            stars.forEach(function(star) {
                star.addEventListener('change', function() {
                    if (this.checked && label) {
                        label.textContent = labels[this.value] || 'Klik bintang untuk memberi rating';
                    }
                });
            });
        });
    });

    // ── Dynamic Form: Create / Edit Review ──
    var reviewData = {};

    function onBookingChange() {
        var select = document.getElementById('bookingSelect');
        var formContent = document.getElementById('reviewFormContent');
        var noBooking = document.getElementById('noBookingSelected');
        var selected = select.options[select.selectedIndex];

        if (!selected || !select.value) {
            formContent.style.display = 'none';
            if (noBooking) noBooking.style.display = 'block';
            return;
        }

        if (noBooking) noBooking.style.display = 'none';
        formContent.style.display = 'block';

        var hasReview = selected.getAttribute('data-has-review') === '1';
        var rating = selected.getAttribute('data-rating');
        var judul = selected.getAttribute('data-judul') || '';
        var komentar = selected.getAttribute('data-komentar') || '';
        var reviewId = selected.getAttribute('data-review-id') || '';
        var roomName = selected.getAttribute('data-room') || '';

        // Set form action and method
        var form = document.getElementById('ulasanForm');
        var methodInput = document.getElementById('formMethod');

        if (hasReview && reviewId) {
            form.action = '{{ url("/ulasan") }}/' + reviewId;
            methodInput.value = 'PUT';
            document.getElementById('formSubmitText').textContent = 'Perbarui Ulasan';
            document.getElementById('formExistingAlert').style.display = 'block';
        } else {
            form.action = "{{ route('ulasan.store') }}";
            methodInput.value = 'POST';
            document.getElementById('formSubmitText').textContent = 'Kirim Ulasan';
            document.getElementById('formExistingAlert').style.display = 'none';
        }

        // Pre-fill rating
        var ratingRadios = document.querySelectorAll('#formStarRating input[name="rating"]');
        ratingRadios.forEach(function(radio) {
            radio.checked = (radio.value == rating);
        });

        // Update rating label
        var labels = ['', '1 - Sangat Kurang', '2 - Kurang', '3 - Cukup', '4 - Baik', '5 - Sangat Baik'];
        var label = document.getElementById('formRatingLabel');
        if (label && rating) {
            label.textContent = labels[rating] || 'Klik bintang untuk memberi rating';
        } else if (label) {
            label.textContent = 'Klik bintang untuk memberi rating';
        }

        // Trigger star color update
        ratingRadios.forEach(function(radio) {
            var event = new Event('change', { bubbles: true });
            radio.dispatchEvent(event);
        });

        // Pre-fill judul and komentar
        document.getElementById('formJudul').value = judul === 'null' ? '' : judul;
        document.getElementById('formKomentar').value = komentar === 'null' ? '' : komentar;
    }

    function resetForm() {
        var select = document.getElementById('bookingSelect');
        select.value = '';
        onBookingChange();
    }
</script>

@if(session('success'))
<script>
    Swal.fire({ icon: 'success', title: 'Terkirim!', text: `{{ session('success') }}`,
        toast: true, position: 'top-end', showConfirmButton: false, timer: 4000, timerProgressBar: true,
        didOpen: (toast) => { toast.addEventListener('mouseenter', Swal.stopTimer); toast.addEventListener('mouseleave', Swal.resumeTimer); }
    });
</script>
@endif
@if(session('error'))
<script>
    Swal.fire({ icon: 'error', title: 'Gagal!', text: `{{ session('error') }}`,
        toast: true, position: 'top-end', showConfirmButton: false, timer: 5000, timerProgressBar: true,
        didOpen: (toast) => { toast.addEventListener('mouseenter', Swal.stopTimer); toast.addEventListener('mouseleave', Swal.resumeTimer); }
    });
</script>
@endif
@if($errors->any())
@php
$errorListHtml = '<ul style="text-align:left;margin-bottom:0">'
    . collect($errors->all())->map(fn($e) => '<li>' . e($e) . '</li>')->implode('')
    . '</ul>';
@endphp
<script>
    Swal.fire({ icon: 'error', title: 'Validasi Gagal!', html: `{{ $errorListHtml }}`,
        toast: true, position: 'top-end', showConfirmButton: false, timer: 6000, timerProgressBar: true,
        didOpen: (toast) => { toast.addEventListener('mouseenter', Swal.stopTimer); toast.addEventListener('mouseleave', Swal.resumeTimer); }
    });
</script>
@endif
@endpush