@extends('layout.app1')
@section('content')

@php
$kategoriList = ['Masukan', 'Laporan Kerusakan', 'Keluhan', 'Lainnya'];
$kategoriIcon = ['Masukan' => 'bi-chat-square-text', 'Laporan Kerusakan' => 'bi-tools', 'Keluhan' => 'bi-exclamation-triangle', 'Lainnya' => 'bi-three-dots'];
$kategoriClass = ['Masukan' => 'masukan', 'Laporan Kerusakan' => 'kerusakan', 'Keluhan' => 'keluhan', 'Lainnya' => 'lainnya'];
$warnaInisial = ['#dcedc8','#c8e6c9','#f0f4c3','#d7ccc8','#e1bee7','#b3e5fc','#b2dfdb','#ffe0b2','#ffccbc','#c5cae9'];
@endphp

<style>
    /* ============================================================
       LAPORAN ADMIN – GREEN THEME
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
    .stat-icon-box i {
        display: inline-flex; align-items: center; justify-content: center;
        width: 100%; height: 100%; line-height: 1;
    }
    .stat-icon-box.red    { background: #ffebee; color: #c62828; }
    .stat-icon-box.orange { background: #fff3e0; color: #e65100; }
    .stat-icon-box.blue   { background: #e3f2fd; color: #1565c0; }
    .stat-icon-box.green  { background: #e8f5e9; color: #2e7d32; }
    .stat-icon-box.purple { background: #f3e5f5; color: #6a1b9a; }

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

    /* ── Badges ── */
    .badge-baru {
        background: #fff3cd !important; color: #856404 !important;
        border-radius: 50rem !important; padding: 4px 12px; font-weight: 600; font-size: 0.75rem;
        display: inline-flex; align-items: center; gap: 4px;
    }
    .badge-dibaca {
        background: #d4edda !important; color: #155724 !important;
        border-radius: 50rem !important; padding: 4px 12px; font-weight: 600; font-size: 0.75rem;
        display: inline-flex; align-items: center; gap: 4px;
    }
    .badge-selesai {
        background: #c8e6c9 !important; color: #2e7d32 !important;
        border-radius: 50rem !important; padding: 4px 12px; font-weight: 600; font-size: 0.75rem;
        display: inline-flex; align-items: center; gap: 4px;
    }

    .badge-kategori {
        display: inline-flex; align-items: center; gap: 4px;
        border-radius: 50rem; padding: 3px 10px; font-weight: 600; font-size: 0.72rem;
    }
    .badge-kategori.masukan    { background: #e3f2fd; color: #0d47a1; }
    .badge-kategori.kerusakan  { background: #ffebee; color: #b71c1c; }
    .badge-kategori.keluhan    { background: #fff3e0; color: #e65100; }
    .badge-kategori.lainnya    { background: #f3e5f5; color: #6a1b9a; }

    .badge-kategori i {
        display: inline-flex; align-items: center; line-height: 1; font-size: 0.65rem;
    }

    /* ── Filter Tabs ── */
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
    .filter-tab.active .category-dot { background: rgba(255,255,255,0.4); }

    /* ── Table ── */
    .table-laporan thead th {
        font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.5px;
        color: #999; font-weight: 700; border-bottom: 2px solid #eef2ee;
        padding: 14px 12px;
    }
    .table-laporan tbody td {
        padding: 14px 12px; vertical-align: middle;
        border-bottom: 1px solid #f0f0f0; font-size: 0.9rem;
    }
    .table-laporan tbody tr:hover { background: #fafff7; }
    .table-laporan tbody tr.status-baru td:first-child {
        border-left: 3px solid #ff9800;
    }

    .btn-aksi {
        display: inline-flex; align-items: center; justify-content: center;
        width: 34px; height: 34px; border-radius: 8px; border: 1.5px solid #e0e0e0;
        background: #fff; color: #666; font-size: 0.9rem;
        transition: all .2s; cursor: pointer; text-decoration: none;
    }
    .btn-aksi:hover { background: #f5f5f5; }
    .btn-aksi.text-success:hover { background: #e8f5e9; border-color: #4caf50; }
    .btn-aksi.text-danger:hover { background: #ffebee; border-color: #ef5350; }
    .btn-aksi.text-primary:hover { background: #e3f2fd; border-color: #42a5f5; }

    .empty-state { padding: 60px 20px; text-align: center; }
    .empty-state i { font-size: 3rem; color: #c8e6c9; margin-bottom: 16px; }
    .empty-state h5 { color: #558b2f; font-weight: 600; }
    .empty-state p { color: #aaa; font-size: 0.9rem; }

    .rounded-3 { border-radius: 8px; }

    .avatar-laporan {
        width: 40px; height: 40px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 0.95rem;
        flex-shrink: 0;
    }

    .pesan-preview {
        overflow: hidden;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        line-clamp: 2;
    }

    .report-detail-card {
        background: #fafff7;
        border: 1px solid #e8f5e9;
        border-radius: 12px;
        padding: 20px;
    }

    .form-control-custom {
        border: 1.5px solid #e0e0e0; border-radius: 10px;
        padding: 10px 14px; font-size: 0.9rem;
        transition: border-color .2s;
    }
    .form-control-custom:focus {
        border-color: #4caf50;
        box-shadow: 0 0 0 3px rgba(76,175,80,0.1);
        outline: none;
    }
</style>

<!-- ============================================================
     BANNER – LAPORAN & MASUKAN
     ============================================================ -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap align-items-center mb-3">
                    
                    <div>
                        <h4 class="section-title mb-1">Laporan & Masukan</h4>
                        <small class="text-muted">Kelola laporan dan masukan dari penghuni kost</small>
                    </div>
                </div>

                
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center">
                        <h5 class="section-title mb-0">Daftar Laporan</h5>
                        @if($totalLaporan > 0)
                        <span class="badge badge-baru ml-2" style="font-size:0.72rem;">{{ $totalLaporan }} laporan</span>
                        @endif
                    </div>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 py-2" style="background:#e8f5e9;color:#2e7d32;">
                    <i class="bi bi-check-circle mr-1"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" style="color:#2e7d32;">&times;</button>
                </div>
                @endif

                <!-- SEARCH & FILTER STATUS -->
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-3" style="gap:12px;">
                    <form method="GET" action="{{ url('/admin/laporan') }}" class="flex-grow-1">
                        <div class="input-group" style="border-radius:10px;overflow:hidden;border:1.5px solid #e0e0e0;max-width:320px;">
                            <input type="text" name="search" class="form-control border-0" placeholder="Cari nama pengguna..."
                                value="{{ request('search') }}" style="padding:8px 14px;font-size:0.85rem;">
                            <input type="hidden" name="status" value="{{ request('status') }}">
                            <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                            <div class="input-group-append">
                                <button class="btn btn-hijau border-0 rounded-0" type="submit">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                    <div class="filter-tabs">
                        <a href="{{ url('/admin/laporan') }}" class="filter-tab {{ !request('status') && !request('kategori') ? 'active' : '' }}">
                            <i class="bi bi-grid"></i> Semua
                            <span class="count">{{ $totalLaporan }}</span>
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'baru', 'kategori' => null]) }}" class="filter-tab {{ request('status') == 'baru' ? 'active' : '' }}">
                            <i class="bi bi-clock"></i> Baru
                            <span class="count">{{ $totalBaru }}</span>
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'dibaca', 'kategori' => null]) }}" class="filter-tab {{ request('status') == 'dibaca' ? 'active' : '' }}">
                            <i class="bi bi-check2"></i> Dibaca
                            <span class="count">{{ $totalDibaca }}</span>
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'selesai', 'kategori' => null]) }}" class="filter-tab {{ request('status') == 'selesai' ? 'active' : '' }}">
                            <i class="bi bi-check2-all"></i> Selesai
                            <span class="count">{{ $totalSelesai }}</span>
                        </a>
                    </div>
                </div>

                <!-- FILTER KATEGORI -->
                <div class="d-flex flex-wrap align-items-center mb-3" style="gap:6px;">
                    <small class="text-muted mr-1" style="font-weight:600;">Kategori:</small>
                    <a href="{{ request()->fullUrlWithQuery(['kategori' => null]) }}"
                        class="filter-tab {{ !request('kategori') ? 'active' : '' }}" style="padding:3px 10px;font-size:0.75rem;">
                        Semua
                    </a>
                    @foreach($kategoriList as $kat)
                    <a href="{{ request()->fullUrlWithQuery(['kategori' => $kat]) }}"
                        class="filter-tab {{ request('kategori') == $kat ? 'active' : '' }}" style="padding:3px 10px;font-size:0.75rem;">
                        <i class="bi {{ $kategoriIcon[$kat] }}" style="font-size:0.65rem;"></i>
                        {{ $kat }}
                    </a>
                    @endforeach
                    @if(request('search') || request('status') || request('kategori'))
                    <a href="{{ url('/admin/laporan') }}" class="btn btn-sm btn-abu-outline ml-1" style="padding:3px 10px;font-size:0.75rem;">
                        <i class="bi bi-x-lg"></i> Reset
                    </a>
                    @endif
                </div>

                <!-- TABEL -->
                @if($reports->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h5>Belum Ada Laporan</h5>
                    <p>Belum ada laporan atau masukan dari penghuni.</p>
                </div>
                @else
                <div class="table-responsive">
                    @php
                    @endphp
                    <table class="table table-borderless table-hover table-laporan mb-0">
                        <thead>
                            <tr>
                                <th>Pengguna</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Pesan</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reports as $report)
                            @php
                            $inisial = collect(explode(' ', $report->user->name))->take(2)->map(fn($s) => strtoupper(substr($s, 0, 1)))->implode('');
                            $bg = $warnaInisial[crc32($report->user->name) % count($warnaInisial)];
                            $iconKat = $kategoriIcon[$report->kategori] ?? 'bi-chat-dots';
                            $classKat = $kategoriClass[$report->kategori] ?? 'lainnya';
                            @endphp
                            <tr class="{{ $report->status == 'baru' ? 'status-baru' : '' }}">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-laporan mr-2" {{ 'style="background: ' . $bg . '; color: #33691e;"' }}>{{ $inisial }}</div>
                                        <div>
                                            <strong style="color:#2f5233;font-size:0.9rem;">{{ $report->user->name }}</strong>
                                            <br><small class="text-muted" style="font-size:0.7rem;">{{ '@' . $report->user->username }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span style="font-weight:600;color:#333;font-size:0.85rem;">{{ $report->judul }}</span>
                                </td>
                                <td>
                                    <span class="badge-kategori {{ $classKat }}">
                                        <i class="bi {{ $iconKat }}"></i>
                                        {{ $report->kategori }}
                                    </span>
                                </td>
                                <td style="max-width:220px;">
                                    <span class="pesan-preview" style="font-size:0.83rem;color:#555;">
                                        {{ $report->pesan }}
                                    </span>
                                </td>
                                <td>
                                    <span style="font-size:0.85rem;color:#666;">{{ $report->created_at->isoFormat('DD MMM YYYY') }}</span>
                                    <br><small class="text-muted" style="font-size:0.7rem;">{{ $report->created_at->diffForHumans() }}</small>
                                </td>
                                <td>
                                    @if($report->status == 'baru')
                                    <span class="badge-baru"><i class="bi bi-clock"></i> Baru</span>
                                    @elseif($report->status == 'dibaca')
                                    <span class="badge-dibaca"><i class="bi bi-check2"></i> Dibaca</span>
                                    @else
                                    <span class="badge-selesai"><i class="bi bi-check2-all"></i> Selesai</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center" style="gap:6px;">
                                        @if($report->status == 'baru')
                                        <form action="{{ route('admin.laporan.update-status', $report->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="status" value="dibaca">
                                            <button type="submit" class="btn-aksi text-success" title="Tandai dibaca">
                                                <i class="bi bi-check2"></i>
                                            </button>
                                        </form>
                                        @endif
                                        @if($report->status == 'dibaca')
                                        <form action="{{ route('admin.laporan.update-status', $report->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="status" value="selesai">
                                            <button type="submit" class="btn-aksi text-success" title="Tandai selesai">
                                                <i class="bi bi-check2-all"></i>
                                            </button>
                                        </form>
                                        @endif
                                        <button type="button" class="btn-aksi text-primary" title="Lihat detail"
                                            data-toggle="modal" data-target="#detailModal{{ $report->id }}">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <form action="{{ route('admin.laporan.destroy', $report->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin hapus laporan dari {{ $report->user->name }}?')">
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
     MODAL DETAIL LAPORAN
     ============================================================ -->
@foreach($reports as $report)
@php
$inisial = collect(explode(' ', $report->user->name))->take(2)->map(fn($s) => strtoupper(substr($s, 0, 1)))->implode('');
$bg = $warnaInisial[crc32($report->user->name) % count($warnaInisial)];
$iconKat = $kategoriIcon[$report->kategori] ?? 'bi-chat-dots';
$classKat = $kategoriClass[$report->kategori] ?? 'lainnya';
@endphp
<div class="modal fade" id="detailModal{{ $report->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border:none;border-radius:16px;box-shadow:0 10px 40px rgba(0,0,0,0.12);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold section-title">
                    <i class="bi bi-chat-dots mr-2" style="color:#4caf50;"></i> Detail Laporan
                </h5>
                <button type="button" class="close" data-dismiss="modal" style="font-size:1.8rem;">&times;</button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex align-items-center mb-3" style="gap:12px;">
                    <div class="avatar-laporan" {{ 'style="background: ' . $bg . '; color: #33691e; width: 44px; height: 44px; font-size: 1rem;"' }}>{{ $inisial }}</div>
                    <div>
                        <strong style="color:#2f5233;font-size:1rem;">{{ $report->user->name }}</strong>
                        <br><small class="text-muted">{{ '@' . $report->user->username }}</small>
                    </div>
                    @if($report->status == 'baru')
                    <span class="badge-baru ml-auto"><i class="bi bi-clock"></i> Baru</span>
                    @elseif($report->status == 'dibaca')
                    <span class="badge-dibaca ml-auto"><i class="bi bi-check2"></i> Dibaca</span>
                    @else
                    <span class="badge-selesai ml-auto"><i class="bi bi-check2-all"></i> Selesai</span>
                    @endif
                </div>

                <div class="d-flex align-items-center mb-3" style="gap:8px;">
                    <span class="badge-kategori {{ $classKat }}" style="font-size:0.8rem;">
                        <i class="bi {{ $iconKat }}"></i>
                        {{ $report->kategori }}
                    </span>
                </div>

                <div class="mb-3">
                    <small class="text-muted" style="font-weight:600;display:block;margin-bottom:4px;">Judul</small>
                    <p class="mb-0" style="font-weight:700;font-size:1.1rem;color:#2f5233;">{{ $report->judul }}</p>
                </div>

                <div class="mb-3">
                    <small class="text-muted" style="font-weight:600;display:block;margin-bottom:6px;">Pesan</small>
                    <div class="report-detail-card">
                        <p class="mb-0" style="color:#444;font-size:0.95rem;line-height:1.7;white-space:pre-wrap;">{{ $report->pesan }}</p>
                    </div>
                </div>

                <small class="text-muted">
                    <i class="bi bi-calendar3 mr-1"></i> {{ $report->created_at->isoFormat('DD MMM YYYY, HH:mm') }}
                </small>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-abu-outline" data-dismiss="modal">Tutup</button>
                @if($report->status == 'baru')
                <form action="{{ route('admin.laporan.update-status', $report->id) }}" method="POST" class="d-inline">
                    @csrf @method('PUT')
                    <input type="hidden" name="status" value="dibaca">
                    <button type="submit" class="btn btn-hijau">
                        <i class="bi bi-check2 mr-1"></i> Tandai Dibaca
                    </button>
                </form>
                @elseif($report->status == 'dibaca')
                <form action="{{ route('admin.laporan.update-status', $report->id) }}" method="POST" class="d-inline">
                    @csrf @method('PUT')
                    <input type="hidden" name="status" value="selesai">
                    <button type="submit" class="btn btn-hijau">
                        <i class="bi bi-check2-all mr-1"></i> Tandai Selesai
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
