@extends('layout.app')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Pengaturan Akun</h4>
                <p class="text-muted">Kelola informasi akun Anda.</p>

                {{-- Form Edit Profil --}}
                <h5 class="mb-3">Edit Profil</h5>
                <form method="POST" action="/pengaturan/profil">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', auth()->user()->name ?? '') }}" required>
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" class="form-control" value="{{ auth()->user()->username ?? '' }}" disabled>
                        <small class="form-text text-muted">Username tidak dapat diubah.</small>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email ?? '') }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Profil
                    </button>
                </form>

                <hr>

                {{-- Password Info --}}
                <h5 class="mb-3">Password</h5>
                <div class="form-group">
                    <label>Password Saat Ini</label>
                    <div class="input-group">
                        <input type="password" class="form-control" value="••••••••••••" disabled>
                        <div class="input-group-append">
                            <span class="input-group-text bg-light text-muted">
                                <i class="bi bi-lock"></i> Tersimpan
                            </span>
                        </div>
                    </div>
                </div>

                <hr>

                {{-- Form Ganti Password --}}
                <h5 class="mb-3">Ganti Password</h5>
                <form method="POST" action="/pengaturan">
                    @csrf
                    <div class="form-group">
                        <label>Password Saat Ini</label>
                        <input type="password" name="current_password" class="form-control" placeholder="Masukkan password saat ini" required>
                    </div>
                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" name="new_password" class="form-control" placeholder="Masukkan password baru (min. 6 karakter)" required>
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="new_password_confirmation" class="form-control" placeholder="Ulangi password baru" required>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Simpan Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- SweetAlert2 Notifikasi --}}
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: `{{ session('success') }}`,
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 4000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: `{{ session('error') }}`,
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 5000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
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
    Swal.fire({
        icon: 'error',
        title: 'Validasi Gagal!',
        html: `{{ $errorListHtml }}`,
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 6000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });
</script>
@endif
@endpush
