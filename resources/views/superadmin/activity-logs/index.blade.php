@extends('layouts.app')

@section('title', 'Log Aktivitas')
@section('page-title', 'Log Aktivitas Pengguna')

@section('content')
<div class="card mb-4">
    <div class="p-4" style="border-bottom:1px solid var(--border);">
        <h2 class="card-title mb-3"><i class="bi bi-funnel me-1" style="color:var(--sky-500);"></i>Filter Log</h2>
        <form method="GET" action="{{ route('superadmin.activity-logs.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Pengguna</label>
                <select name="user_id" class="form-select">
                    <option value="">Semua pengguna</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" @selected(request('user_id') == $u->id)>{{ $u->name }} ({{ $u->role }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Aksi</label>
                <input type="text" name="action" class="form-control" value="{{ request('action') }}" placeholder="contoh: login, logout">
            </div>
            <div class="col-md-3">
                <label class="form-label">Kata kunci</label>
                <input type="text" name="q" class="form-control" value="{{ request('q') }}" placeholder="deskripsi, URL, IP">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
                <a href="{{ route('superadmin.activity-logs.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="p-4" style="border-bottom:1px solid var(--border);">
        <h2 class="card-title mb-1"><i class="bi bi-clock-history me-1" style="color:var(--sky-500);"></i>Riwayat Aktivitas</h2>
        <p class="mb-0" style="font-size:12px; color:var(--text-muted);">Menampilkan aktivitas pengguna pada sistem (terbaru di atas)</p>
    </div>

    @if ($logs->isEmpty())
        <div class="empty-state">
            <i class="bi bi-clock-history"></i>
            <p class="mb-0 fw-semibold">Belum ada data log</p>
            <small>Log akan muncul saat pengguna melakukan aktivitas di sistem.</small>
        </div>
    @else
        <div class="table-responsive table-wrap">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">Waktu</th>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th>Aksi</th>
                        <th>Deskripsi</th>
                        <th>IP</th>
                        <th class="pe-4">URL</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($logs as $log)
                        <tr>
                            <td class="ps-4 text-muted" style="font-size:13px; white-space:nowrap;">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                            <td>
                                @if ($log->user)
                                    <div class="fw-semibold">{{ $log->user->name }}</div>
                                    <div class="text-muted" style="font-size:12px;">{{ $log->user->email }}</div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $log->user?->role ?? '-' }}</td>
                            <td><span class="badge" style="background:var(--sky-50); color:var(--sky-700); border:1px solid var(--sky-100); font-weight:600;">{{ $log->action }}</span></td>
                            <td style="font-size:13px; max-width:320px;">{{ $log->description ?? '-' }}</td>
                            <td class="text-muted" style="font-size:13px;">{{ $log->ip_address ?? '-' }}</td>
                            <td class="pe-4 text-muted" style="font-size:12px; max-width:260px; word-break:break-all;">{{ $log->url ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
