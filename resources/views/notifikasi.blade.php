@extends('layout.app')
@section('content')
<style>
    .notif-page-card {
        background: #fff; border: none !important; border-radius: 15px !important;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        overflow: hidden;
    }
    .notif-page-header {
        background: linear-gradient(135deg, #f0f7ec, #e8f3e0);
        padding: 24px 28px;
        border-bottom: 1px solid #e0e8d8;
    }
    .notif-page-header h4 {
        margin: 0; font-weight: 700; color: #2f5233;
    }
    .notif-page-header p {
        margin: 4px 0 0; color: #6a8f5a; font-size: 14px;
    }
    .notif-page-item {
        display: flex; align-items: flex-start; gap: 14px;
        padding: 18px 28px;
        border-bottom: 1px solid #f0f0f0;
        transition: background .2s;
        text-decoration: none; color: inherit;
    }
    .notif-page-item:hover {
        background: #fafff7; text-decoration: none;
    }
    .notif-page-item:last-child {
        border-bottom: none;
    }
    .notif-page-item-unread {
        background: #fafff7;
        border-left: 3px solid #5f8f3d;
    }
    .notif-page-icon {
        width: 44px; height: 44px; border-radius: 50%;
        background: #e8f3e0; display: flex; align-items: center;
        justify-content: center; flex-shrink: 0;
    }
    .notif-page-icon i {
        font-size: 18px; color: #5f8f3d;
    }
    .notif-page-content {
        flex: 1; min-width: 0;
    }
    .notif-page-content .title {
        font-size: 15px; font-weight: 600; color: #333;
        margin-bottom: 2px;
    }
    .notif-page-content .desc {
        font-size: 13px; color: #888; margin-bottom: 4px;
        overflow: hidden; display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; line-clamp: 2;
    }
    .notif-page-content .meta {
        font-size: 12px; color: #aaa;
    }
    .notif-page-content .meta .type-badge {
        display: inline-block;
        background: #f0f7ec; color: #5f8f3d;
        padding: 1px 10px; border-radius: 10px; font-weight: 600;
        margin-right: 8px;
    }
    .notif-page-status {
        flex-shrink: 0; display: flex; flex-direction: column; align-items: flex-end; gap: 6px;
    }
    .notif-page-dot {
        width: 10px; height: 10px; border-radius: 50%;
        background: #5f8f3d; display: inline-block;
    }
    .notif-page-badge {
        font-size: 11px; font-weight: 600; padding: 2px 10px;
        border-radius: 10px;
    }
    .notif-page-badge.baru { background: #fff3cd; color: #856404; }
    .notif-page-badge.dibaca { background: #d4edda; color: #155724; }

    .notif-empty-state {
        padding: 60px 20px; text-align: center;
    }
    .notif-empty-state i {
        font-size: 48px; color: #c8e6c9; display: block; margin-bottom: 16px;
    }
    .notif-empty-state h5 {
        color: #558b2f; font-weight: 600;
    }
    .notif-empty-state p {
        color: #aaa; font-size: 14px;
    }

    .filter-tabs {
        display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 0;
    }
    .filter-tab {
        padding: 6px 16px; border-radius: 50rem; font-size: 0.82rem; font-weight: 600;
        border: 1.5px solid #e0e0e0; background: #fff; color: #666;
        cursor: pointer; transition: all .2s; text-decoration: none;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .filter-tab:hover { background: #f5f5f5; text-decoration: none; color: #333; }
    .filter-tab.active {
        background: #5f8f3d; border-color: #5f8f3d; color: #fff;
        box-shadow: 0 2px 8px rgba(95,143,61,0.2);
    }
    .filter-tab .count {
        display: inline-flex; align-items: center; justify-content: center;
        min-width: 18px; height: 18px; border-radius: 50rem;
        padding: 0 5px; font-size: 0.65rem; font-weight: 700;
    }
    .filter-tab.active .count { background: rgba(255,255,255,0.25); color: #fff; }
    .filter-tab:not(.active) .count { background: #e8e8e8; color: #666; }
</style>

<div class="row">
    <div class="col-12">
        <div class="notif-page-card">
            <div class="notif-page-header d-flex flex-wrap align-items-center justify-content-between">
                <div>
                    <h4><i class="bi bi-bell mr-2"></i> Notifikasi</h4>
                    <p>Semua pemberitahuan dan laporan Anda</p>
                </div>
                <div class="filter-tabs">
                    <a href="{{ url('/notifikasi') }}" class="filter-tab {{ !request('status') ? 'active' : '' }}">
                        Semua
                        <span class="count">{{ $totalNotif }}</span>
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'baru']) }}" class="filter-tab {{ request('status') == 'baru' ? 'active' : '' }}">
                        <i class="bi bi-clock"></i> Baru
                        <span class="count">{{ $totalBaru }}</span>
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'dibaca']) }}" class="filter-tab {{ request('status') == 'dibaca' ? 'active' : '' }}">
                        <i class="bi bi-check2"></i> Dibaca
                        <span class="count">{{ $totalNotif - $totalBaru }}</span>
                    </a>
                </div>
            </div>

            @if($notifications->isEmpty())
                <div class="notif-empty-state">
                    <i class="bi bi-bell-slash"></i>
                    <h5>Tidak Ada Notifikasi</h5>
                    <p>Belum ada notifikasi untuk ditampilkan.</p>
                </div>
            @else
                @php
                    $filterStatus = request('status');
                    $filtered = $notifications;
                    if ($filterStatus === 'baru') {
                        $filtered = $notifications->where('is_read', false);
                    } elseif ($filterStatus === 'dibaca') {
                        $filtered = $notifications->where('is_read', true);
                    }
                @endphp

                @forelse($filtered as $notif)
                    <a class="notif-page-item notif-click {{ !$notif->is_read ? 'notif-page-item-unread' : '' }}"
                       href="{{ $notif->link }}"
                       data-notif-id="{{ $notif->id }}"
                       data-notif-read="{{ $notif->is_read ? '1' : '0' }}">
                        <div class="notif-page-icon">
                            @if($notif->type == 'booking')
                                <i class="bi bi-calendar-check"></i>
                            @elseif($notif->type == 'booking_status')
                                <i class="bi bi-arrow-left-right"></i>
                            @elseif($notif->type == 'report')
                                <i class="bi bi-chat-dots"></i>
                            @else
                                <i class="bi bi-bell"></i>
                            @endif
                        </div>
                        <div class="notif-page-content">
                            <div class="title">{{ $notif->title }}</div>
                            @if($notif->message)
                                <div class="desc">{{ $notif->message }}</div>
                            @endif
                            <div class="meta">
                                <span class="type-badge">
                                    @if($notif->type == 'booking') Pemesanan
                                    @elseif($notif->type == 'booking_status') Status Booking
                                    @elseif($notif->type == 'report') Laporan
                                    @else Notifikasi
                                    @endif
                                </span>
                                {{ $notif->created_at->isoFormat('DD MMM YYYY, HH:mm') }}
                            </div>
                        </div>
                        <div class="notif-page-status">
                            @if(!$notif->is_read)
                                <span class="notif-page-dot"></span>
                                <span class="notif-page-badge baru">Baru</span>
                            @else
                                <span class="notif-page-badge dibaca">Dibaca</span>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="notif-empty-state">
                        <i class="bi bi-filter-circle"></i>
                        <h5>Tidak Ada Hasil</h5>
                        <p>Tidak ada notifikasi dengan filter yang dipilih.</p>
                    </div>
                @endforelse
            @endif
        </div>
    </div>
</div>
@endsection
