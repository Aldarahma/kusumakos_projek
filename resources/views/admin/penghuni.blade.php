@extends('layout.app1')
@section('content')

<style>
    /* ============================================================
       PENGHUNI ADMIN – GREEN THEME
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

    .text-hijau { color: #4caf50 !important; }
    .text-hijau-tua { color: #2e7d32 !important; }

    .stat-icon-box {
        width: 50px; height: 50px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .stat-icon-box i {
        display: flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
        font-size: inherit;
        width: 1em;
        height: 1em;
    }
    .stat-icon-box.green  { background: #e8f5e9; color: #2e7d32; }
    .stat-icon-box.blue   { background: #e3f2fd; color: #1565c0; }
    .stat-icon-box.orange { background: #fff3e0; color: #e65100; }
    .stat-icon-box.purple { background: #f3e5f5; color: #6a1b9a; }

    .section-title {
        font-size: 1.05rem; font-weight: 700; color: #2f5233;
    }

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

    .badge-hijau {
        background: #d4edda !important; color: #155724 !important;
        border-radius: 50rem !important; padding: 4px 12px; font-weight: 600; font-size: 0.75rem;
    }
    .badge-kuning {
        background: #fff3cd !important; color: #856404 !important;
        border-radius: 50rem !important; padding: 4px 12px; font-weight: 600; font-size: 0.75rem;
    }
    .badge-merah {
        background: #f8d7da !important; color: #721c24 !important;
        border-radius: 50rem !important; padding: 4px 12px; font-weight: 600; font-size: 0.75rem;
    }
    .badge-biru {
        background: #d1ecf1 !important; color: #0c5460 !important;
        border-radius: 50rem !important; padding: 4px 12px; font-weight: 600; font-size: 0.75rem;
    }

    .avatar-penghuni {
        width: 44px; height: 44px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 1rem;
        flex-shrink: 0;
    }

    .table-penghuni thead th {
        font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.5px;
        color: #999; font-weight: 700; border-bottom: 2px solid #eef2ee;
        padding: 14px 12px;
    }
    .table-penghuni tbody td {
        padding: 14px 12px; vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
    }
    .table-penghuni tbody tr:hover { background: #fafff7; }
    .table-penghuni .penghuni-nama {
        color: #2f5233;
        font-size: 0.95rem;
        font-weight: 600;
    }
    .table-penghuni .kontak-text {
        font-size: 0.85rem;
    }
    .table-penghuni .kamar-aktif-nama {
        color: #2e7d32;
        font-size: 0.9rem;
        font-weight: 600;
    }
    .table-penghuni .tidak-ada-text {
        font-size: 0.85rem;
        color: #6c757d;
    }
    .table-penghuni .booking-count {
        font-size: 0.95rem;
        color: #2f5233;
        font-weight: 600;
    }

    .form-control-custom {
        border: 1.5px solid #e0e0e0; border-radius: 10px;
        padding: 10px 14px; font-size: 0.9rem; transition: border-color .2s;
    }
    .form-control-custom:focus {
        border-color: #4caf50; box-shadow: 0 0 0 3px rgba(76,175,80,0.1); outline: none;
    }

    .empty-state { padding: 60px 20px; text-align: center; }
    .empty-state i { font-size: 3rem; color: #c8e6c9; margin-bottom: 16px; }
    .empty-state h5 { color: #558b2f; font-weight: 600; }
    .empty-state p { color: #aaa; font-size: 0.9rem; }

    .rounded-3 { border-radius: 8px; }
    .gap-2 { gap: 0.5rem; }

    /* ============================================================
       ICON ALIGNMENT FIXES – Presisi & Simetris
       ============================================================ */
    /* ============================================================
       STANDARDISASI IKON – Universal Utility
       ============================================================ */
    .icon-center {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }
    .icon-mid {
        display: inline-flex;
        align-items: center;
        line-height: 1;
    }
    .icon-gap {
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    .icon-gap-sm {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    /* ── Header "Daftar Penghuni" ── */
    .penghuni-title-wrap {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .penghuni-title-wrap .header-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.8rem;
        color: #4caf50;
        line-height: 1;
        width: 1.8rem;
        height: 1.8rem;
    }
    .penghuni-title-wrap .header-icon i {
        display: flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
        font-size: inherit;
    }

    /* ── Section Title "Data Penghuni" ── */
    .section-title-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .section-title-wrap .section-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.1rem;
        color: #4caf50;
        line-height: 1;
        width: 1.1rem;
        height: 1.1rem;
    }
    .section-title-wrap .section-icon i {
        display: flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
        font-size: inherit;
    }

    /* ── Stat Card — icon dan teks ── */
    .stat-value {
        font-size: 1.2rem;
        font-weight: 700;
        line-height: 1.3;
    }

    /* ── Badge Icons ── */
    .badge-kuning i, .badge-hijau i, .badge-biru i, .badge-merah i {
        display: inline-flex;
        align-items: center;
        line-height: 1;
        vertical-align: middle;
    }

    /* ── Table cell icons (email, dash) ── */
    .table-penghuni .td-icon {
        display: inline-flex;
        align-items: center;
        line-height: 1;
        vertical-align: middle;
        margin-right: 6px;
    }

    /* ── Search & Filter buttons ── */
    .btn-search-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }
    .btn-reset-filter {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
    }
    .btn-reset-filter i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
        font-size: 0.9rem;
    }

    /* ── Action Buttons ── */
    .btn-aksi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 8px;
        border: 1.5px solid #e0e0e0;
        background: #fff;
        color: #666;
        font-size: 0.9rem;
        transition: all .2s;
        cursor: pointer;
        text-decoration: none;
    }
    .btn-aksi:hover { background: #f5f5f5; }
    .btn-aksi.text-success:hover { background: #e8f5e9; border-color: #4caf50; }
    .btn-aksi.text-danger:hover { background: #ffebee; border-color: #ef5350; }

    /* ── Modal Custom ── */
    .modal-content-custom {
        border: none; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.12);
    }
    .modal-header-custom {
        border-radius: 16px 16px 0 0;
    }
</style>

<!-- ============================================================
     BANNER – STATISTIK
     ============================================================ -->
<div class="row mb-2">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-body p-4">
                <div class="penghuni-title-wrap mb-3">
                    <span class="header-icon"><i class="bi bi-people-fill"></i></span>
                    <div>
                        <h4 class="section-title mb-1">Daftar Penghuni</h4>
                        <small class="text-muted">Kelola data penghuni kost Anda</small>
                    </div>
                </div>

                <div class="d-flex flex-wrap icon-gap" style="gap:16px;">
                    <div class="icon-gap-sm">
                        <div class="stat-icon-box green"><i class="bi bi-people"></i></div>
                        <div>
                            <strong class="d-block stat-value">{{ $totalPenghuni }}</strong>
                            <small class="text-muted">Total Penghuni</small>
                        </div>
                    </div>
                    <div class="icon-gap-sm">
                        <div class="stat-icon-box blue"><i class="bi bi-person-check"></i></div>
                        <div>
                            <strong class="d-block stat-value text-hijau">{{ $penghuniAktif }}</strong>
                            <small class="text-muted">Aktif</small>
                        </div>
                    </div>
                    <div class="icon-gap-sm">
                        <div class="stat-icon-box orange"><i class="bi bi-door-closed"></i></div>
                        <div>
                            <strong class="d-block stat-value">{{ $totalKamarTerisi }}</strong>
                            <small class="text-muted">Kamar Terisi</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     SEARCH & FILTER
     ============================================================ -->
<div class="card card-custom mb-4">
    <div class="card-body p-4">
        <form method="GET" action="{{ url('/admin/penghuni') }}">
            <div class="form-row">
                <div class="col-md-4 mb-2 mb-md-0">
                    <div class="input-group" style="border-radius:10px;overflow:hidden;border:1.5px solid #e0e0e0;">
                        <input type="text" name="search" class="form-control border-0" placeholder="Cari nama penghuni..."
                               value="{{ request('search') }}" style="padding:10px 14px;">
                        <div class="input-group-append">
                            <button class="btn btn-hijau border-0 rounded-0 btn-search-icon" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 mb-2 mb-md-0">
                    <select name="status" class="form-control form-control-custom" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <a href="{{ url('/admin/penghuni') }}" class="btn btn-abu-outline w-100 btn-reset-filter">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================
     TABEL DATA PENGHUNI
     ============================================================ -->
<div class="card card-custom">
    <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="section-title-wrap">
                <span class="section-icon"><i class="bi bi-table"></i></span>
                <h5 class="section-title mb-0">Data Penghuni</h5>
                <span class="badge badge-hijau" style="margin-left:4px;">{{ $totalPenghuni }} orang</span>
            </div>
        </div>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 py-2" style="background:#e8f5e9;color:#2e7d32;">
            <i class="bi bi-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" style="color:#2e7d32;">&times;</button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 py-2" style="background:#f8d7da;color:#721c24;">
            <i class="bi bi-exclamation-triangle mr-1"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" style="color:#721c24;">&times;</button>
        </div>
        @endif

        <div class="table-responsive">
            @if($penghuni->isEmpty())
            <div class="empty-state">
                <i class="bi bi-people"></i>
                <h5>Belum Ada Penghuni</h5>
                <p>Belum ada pengguna yang terdaftar sebagai penghuni kost.</p>
            </div>
            @else
            <table class="table table-borderless table-hover table-penghuni mb-0">
                <thead>
                    <tr>
                        <th>Penghuni</th>
                        <th>Kontak</th>
                        <th>Kamar Aktif</th>
                        <th>Status</th>
                        <th>Total Booking</th>
                        <th>Bergabung</th>
                        <th class="text-center" style="width:100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $warnaInisial = ['#dcedc8','#c8e6c9','#f0f4c3','#d7ccc8','#e1bee7','#b3e5fc','#b2dfdb','#ffe0b2','#ffccbc','#c5cae9'];
                    @endphp
                    @foreach($penghuni as $item)
                    @php
                    $user = $item->user;
                    $inisial = collect(explode(' ', $user->name))->take(2)->map(fn($s) => strtoupper(substr($s, 0, 1)))->implode('');
                    $bg = $warnaInisial[crc32($user->name) % count($warnaInisial)];
                    $active = $item->activeBooking;
                    @endphp
                    <tr>
                        <!-- Nama & Avatar -->
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-penghuni mr-3" @style(['background: ' . $bg])>{{ $inisial }}</div>
                                <div>
                                    <strong class="penghuni-nama">{{ $user->name }}</strong>
                                    <br>
                                    <small class="text-muted">@<span>{{ $user->username }}</span></small>
                                </div>
                            </div>
                        </td>
                        <!-- Kontak -->
                        <td>
                            <div class="kontak-text">
                                <div><i class="bi bi-envelope td-icon text-muted"></i>{{ $user->email }}</div>
                            </div>
                        </td>
                        <!-- Kamar Aktif -->
                        <td>
                            @if($active && $active->room)
                            <div class="d-flex align-items-center">
                                <strong class="kamar-aktif-nama">{{ $active->room->nama }}</strong>
                            </div>
                            <small class="text-muted">
                                {{ \Carbon\Carbon::parse($active->check_in_date)->format('d M Y') }}
                                @if($active->duration)
                                · {{ $active->duration }} bln
                                @endif
                            </small>
                            @else
                            <span class="tidak-ada-text">
                                <i class="bi bi-dash-circle td-icon"></i>Tidak ada
                            </span>
                            @endif
                        </td>
                        <!-- Status -->
                        <td>
                            @if($active)
                            @if($active->status == 'Menunggu Konfirmasi')
                            <span class="badge-kuning icon-gap-sm"><i class="bi bi-clock"></i>Menunggu</span>
                            @elseif($active->status == 'Diproses')
                            <span class="badge-biru icon-gap-sm"><i class="bi bi-arrow-repeat"></i>Diproses</span>
                            @elseif($active->status == 'Selesai')
                            <span class="badge-hijau icon-gap-sm"><i class="bi bi-check-circle"></i>Aktif</span>
                            @endif
                            @else
                            <span class="badge-merah icon-gap-sm"><i class="bi bi-x-circle"></i>Nonaktif</span>
                            @endif
                        </td>
                        <!-- Total Booking -->
                        <td>
                            <strong class="booking-count">{{ $item->totalBookings }}</strong>
                            <small class="text-muted d-block">kali</small>
                        </td>
                        <!-- Bergabung -->
                        <td>
                            <small class="text-muted">{{ $user->created_at->format('d M Y') }}</small>
                        </td>
                        <!-- Aksi -->
                        <td class="text-center">
                            <div class="d-flex justify-content-center icon-gap-sm">
                                <button type="button" class="btn-aksi text-success icon-center"
                                        data-toggle="modal" data-target="#modalEdit{{ $user->id }}"
                                        title="Edit penghuni">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('admin.penghuni.destroy', $user->id) }}" method="POST"
                                      onsubmit="return confirm('Yakin hapus penghuni {{ $user->name }}? Data penghuni ini akan dihapus secara permanen.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-aksi text-danger icon-center" title="Hapus penghuni">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
