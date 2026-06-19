@extends('layout.app')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Profil Saya</h4>
                <hr>
                <div class="text-center mb-4">
                    <img src="/assets/images/user/1.png" alt="User" class="rounded-circle" style="width: 100px; height: 100px;">
                    <h5 class="mt-2">{{ auth()->user()->name ?? 'User' }}</h5>
                    <p class="text-muted">{{ auth()->user()->email ?? '-' }}</p>
                </div>
                <table class="table table-bordered">
                    <tr>
                        <th width="200">Nama Lengkap</th>
                        <td>{{ auth()->user()->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Username</th>
                        <td>{{ auth()->user()->username ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ auth()->user()->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Role</th>
                        <td>{{ auth()->user()->role ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
