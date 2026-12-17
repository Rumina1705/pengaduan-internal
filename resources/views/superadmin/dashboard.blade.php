@extends('layouts.app')

@section('title', 'Dashboard Superadmin')
@section('page-title', 'Dashboard Superadmin')

@section('content')
<div class="row g-3 g-md-4 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100 d-flex flex-row align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-clock-history"></i></div>
            <div><div class="stat-label">Total Log</div><div class="stat-value">{{ $stats['total_logs'] }}</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100 d-flex flex-row align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-calendar-day"></i></div>
            <div><div class="stat-label">Log Hari Ini</div><div class="stat-value">{{ $stats['today_logs'] }}</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100 d-flex flex-row align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-person-lock"></i></div>
            <div><div class="stat-label">Akun Terblokir</div><div class="stat-value" style="color:#DC2626;">{{ $stats['blocked_users'] }}</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100 d-flex flex-row align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
            <div><div class="stat-label">Total Pengguna</div><div class="stat-value">{{ $stats['total_users'] }}</div></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="p-4 d-flex justify-content-between align-items-center" style="border-bottom:1px solid var(--border);">
                <div>
                    <h2 class="card-title mb-1"><i class="bi bi-activity me-1" style="color:var(--sky-500);"></i>Aktivitas Terbaru</h2>
                    <p class="mb-0" style="font-size:12px; color:var(--text-muted);">10 log aktivitas terakhir di sistem</p>
                </div>
                <a href="{{ route('superadmin.activity-logs.index') }}" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Waktu</th>
                            <th>Pengguna</th>
                            <th>Aksi</th>
                            <th class="pe-4">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentLogs as $log)
                            <tr>
                                <td class="ps-4 text-muted" style="font-size:13px; white-space:nowrap;">{{ $log->created_at->format('d M Y H:i') }}</td>
                                <td>{{ $log->user?->name ?? '-' }}</td>
                                <td><span class="badge" style="background:var(--sky-50); color:var(--sky-700); border:1px solid var(--sky-100);">{{ $log->action }}</span></td>
                                <td class="pe-4" style="font-size:13px;">{{ \Illuminate\Support\Str::limit($log->description, 60) ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada log aktivitas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="p-4 d-flex justify-content-between align-items-center" style="border-bottom:1px solid var(--border);">
                <div>
                    <h2 class="card-title mb-1"><i class="bi bi-person-lock me-1" style="color:#DC2626;"></i>Akun Terblokir</h2>
                    <p class="mb-0" style="font-size:12px; color:var(--text-muted);">Pengguna yang perlu dibuka blokirnya</p>
                </div>
                <a href="{{ route('superadmin.users.index') }}" class="btn btn-outline-primary btn-sm">Kelola</a>
            </div>
            <div class="p-3">
                @forelse ($blockedUsers as $user)
                    <div class="d-flex align-items-center justify-content-between gap-2 p-3 mb-2" style="border:1px solid var(--border); border-radius:12px;">
                        <div>
                            <div class="fw-semibold">{{ $user->name }}</div>
                            <div class="text-muted" style="font-size:13px;">{{ $user->email }}</div>
                        </div>
                        <form method="POST" action="{{ route('superadmin.users.unblock', $user) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-unlock-fill me-1"></i>Buka Blokir</button>
                        </form>
                    </div>
                @empty
                    <div class="empty-state py-4"><i class="bi bi-check-circle"></i><p class="mb-0 fw-semibold">Tidak ada akun terblokir</p></div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