</div>

<!-- ============================================================
     MODAL EDIT PENGHUNI (untuk setiap user)
     ============================================================ -->
@foreach($penghuni as $item)
@php $user = $item->user; @endphp
<div class="modal fade" id="modalEdit{{ $user->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-content-custom">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold section-title">
                    <i class="bi bi-pencil-square mr-2 text-hijau"></i> Edit Penghuni
                </h5>
                <button type="button" class="close" data-dismiss="modal" style="font-size:1.8rem;">&times;</button>
            </div>
            <form action="{{ route('admin.penghuni.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="d-flex align-items-center mb-4" style="gap:12px;">
                        @php
                        $inisialModal = collect(explode(' ', $user->name))->take(2)->map(fn($s) => strtoupper(substr($s, 0, 1)))->implode('');
                        $warnaInisialModal = ['#dcedc8','#c8e6c9','#f0f4c3','#d7ccc8','#e1bee7','#b3e5fc','#b2dfdb','#ffe0b2','#ffccbc','#c5cae9'];
                        $bgModal = $warnaInisialModal[crc32($user->name) % count($warnaInisialModal)];
                        @endphp
                        <div class="avatar-penghuni" @style(['background: ' . $bgModal, 'width:48px', 'height:48px', 'font-size:1.1rem'])>{{ $inisialModal }}</div>
                        <div>
                            <strong style="color:#2f5233;font-size:1rem;">{{ $user->name }}</strong>
                            <br>
                            <small class="text-muted">@<span>{{ $user->username }}</span></small>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label class="small text-muted fw-bold mb-1">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-custom" value="{{ $user->name }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="small text-muted fw-bold mb-1">Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control form-control-custom" value="{{ $user->username }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="small text-muted fw-bold mb-1">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control form-control-custom" value="{{ $user->email }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="small text-muted fw-bold mb-1">Password Baru <small class="text-muted">(kosongkan jika tidak ingin mengubah)</small></label>
                        <input type="password" name="password" class="form-control form-control-custom" placeholder="Min. 6 karakter" minlength="6">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-abu-outline" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-hijau"><i class="bi bi-save mr-1"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<div style="height:24px;"></div>

@endsection
