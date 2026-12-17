@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="card gradient-banner p-4 p-md-5" style="max-width:760px;">
    <div style="position:relative; z-index:1;">
        <span class="badge mb-3" style="background:rgba(255,255,255,.22); color:#fff; border:1px solid rgba(255,255,255,.3); font-weight:700; letter-spacing:.06em; font-size:11px; text-transform:uppercase;"><i class="bi bi-stars me-1"></i> Selamat Datang</span>
        <h2 style="color:#fff; font-size:26px; margin-bottom:10px;">Halo, {{ auth()->user()->name }} 👋</h2>
        <p class="mb-0" style="color:rgba(255,255,255,.92); font-size:14px; line-height:1.7;">
            Anda masuk sebagai <strong>{{ auth()->user()->role === 'admin' ? 'Administrator' : 'Pegawai' }}</strong>.
            Gunakan menu di sidebar untuk mengakses semua fitur aplikasi.
        </p>
    </div>
</div>
@endsection
