@extends('layout.app1')
@section('content')

<style>
    /* ============================================================
       ROOM ADMIN – GREEN THEME OVERRIDES
       ============================================================ */
    .card-custom {
        background: #fff;
        border: none !important;
        border-radius: 15px !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .card-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    }

    .text-hijau { color: #4caf50 !important; }

    .stat-icon-box {
        width: 50px; height: 50px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem; flex-shrink: 0;
    }
    .stat-icon-box.green  { background: #e8f5e9; color: #2e7d32; }
    .stat-icon-box.blue   { background: #e3f2fd; color: #1565c0; }
    .stat-icon-box.orange { background: #fff3e0; color: #e65100; }

    .section-title {
        font-size: 1.05rem; font-weight: 700; color: #2f5233;
    }

    .btn-hijau {
        background: #4caf50 !important; border: none !important; color: #fff !important;
        border-radius: 8px !important; padding: 8px 20px; font-weight: 600;
        transition: background 0.2s;
    }
    .btn-hijau:hover { background: #43a047 !important; }
    .btn-hijau-outline {
        background: transparent; border: 1.5px solid #4caf50 !important;
        color: #4caf50 !important; border-radius: 8px !important;
        padding: 8px 20px; font-weight: 600; transition: all 0.2s;
    }
    .btn-hijau-outline:hover { background: #e8f5e9; }
    .btn-abu-outline {
        background: transparent; border: 1.5px solid #adb5bd !important;
        color: #6c757d !important; border-radius: 8px !important;
        padding: 8px 20px; font-weight: 600;
    }
    .btn-abu-outline:hover { background: #f8f9fa; }
    .btn-merah {
        background: #ef5350 !important; border: none !important; color: #fff !important;
        border-radius: 8px !important; padding: 8px 20px; font-weight: 600;
    }
    .btn-merah:hover { background: #e53935 !important; }

    .badge-hijau {
        background: #d4edda !important; color: #155724 !important;
        border-radius: 50rem !important; padding: 4px 12px; font-weight: 600; font-size: 0.75rem;
    }
    .badge-merah {
        background: #f8d7da !important; color: #721c24 !important;
        border-radius: 50rem !important; padding: 4px 12px; font-weight: 600; font-size: 0.75rem;
    }

    .form-control-custom {
        border: 1.5px solid #e0e0e0; border-radius: 10px;
        padding: 10px 14px; font-size: 0.9rem; transition: border-color 0.2s;
    }
    .form-control-custom:focus {
        border-color: #4caf50; box-shadow: 0 0 0 3px rgba(76,175,80,0.1); outline: none;
    }

    .table-kamar thead th {
        font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.5px;
        color: #999; font-weight: 700; border-bottom: 2px solid #eef2ee;
        padding: 12px 10px;
    }
    .table-kamar tbody td {
        padding: 12px 10px; vertical-align: middle;
        border-bottom: 1px solid #f3f3f3; font-size: 0.9rem;
    }
    .table-kamar tbody tr:hover { background: #fafff7; }

    .thumb-kamar {
        width: 48px; height: 48px; border-radius: 8px;
        object-fit: cover; background: #f0f0f0;
    }

    .empty-state { padding: 60px 20px; text-align: center; }
    .empty-state i { font-size: 3rem; color: #c8e6c9; margin-bottom: 16px; }
    .empty-state h5 { color: #558b2f; font-weight: 600; }
    .empty-state p { color: #aaa; font-size: 0.9rem; }

    .rounded-3 { border-radius: 8px; }

    /* ============================================================
       ICON ALIGNMENT FIXES – Presisi & Simetris
       ============================================================ */
    .stat-icon-box i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        line-height: 1;
    }

    .stat-card {
        cursor: pointer !important;
        text-decoration: none !important;
        display: block;
        transition: all 0.3s ease;
        border: 2px solid transparent !important;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
    }
    .stat-card.active {
        border-color: #4caf50 !important;
        box-shadow: 0 4px 20px rgba(76,175,80,0.25) !important;
        background: #fafff7;
    }
    .stat-card.active .stat-icon-box.green {
        background: #4caf50; color: #fff;
    }
    .stat-card.active .stat-icon-box.blue {
        background: #4caf50; color: #fff;
    }
    .stat-card.active .stat-icon-box.orange {
        background: #4caf50; color: #fff;
    }
    .stat-card.active h3, .stat-card.active strong.d-block {
        color: #2e7d32;
    }
    .stat-card.active small {
        color: #4caf50 !important; font-weight: 600;
    }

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

    .section-title-wrap i {
        display: inline-flex;
        align-items: center;
        line-height: 1;
        height: 1.1em;
    }

    .badge-hijau i, .badge-merah i {
        display: inline-flex;
        align-items: center;
        line-height: 1;
        vertical-align: middle;
    }

    /* Modal styling */
    .modal-content-custom {
        border: none; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.12);
    }

    /* ============================================================
       PAGINATION – Simple Custom Styling
       ============================================================ */
    .pagination-custom-wrapper {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid #eef2ee;
    }

    .page-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 12px;
        margin: 0 2px;
        border: none;
        border-radius: 8px;
        background: #fff;
        color: #555;
        font-weight: 600;
        font-size: 0.85rem;
        text-decoration: none;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        transition: all 0.2s ease;
        cursor: pointer;
        line-height: 1;
    }

    .page-btn:hover {
        background: #e8f5e9;
        color: #2e7d32;
        text-decoration: none;
    }

    .page-btn.active {
        background: #4caf50;
        color: #fff;
        box-shadow: 0 2px 8px rgba(76,175,80,0.25);
    }

    .page-btn.disabled {
        background: #f5f5f5;
        color: #ccc;
        box-shadow: none;
        cursor: default;
        opacity: 0.6;
        pointer-events: none;
    }

    /* Bottom spacing */
    .bottom-spacer {
        height: 24px;
    }
</style>

<!-- ============================================================
     BANNER – STATISTIK
     ============================================================ -->
<div class="row mb-2">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                    <div>
                        <h4 class="section-title mb-1">Manajemen Kamar</h4>
                        <small class="text-muted">Kelola data kamar kost Anda</small>
                    </div>
                    <button class="btn btn-hijau" data-toggle="modal" data-target="#modalTambah">
                        <i class="bi bi-plus-lg mr-1"></i> Tambah Kamar
                    </button>
                </div>

                <div class="d-flex flex-wrap" style="gap:16px;">
                    <a href="{{ route('admin.rooms.index') }}"
                        class="d-flex align-items-center stat-card {{ !request('status') ? 'active' : '' }}">
                        <div class="stat-icon-box green mr-2"><i class="bi bi-grid-3x3-gap"></i></div>
                        <div>
                            <strong class="d-block" style="font-size:1.2rem;">{{ $totalKamar }}</strong>
                            <small class="text-muted">Total Kamar</small>
                        </div>
                    </a>
                    <a href="{{ route('admin.rooms.index', ['status' => 'Tersedia']) }}"
                        class="d-flex align-items-center stat-card {{ request('status') == 'Tersedia' ? 'active' : '' }}">
                        <div class="stat-icon-box blue mr-2"><i class="bi bi-check-circle"></i></div>
                        <div>
                            <strong class="d-block text-hijau" style="font-size:1.2rem;">{{ $tersedia }}</strong>
                            <small class="text-muted">Tersedia</small>
                        </div>
                    </a>
                    <a href="{{ route('admin.rooms.index', ['status' => 'Tidak Tersedia']) }}"
                        class="d-flex align-items-center stat-card {{ request('status') == 'Tidak Tersedia' ? 'active' : '' }}">
                        <div class="stat-icon-box orange mr-2"><i class="bi bi-x-circle"></i></div>
                        <div>
                            <strong class="d-block text-danger" style="font-size:1.2rem;">{{ $tidakTersedia }}</strong>
                            <small class="text-muted">Tidak Tersedia</small>
                        </div>
                    </a>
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
        <form method="GET" action="{{ route('admin.rooms.index') }}">
            <div class="form-row">
                <div class="col-md-4 mb-2 mb-md-0">
                    <div class="input-group" style="border-radius:10px;overflow:hidden;border:1.5px solid #e0e0e0;">
                        <input type="text" name="search" class="form-control border-0" placeholder="Cari nama kamar..."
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
                        <option value="Tersedia" {{ request('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Tidak Tersedia" {{ request('status') == 'Tidak Tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <a href="{{ route('admin.rooms.index') }}" class="btn btn-abu-outline w-100 btn-reset-filter">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================
     TABEL DATA KAMAR
     ============================================================ -->
<div class="card card-custom">
    <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="d-flex align-items-center section-title-wrap">
                <i class="bi bi-table mr-2" style="color:#4caf50;font-size:1.1rem;"></i>
                <h5 class="section-title mb-0">Daftar Kamar</h5>
                <span class="badge badge-hijau ml-2">{{ $rooms->total() }} kamar</span>
            </div>
            <small class="text-muted">Halaman {{ $rooms->currentPage() }} dari {{ $rooms->lastPage() }}</small>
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

        @if($rooms->isEmpty())
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <h5>Belum Ada Kamar</h5>
                <p>Belum ada data kamar. Klik "Tambah Kamar" untuk menambahkan kamar pertama.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-borderless table-hover table-kamar mb-0">
                    <thead>
                        <tr>
                            <th style="width:50px;">#</th>
                            <th>Kamar</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th class="text-center" style="width:120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rooms as $room)
                        <tr>
                            <td class="text-muted" style="font-size:0.8rem;">{{ $room->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $room->gambar && file_exists(public_path('storage/' . $room->gambar)) ? asset('storage/' . $room->gambar) : asset('assets/images/' . $room->gambar) }}"
                                         class="thumb-kamar mr-2"
                                         onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2248%22 height=%2248%22><rect fill=%22%23e0e0e0%22 width=%2248%22 height=%2248%22 rx=%228%22/><text x=%2224%22 y=%2230%22 text-anchor=%22middle%22 fill=%22%23999%22 font-size=%2220%22>🏠</text></svg>'"
                                         alt="{{ $room->nama }}">
                                    <div>
                                        <strong style="color:#2f5233;">{{ $room->nama }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $room->slug }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span style="font-size:0.85rem;color:#666;">
                                    {{ Str::limit($room->deskripsi, 60) }}
                                </span>
                            </td>
                            <td>
                                <strong style="color:#2e7d32;">{{ $room->harga_format }}</strong>
                            </td>
                            <td>
                                @if($room->status == 'Tersedia')
                                    <span class="badge-hijau"><i class="bi bi-check-circle mr-1"></i>Tersedia</span>
                                @else
                                    <span class="badge-merah"><i class="bi bi-x-circle mr-1"></i>Tidak Tersedia</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center" style="gap:4px;">
                                    <button type="button" class="btn btn-sm btn-hijau-outline px-2"
                                            data-toggle="modal" data-target="#modalEdit{{ $room->id }}"
                                            title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin hapus kamar {{ $room->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-merah px-2" title="Hapus">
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

            <!-- Pagination -->
            <div class="pagination-custom-wrapper">
                <small class="text-muted">Menampilkan {{ $rooms->firstItem() }}-{{ $rooms->lastItem() }} dari {{ $rooms->total() }}</small>
                <div style="display:flex;flex-wrap:wrap;gap:4px;">
                    {{-- Previous --}}
                    @if ($rooms->onFirstPage())
                        <span class="page-btn disabled">Previous</span>
                    @else
                        <a href="{{ $rooms->previousPageUrl() }}" class="page-btn">Previous</a>
                    @endif

                    {{-- Page numbers --}}
                    @for ($i = 1; $i <= $rooms->lastPage(); $i++)
                        @if ($i == $rooms->currentPage())
                            <span class="page-btn active">{{ $i }}</span>
                        @else
                            <a href="{{ $rooms->url($i) }}" class="page-btn">{{ $i }}</a>
                        @endif
                    @endfor

                    {{-- Next --}}
                    @if ($rooms->hasMorePages())
                        <a href="{{ $rooms->nextPageUrl() }}" class="page-btn">Next</a>
                    @else
                        <span class="page-btn disabled">Next</span>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

<div class="bottom-spacer"></div>

<!-- ============================================================
     MODAL TAMBAH KAMAR
     ============================================================ -->
<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content modal-content-custom">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold section-title">
                    <i class="bi bi-plus-circle mr-2 text-hijau"></i> Tambah Kamar Baru
                </h5>
                <button type="button" class="close" data-dismiss="modal" style="font-size:1.8rem;">&times;</button>
            </div>
            <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label class="small text-muted fw-bold mb-1">Nama Kamar <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control form-control-custom" placeholder="Contoh: Kamar Premium" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="small text-muted fw-bold mb-1">Harga per Bulan <span class="text-danger">*</span></label>
                            <input type="number" name="harga" class="form-control form-control-custom" placeholder="3500000" min="700000" max="3500000" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label class="small text-muted fw-bold mb-1">Status</label>
                            <select name="status" class="form-control form-control-custom">
                                <option value="Tersedia">Tersedia</option>
                                <option value="Tidak Tersedia">Tidak Tersedia</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="small text-muted fw-bold mb-1">Gambar Kamar</label>
                            <div class="custom-file">
                                <input type="file" name="gambar" class="custom-file-input form-control-custom" id="gambarTambah" accept="image/*">
                                <label class="custom-file-label form-control-custom" for="gambarTambah" style="padding:10px 14px;">Pilih file...</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="small text-muted fw-bold mb-1">Deskripsi <span class="text-danger">*</span></label>
                        <textarea name="deskripsi" class="form-control form-control-custom" rows="3" placeholder="Deskripsi kamar, fasilitas, dll..." required></textarea>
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

<!-- ============================================================
     MODAL EDIT (untuk setiap kamar)
     ============================================================ -->
@foreach($rooms as $room)
<div class="modal fade" id="modalEdit{{ $room->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content modal-content-custom">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold section-title">
                    <i class="bi bi-pencil-square mr-2 text-hijau"></i> Edit Kamar: {{ $room->nama }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" style="font-size:1.8rem;">&times;</button>
            </div>
            <form action="{{ route('admin.rooms.update', $room->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label class="small text-muted fw-bold mb-1">Nama Kamar <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control form-control-custom" value="{{ $room->nama }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="small text-muted fw-bold mb-1">Harga per Bulan <span class="text-danger">*</span></label>
                            <input type="number" name="harga" class="form-control form-control-custom" value="{{ $room->harga }}" min="700000" max="3500000" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label class="small text-muted fw-bold mb-1">Status</label>
                            <select name="status" class="form-control form-control-custom">
                                <option value="Tersedia" {{ $room->status == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="Tidak Tersedia" {{ $room->status == 'Tidak Tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="small text-muted fw-bold mb-1">Gambar Kamar</label>
                            <div class="custom-file">
                                <input type="file" name="gambar" class="custom-file-input form-control-custom" accept="image/*">
                                <label class="custom-file-label form-control-custom" style="padding:10px 14px;">{{ $room->gambar }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="small text-muted fw-bold mb-1">Deskripsi <span class="text-danger">*</span></label>
                        <textarea name="deskripsi" class="form-control form-control-custom" rows="3" required>{{ $room->deskripsi }}</textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-abu-outline" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-hijau"><i class="bi bi-save mr-1"></i> Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

@push('scripts')
<script>
// Update custom file input label when file is selected
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.custom-file-input').forEach(function (input) {
        input.addEventListener('change', function (e) {
            var label = this.nextElementSibling;
            if (label) {
                var fileName = this.files && this.files.length > 0 ? this.files[0].name : 'Pilih file...';
                label.textContent = fileName;
            }
        });
    });
});
</script>
@endpush
@endsection
