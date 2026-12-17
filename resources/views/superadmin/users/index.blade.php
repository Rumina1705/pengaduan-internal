@extends('layouts.app')

@section('title', 'Kelola Akun Terblokir')
@section('page-title', 'Akun Pengguna & Pembukaan Blokir')

@section('content')
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card mb-4">
    <div class="p-4" style="border-bottom:1px solid var(--border);">
        <h2 class="card-title mb-1"><i class="bi bi-person-lock me-1" style="color:#DC2626;"></i>Akun Terblokir</h2>
        <p class="mb-0" style="font-size:12px; color:var(--text-muted);">Superadmin dapat membuka blokir akun yang terkunci karena percobaan login gagal.</p>
    </div>

    @if ($blockedUsers->isEmpty())
        <div class="empty-state">
            <i class="bi bi-check-circle"></i>
            <p class="mb-0 fw-semibold">Tidak ada akun yang sedang terblokir</p>
        </div>
    @else
        <div class="table-responsive table-wrap">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Percobaan Gagal</th>
                        <th>Diperbarui</th>
                        <th class="pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($blockedUsers as $user)
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge" style="background:var(--sky-50); color:var(--sky-700); border:1px solid var(--sky-100);">{{ $user->role }}</span></td>
                            <td>{{ $user->failed_login_attempts }}</td>
                            <td class="text-muted" style="font-size:13px;">{{ $user->updated_at?->format('d M Y H:i') }}</td>
                            <td class="pe-4">
                                <form method="POST" action="{{ route('superadmin.users.unblock', $user) }}" onsubmit="return confirm('Buka blokir akun {{ $user->name }}?');">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-unlock-fill me-1"></i>Buka Blokir</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div class="card">
    <div class="p-4" style="border-bottom:1px solid var(--border);">
        <h2 class="card-title mb-1"><i class="bi bi-people me-1" style="color:var(--sky-500);"></i>Daftar Semua Pengguna</h2>
        <p class="mb-0" style="font-size:12px; color:var(--text-muted);">Ringkasan status akun pengguna di sistem.</p>
    </div>
    <div class="table-responsive table-wrap">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th class="ps-4">Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="pe-4">Percobaan Gagal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td class="ps-4 fw-semibold">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge" style="background:var(--sky-50); color:var(--sky-700); border:1px solid var(--sky-100);">{{ $user->role }}</span></td>
                        <td>
                            @if ($user->is_blocked)
                                <span class="badge-status badge-rejected">Terblokir</span>
                            @else
                                <span class="badge-status badge-done">Aktif</span>
                            @endif
                        </td>
                        <td class="pe-4">{{ $user->failed_login_attempts }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
