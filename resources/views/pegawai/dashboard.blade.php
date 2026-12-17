@extends('layouts.app')

@section('title', 'Dashboard Pegawai')
@section('page-title', 'Dashboard')

@section('content')

{{-- ============ STATISTIK PENGADUAN ============ --}}
<div class="row g-3 g-md-4 mb-4">
    <div class="col-6 col-lg">
        <div class="card stat-card h-100 d-flex flex-row align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-files"></i></div>
            <div><div class="stat-label">Total</div><div class="stat-value">{{ $stats['total'] }}</div></div>
        </div>
    </div>
    <div class="col-6 col-lg">
        <div class="card stat-card h-100 d-flex flex-row align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
            <div><div class="stat-label">Menunggu</div><div class="stat-value" style="color:var(--sky-600);">{{ $stats['menunggu'] }}</div></div>
        </div>
    </div>
    <div class="col-6 col-lg">
        <div class="card stat-card h-100 d-flex flex-row align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-search"></i></div>
            <div><div class="stat-label">Ditinjau</div><div class="stat-value" style="color:#7C3AED;">{{ $stats['sedang_ditinjau'] }}</div></div>
        </div>
    </div>
    <div class="col-6 col-lg">
        <div class="card stat-card h-100 d-flex flex-row align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-tools"></i></div>
            <div><div class="stat-label">Diproses</div><div class="stat-value" style="color:#2E7D5B;">{{ $stats['diproses'] }}</div></div>
        </div>
    </div>
    <div class="col-6 col-lg">
        <div class="card stat-card h-100 d-flex flex-row align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
            <div><div class="stat-label">Selesai</div><div class="stat-value" style="color:#059669;">{{ $stats['selesai'] }}</div></div>
        </div>
    </div>
    <div class="col-6 col-lg">
        <div class="card stat-card h-100 d-flex flex-row align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-x-circle-fill"></i></div>
            <div><div class="stat-label">Ditolak</div><div class="stat-value" style="color:#E11D48;">{{ $stats['ditolak'] }}</div></div>
        </div>
    </div>
</div>

{{-- ============ AJAKAN BUAT PENGADUAN ============ --}}
<div class="card gradient-banner p-4 p-md-5 mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-4" style="position:relative; z-index:1;">
        <div class="flex-grow-1" style="min-width:260px;">
            <span class="badge mb-3" style="background:rgba(255,255,255,.22); color:#fff; border:1px solid rgba(255,255,255,.3); font-weight:700; letter-spacing:.06em; font-size:11px; text-transform:uppercase;"><i class="bi bi-shield-lock-fill me-1"></i> 100% Anonim & Aman</span>
            <h2 class="mb-2" style="color:#fff; font-size:26px; letter-spacing:-.02em;">Ada sesuatu yang perlu dilaporkan?</h2>
            <p class="mb-0" style="font-size:14px; color:rgba(255,255,255,.92); line-height:1.65;">Suara Anda penting. Sampaikan laporan dengan tenang — identitas Anda dilindungi sepenuhnya.</p>
        </div>
        <a href="{{ route('pegawai.complaints.create') }}" class="btn btn-light px-4 py-3"><i class="bi bi-plus-circle-fill me-1"></i> Buat Pengaduan</a>
    </div>
</div>

{{-- ============ PENGADUAN TERBARU ============ --}}
<div class="card">
    <div class="p-4 d-flex justify-content-between align-items-center" style="border-bottom:1px solid var(--border);">
        <div>
            <h2 class="card-title mb-1"><i class="bi bi-clock-history me-1" style="color:var(--sky-500);"></i> Pengaduan Terbaru Anda</h2>
            <p class="mb-0" style="font-size:12px; color:var(--text-muted);">Pantau status laporan yang Anda kirim</p>
        </div>
        @if (!$recent->isEmpty())
            <a href="{{ route('pegawai.complaints.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-right me-1"></i>Lihat Semua</a>
        @endif
    </div>

    @if ($recent->isEmpty())
        <div class="empty-state">
            <i class="bi bi-chat-left-text"></i>
            <p class="mb-2 fw-semibold" style="color:var(--text-dark);">Anda belum pernah membuat pengaduan</p>
            <p class="mb-3" style="font-size:13px;">Mulai laporan pertama Anda — cepat, aman, dan mudah dipantau.</p>
            <a href="{{ route('pegawai.complaints.create') }}" class="btn btn-primary px-4 py-2"><i class="bi bi-rocket-takeoff me-1"></i> Buat Pengaduan Pertama</a>
        </div>
    @else
        <div class="table-responsive table-wrap">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">Judul</th>
                        <th>Bidang</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th class="pe-4">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recent as $c)
                        <tr>
                            <td class="ps-4">
                                <a href="{{ route('pegawai.complaints.show', $c->id) }}" style="color:var(--text-dark); font-weight:600;">{{ $c->title }}</a>
                            </td>
                            <td>{{ $c->bidang ?: '<span class="text-muted">—</span>' }}</td>
                            <td><span class="badge" style="background: var(--sky-50); color: var(--sky-700); border:1px solid var(--sky-100); font-weight:600;">{{ $c->category->name }}</span></td>
                            <td>
                                @php
                                    $badgeClass = match($c->status) {
                                        'Menunggu' => 'badge-waiting',
                                        'Sedang Ditinjau' => 'badge-review',
                                        'Diproses' => 'badge-process',
                                        'Selesai' => 'badge-done',
                                        'Ditolak' => 'badge-rejected',
                                        default => 'badge-waiting',
                                    };
                                @endphp
                                <span class="badge-status {{ $badgeClass }}">{{ $c->status }}</span>
                            </td>
                            <td class="pe-4 text-muted" style="font-size:13px;">{{ $c->created_at->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
