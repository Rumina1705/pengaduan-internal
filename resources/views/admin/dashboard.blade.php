@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('content')

{{-- ============ STATISTIK ============ --}}
<div class="row g-3 g-md-4 mb-4">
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

{{-- ============ DAFTAR TERBARU ============ --}}
<div class="card">
    <div class="p-4 d-flex justify-content-between align-items-center" style="border-bottom:1px solid var(--border);">
        <div>
            <h2 class="card-title mb-1"><i class="bi bi-lightning-charge-fill me-1" style="color:var(--sky-500);"></i> Pengaduan Terbaru</h2>
            <p class="mb-0" style="font-size:12px; color:var(--text-muted);">Laporan yang baru masuk ke sistem</p>
        </div>
        @if (!$recent->isEmpty())
            <a href="{{ route('admin.complaints.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-right me-1"></i>Lihat Semua</a>
        @endif
    </div>

    @if ($recent->isEmpty())
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <p class="mb-0 fw-semibold">Belum ada pengaduan masuk</p>
            <small>Baru akan muncul di sini saat ada laporan baru.</small>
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
                    @foreach ($recent as $item)
                        <tr>
                            <td class="ps-4">
                                <a href="{{ route('admin.complaints.show', $item->id) }}" style="color:var(--text-dark); font-weight:600;">{{ $item->title }}</a>
                            </td>
                            <td>{{ $item->bidang ?: '<span class="text-muted">—</span>' }}</td>
                            <td><span class="badge" style="background: var(--sky-50); color: var(--sky-700); border:1px solid var(--sky-100); font-weight:600;">{{ $item->category->name }}</span></td>
                            <td>
                                @php
                                    $badgeClass = match($item->status) {
                                        'Menunggu' => 'badge-waiting',
                                        'Sedang Ditinjau' => 'badge-review',
                                        'Diproses' => 'badge-process',
                                        'Selesai' => 'badge-done',
                                        'Ditolak' => 'badge-rejected',
                                        default => 'badge-waiting',
                                    };
                                @endphp
                                <span class="badge-status {{ $badgeClass }}">{{ $item->status }}</span>
                            </td>
                            <td class="pe-4 text-muted" style="font-size:13px;">{{ $item->created_at->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
