@extends('layout.app1')
@section('content')

<style>
    /* ============================================================
       ULASAN ADMIN – GREEN THEME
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

    .section-title {
        font-size: 1.05rem; font-weight: 700; color: #2f5233;
    }

    .stat-icon-box {
        width: 50px; height: 50px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem; flex-shrink: 0;
    }
    .stat-icon-box.green  { background: #e8f5e9; color: #2e7d32; }
    .stat-icon-box.blue   { background: #e3f2fd; color: #1565c0; }
    .stat-icon-box.orange { background: #fff3e0; color: #e65100; }
    .stat-icon-box.purple { background: #f3e5f5; color: #6a1b9a; }
    .stat-icon-box.teal   { background: #e0f2f1; color: #00695c; }

    .btn-hijau {
        background: #4caf50 !important; border: none !important; color: #fff !important;
        border-radius: 8px !important; padding: 8px 20px; font-weight: 600;
        transition: background .2s;
    }
    .btn-hijau:hover { background: #43a047 !important; }
    .btn-hijau-outline {
        background: transparent; border: 1.5px solid #4caf50 !important;
        color: #4caf50 !important; border-radius: 8px !important;
        padding: 8px 20px; font-weight: 600; transition: all .2s;
    }
    .btn-hijau-outline:hover { background: #e8f5e9; }
    .btn-abu-outline {
        background: transparent; border: 1.5px solid #adb5bd !important;
        color: #6c757d !important; border-radius: 8px !important;
        padding: 8px 20px; font-weight: 600;
    }
    .btn-abu-outline:hover { background: #f8f9fa; }

    .form-control-custom {
        border: 1.5px solid #e0e0e0; border-radius: 10px;
        padding: 10px 14px; font-size: 0.9rem; transition: border-color .2s;
    }
    .form-control-custom:focus {
        border-color: #4caf50; box-shadow: 0 0 0 3px rgba(76,175,80,0.1); outline: none;
    }

    .star-rating {
        color: #ffc107;
        font-size: 1rem;
        letter-spacing: 1px;
    }
    .star-rating .bi-star-fill { color: #ffc107; }
    .star-rating .bi-star { color: #ddd; }

    .avatar-review {
        width: 44px; height: 44px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 1rem;
        flex-shrink: 0;
    }

    .rating-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #fff8e1;
        color: #f57f17;
        border-radius: 50rem;
        padding: 3px 12px;
        font-weight: 700;
        font-size: 0.85rem;
    }

    .text-hijau { color: #4caf50 !important; }

    .badge-hijau {
        background: #d4edda !important; color: #155724 !important;
        border-radius: 50rem !important; padding: 4px 12px; font-weight: 600; font-size: 0.75rem;
    }
    .badge-kuning {
        background: #fff3cd !important; color: #856404 !important;
        border-radius: 50rem !important; padding: 4px 12px; font-weight: 600; font-size: 0.75rem;
    }

    .rounded-3 { border-radius: 8px; }

    .empty-state { padding: 60px 20px; text-align: center; }
    .empty-state i { font-size: 3rem; color: #c8e6c9; margin-bottom: 16px; }
    .empty-state h5 { color: #558b2f; font-weight: 600; }
    .empty-state p { color: #aaa; font-size: 0.9rem; }

    .rating-progress { height: 8px; border-radius: 50rem; background: #e9ecef; overflow: hidden; }
    .rating-progress-bar { height: 100%; border-radius: 50rem; background: #4caf50; transition: width .3s; }

    /* ── Table Ulasan ── */
    .table-ulasan thead th {
        font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.5px;
        color: #999; font-weight: 700; border-bottom: 2px solid #eef2ee;
        padding: 14px 12px;
    }
    .table-ulasan tbody td {
        padding: 14px 12px; vertical-align: middle;
        border-bottom: 1px solid #f0f0f0; font-size: 0.9rem;
    }
    .table-ulasan tbody tr:hover { background: #fafff7; }

    /* ── Status Tabs ── */
    .filter-tabs {
        display: flex; gap: 8px; flex-wrap: wrap;
    }
    .filter-tab {
        padding: 6px 16px; border-radius: 50rem; font-size: 0.82rem; font-weight: 600;
        border: 1.5px solid #e0e0e0; background: #fff; color: #666;
        cursor: pointer; transition: all .2s; text-decoration: none;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .filter-tab:hover { background: #f5f5f5; text-decoration: none; color: #333; }
    .filter-tab.active {
        background: #4caf50; border-color: #4caf50; color: #fff;
        box-shadow: 0 2px 8px rgba(76,175,80,0.2);
    }
    .filter-tab .count {
        display: inline-flex; align-items: center; justify-content: center;
        min-width: 18px; height: 18px; border-radius: 50rem;
        padding: 0 5px; font-size: 0.65rem; font-weight: 700;
    }
    .filter-tab.active .count { background: rgba(255,255,255,0.25); color: #fff; }
    .filter-tab:not(.active) .count { background: #e8e8e8; color: #666; }

    /* ── Icon Alignment ── */
    .stat-icon-box i {
        display: inline-flex; align-items: center; justify-content: center;
        width: 100%; height: 100%; line-height: 1;
    }
    .ulasan-title-wrap i {
        display: inline-flex; align-items: center; line-height: 1; height: 1em;
    }
    .section-title-wrap i {
        display: inline-flex; align-items: center; line-height: 1; height: 1.1em;
    }
    .btn-search-icon {
        display: inline-flex; align-items: center; justify-content: center; line-height: 1;
    }
    .btn-reset-filter {
        display: inline-flex; align-items: center; justify-content: center; min-height: 44px;
    }
    .btn-reset-filter i {
        display: inline-flex; align-items: center; justify-content: center; line-height: 1; font-size: 0.9rem;
    }
    .badge-kuning i, .badge-hijau i {
        display: inline-flex; align-items: center; line-height: 1; vertical-align: middle;
    }

    /* ── Stat Card Clickable ── */
    .stat-card {
        cursor: pointer !important; text-decoration: none !important; display: block;
        transition: all 0.3s ease; border: 2px solid transparent !important;
    }
    .stat-card:hover {
        transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
    }
    .stat-card.active {
        border-color: #4caf50 !important; box-shadow: 0 4px 20px rgba(76,175,80,0.25) !important;
        background: #fafff7;
    }
    .stat-card.active .stat-icon-box.green  { background: #4caf50; color: #fff; }
    .stat-card.active .stat-icon-box.blue   { background: #4caf50; color: #fff; }
    .stat-card.active .stat-icon-box.orange { background: #4caf50; color: #fff; }
    .stat-card.active .stat-icon-box.purple { background: #4caf50; color: #fff; }
    .stat-card.active .stat-icon-box.teal   { background: #4caf50; color: #fff; }
    .stat-card.active strong.d-block { color: #2e7d32; }
    .stat-card.active small { color: #4caf50 !important; font-weight: 600; }

    /* ── Aksi Button ── */
    .btn-aksi {
        display: inline-flex; align-items: center; justify-content: center;
        width: 34px; height: 34px; border-radius: 8px; border: 1.5px solid #e0e0e0;
        background: #fff; color: #666; font-size: 0.9rem;
        transition: all .2s; cursor: pointer; text-decoration: none;
    }
    .btn-aksi:hover { background: #f5f5f5; }
    .btn-aksi.text-success:hover { background: #e8f5e9; border-color: #4caf50; }
    .btn-aksi.text-danger:hover { background: #ffebee; border-color: #ef5350; }

    /* ── Review Card for detail ── */
    .review-card {
        background: #fafff7; border: 1px solid #e8f5e9; border-radius: 12px; padding: 16px;
    }
</style>

<!-- ============================================================
     BANNER – MANAJEMEN ULASAN
     ============================================================ -->
<div class="row mb-2">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap align-items-center mb-3 ulasan-title-wrap">
                    
                    <div>
                        <h4 class="section-title mb-1">Manajemen Ulasan</h4>
                        <small class="text-muted">Kelola ulasan dan penilaian dari penghuni kost</small>
                    </div>
                </div>

                <div class="d-flex flex-wrap" style="gap:16px;">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon-box purple mr-2"><i class="bi bi-star"></i></div>
                        <div>
                            <strong class="d-block" style="font-size:1.2rem;">{{ $totalUlasan }}</strong>
                            <small class="text-muted">Total Ulasan</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="stat-icon-box green mr-2"><i class="bi bi-person-check"></i></div>
                        <div>
                            <strong class="d-block" style="font-size:1.2rem;">{{ $totalPenggunaAktif }}</strong>
                            <small class="text-muted">Aktif</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="stat-icon-box orange mr-2"><i class="bi bi-chat-square-text"></i></div>
                        <div>
                            <strong class="d-block" style="font-size:1.2rem;">{{ $totalKomentar }}</strong>
                            <small class="text-muted">Komentar</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="stat-icon-box teal mr-2"><i class="bi bi-building"></i></div>
                        <div>
                            <strong class="d-block" style="font-size:1.2rem;">{{ $totalKamarDiulas }}</strong>
                            <small class="text-muted">Kamar Diulas</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- ============================================================
         KOLOM KIRI: DISTRIBUSI RATING
         ============================================================ -->
    <div class="col-lg-4 mb-4">
        <div class="card card-custom h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3 section-title-wrap">
                    <i class="bi bi-bar-chart mr-2" style="color:#4caf50;font-size:1.1rem;"></i>
                    <h5 class="section-title mb-0">Distribusi Rating</h5>
                </div>

                @if($totalUlasan > 0)
                <div class="d-flex align-items-center mb-4">
                    <div class="text-center mr-4">
                        <div style="font-size:2.5rem;font-weight:800;color:#2e7d32;line-height:1;">{{ $rataRating }}</div>
                        <div class="star-rating" style="font-size:0.9rem;">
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
                $count = $distribusiRating[$star] ?? 0;
                $persen = $totalUlasan > 0 ? round(($count / $totalUlasan) * 100) : 0;
                @endphp
                <div class="d-flex align-items-center mb-2" style="gap:8px;">
                    <span style="font-size:0.85rem;font-weight:600;color:#555;min-width:20px;">{{ $star }}</span>
                    <i class="bi bi-star-fill" style="color:#ffc107;font-size:0.75rem;"></i>
                    <div class="rating-progress flex-grow-1">
                        @php $ratingBarHtml = sprintf('<div class="rating-progress-bar" %s="width: %s%%;"></div>', 'style', $persen); @endphp
                        {!! $ratingBarHtml !!}
                    </div>
                    <span style="font-size:0.8rem;color:#888;min-width:30px;text-align:right;">{{ $count }}</span>
                </div>
                @endfor
                @else
                <div class="empty-state" style="padding:30px 10px;">
                    <i class="bi bi-star" style="font-size:2rem;"></i>
                    <h5 style="font-size:1rem;">Belum Ada Rating</h5>
                    <p style="font-size:0.85rem;">Belum ada ulasan dari penghuni.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- ============================================================
         KOLOM KANAN: TABEL ULASAN
         ============================================================ -->
    <div class="col-lg-8 mb-4">
        <div class="card card-custom h-100">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center section-title-wrap">
                        <i class="bi bi-chat-square-quote mr-2" style="color:#4caf50;font-size:1.1rem;"></i>
                        <h5 class="section-title mb-0">Ulasan Terbaru</h5>
                        @if($totalUlasan > 0)
                        <span class="badge badge-hijau ml-2">{{ $totalUlasan }} ulasan</span>
                        @endif
                    </div>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 py-2" style="background:#e8f5e9;color:#2e7d32;">
                    <i class="bi bi-check-circle mr-1"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" style="color:#2e7d32;">&times;</button>
                </div>
                @endif

                <!-- SEARCH & FILTER -->
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-3" style="gap:12px;">
                    <form method="GET" action="{{ url('/admin/ulasan') }}" class="flex-grow-1">
                        <div class="input-group" style="border-radius:10px;overflow:hidden;border:1.5px solid #e0e0e0;max-width:320px;">
                            <input type="text" name="search" class="form-control border-0" placeholder="Cari nama pengguna..."
                                value="{{ request('search') }}" style="padding:8px 14px;font-size:0.85rem;">
                            <div class="input-group-append">
                                <button class="btn btn-hijau border-0 rounded-0 btn-search-icon" type="submit">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                    <div class="filter-tabs">
                        <a href="{{ url('/admin/ulasan') }}" class="filter-tab {{ !request('status') && !request('rating') ? 'active' : '' }}">
                            <i class="bi bi-grid"></i> Semua
                            <span class="count">{{ $totalUlasan }}</span>
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'baru', 'rating' => null]) }}" class="filter-tab {{ request('status') == 'baru' ? 'active' : '' }}">
                            <i class="bi bi-chat-square-dots"></i> Baru
                            <span class="count">{{ $totalBaru }}</span>
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'dibaca', 'rating' => null]) }}" class="filter-tab {{ request('status') == 'dibaca' ? 'active' : '' }}">
                            <i class="bi bi-check2-all"></i> Dibaca
                            <span class="count">{{ $totalUlasan - $totalBaru }}</span>
                        </a>
                    </div>
                </div>

                <!-- FILTER RATING -->
                <div class="d-flex flex-wrap align-items-center mb-3" style="gap:6px;">
                    <small class="text-muted mr-1" style="font-weight:600;">Rating:</small>
                    <a href="{{ request()->fullUrlWithQuery(['rating' => null]) }}"
                        class="filter-tab {{ !request('rating') ? 'active' : '' }}" style="padding:3px 10px;font-size:0.75rem;">Semua</a>
                    @for($r = 5; $r >= 1; $r--)
                    <a href="{{ request()->fullUrlWithQuery(['rating' => $r]) }}"
                        class="filter-tab {{ request('rating') == (string)$r ? 'active' : '' }}" style="padding:3px 10px;font-size:0.75rem;">
                        {{ $r }} <i class="bi bi-star-fill" style="font-size:0.6rem;color:#ffc107;"></i>
                    </a>
                    @endfor
                    @if(request('search') || request('status') || request('rating'))
                    <a href="{{ url('/admin/ulasan') }}" class="btn btn-sm btn-abu-outline ml-1" style="padding:3px 10px;font-size:0.75rem;">
                        <i class="bi bi-x-lg"></i> Reset
                    </a>
                    @endif
                </div>

                <!-- TABEL -->
                @if($reviews->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-chat-square-heart"></i>
                    <h5>Tidak Ada Ulasan</h5>
                    <p>Belum ada ulasan yang sesuai dengan filter yang dipilih.</p>
                </div>
                @else
                <div class="table-responsive">
                    @php
                    $warnaInisial = ['#dcedc8','#c8e6c9','#f0f4c3','#d7ccc8','#e1bee7','#b3e5fc','#b2dfdb','#ffe0b2','#ffccbc','#c5cae9'];
                    @endphp
                    <table class="table table-borderless table-hover table-ulasan mb-0">
                        <thead>
                            <tr>
                                <th>Pengguna</th>
                                <th>Tanggal</th>
                                <th>Rating</th>
                                <th>Isi Ulasan</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reviews as $review)
                            @php
                            $inisial = collect(explode(' ', $review->user->name))->take(2)->map(fn($s) => strtoupper(substr($s, 0, 1)))->implode('');
                            $bg = $warnaInisial[crc32($review->user->name) % count($warnaInisial)];
                            $waktu = $review->created_at->isoFormat('DD MMM YYYY');
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-review mr-2" {{ 'style="background: ' . $bg . '; color: #33691e; width: 36px; height: 36px; font-size: 0.85rem;"' }}>{{ $inisial }}</div>
                                        <div>
                                            <strong style="color:#2f5233;font-size:0.9rem;">{{ $review->user->name }}</strong>
                                            @if($review->room)
                                            <br><small class="text-muted" style="font-size:0.75rem;">{{ $review->room->nama }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span style="font-size:0.85rem;color:#666;">{{ $waktu }}</span>
                                    <br><small class="text-muted" style="font-size:0.7rem;">{{ $review->created_at->diffForHumans() }}</small>
                                </td>
                                <td>
                                    <span class="rating-badge"><i class="bi bi-star-fill" style="font-size:0.7rem;"></i>{{ number_format($review->rating, 1) }}</span>
                                </td>
                                <td style="max-width:250px;">
                                    @if($review->komentar)
                                    <span style="font-size:0.85rem;color:#444;display:-webkit-box;-webkit-line-clamp:2;line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                        "{{ $review->komentar }}"
                                    </span>
                                    @else
                                    <span class="text-muted" style="font-size:0.8rem;font-style:italic;">Tidak ada komentar</span>
                                    @endif
                                </td>
                                <td>
                                    @if($review->status == 'baru')
                                    <span class="badge-kuning"><i class="bi bi-clock mr-1"></i>Baru</span>
                                    @else
                                    <span class="badge-hijau"><i class="bi bi-check2 mr-1"></i>Dibaca</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center" style="gap:6px;">
                                        <!-- Tombol Mark as Read -->
                                        @if($review->status == 'baru')
                                        <form action="{{ route('admin.ulasan.mark-read', $review->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <button type="submit" class="btn-aksi text-success" title="Tandai dibaca">
                                                <i class="bi bi-check2"></i>
                                            </button>
                                        </form>
                                        @endif
                                        <!-- Tombol Detail -->
                                        <button type="button" class="btn-aksi" title="Lihat detail"
                                            data-toggle="modal" data-target="#detailModal{{ $review->id }}">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <!-- Tombol Hapus -->
                                        <form action="{{ route('admin.ulasan.destroy', $review->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin hapus ulasan dari {{ $review->user->name }}?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-aksi text-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     MODAL DETAIL ULASAN
     ============================================================ -->
@foreach($reviews as $review)
@php
$inisial = collect(explode(' ', $review->user->name))->take(2)->map(fn($s) => strtoupper(substr($s, 0, 1)))->implode('');
$bg = $warnaInisial[crc32($review->user->name) % count($warnaInisial)];
@endphp
<div class="modal fade" id="detailModal{{ $review->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border:none;border-radius:16px;box-shadow:0 10px 40px rgba(0,0,0,0.12);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold section-title">
                    <i class="bi bi-star-fill mr-2" style="color:#ffc107;"></i> Detail Ulasan
                </h5>
                <button type="button" class="close" data-dismiss="modal" style="font-size:1.8rem;">&times;</button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar-review mr-3" {{ 'style="background: ' . $bg . '; color: #33691e;"' }}>{{ $inisial }}</div>
                    <div>
                        <strong style="color:#2f5233;font-size:1rem;">{{ $review->user->name }}</strong>
                        @if($review->room)
                        <br><small class="text-muted">{{ $review->room->nama }}</small>
                        @endif
                    </div>
                    <span class="rating-badge ml-auto">
                        <i class="bi bi-star-fill" style="font-size:0.7rem;"></i> {{ number_format($review->rating, 1) }}
                    </span>
                </div>
                <div class="star-rating mb-3">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= $review->rating)
                        <i class="bi bi-star-fill"></i>
                        @else
                        <i class="bi bi-star"></i>
                        @endif
                    @endfor
                </div>
                @if($review->komentar)
                <div class="review-card">
                    <p class="mb-0" style="color:#444;font-size:0.95rem;line-height:1.6;font-style:italic;">
                        "{{ $review->komentar }}"
                    </p>
                </div>
                @else
                <div class="review-card text-center">
                    <p class="mb-0 text-muted" style="font-size:0.9rem;">Tidak ada komentar tertulis</p>
                </div>
                @endif
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <small class="text-muted">
                        <i class="bi bi-calendar3 mr-1"></i> {{ $review->created_at->isoFormat('DD MMM YYYY, HH:mm') }}
                    </small>
                    @if($review->status == 'baru')
                    <span class="badge-kuning"><i class="bi bi-clock mr-1"></i>Baru</span>
                    @else
                    <span class="badge-hijau"><i class="bi bi-check2 mr-1"></i>Dibaca</span>
                    @endif
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-abu-outline" data-dismiss="modal">Tutup</button>
                @if($review->status == 'baru')
                <form action="{{ route('admin.ulasan.mark-read', $review->id) }}" method="POST" class="d-inline">
                    @csrf @method('PUT')
                    <button type="submit" class="btn btn-hijau">
                        <i class="bi bi-check2 mr-1"></i> Tandai Dibaca
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endforeach

<div style="height:24px;"></div>

@endsection
