@extends('layouts.app')

@section('title', 'Pengaduan Selesai')
@section('page-title', 'Pengaduan Selesai')

@section('content')
<div class="card">
    <div class="p-4 d-flex justify-content-between align-items-center flex-wrap gap-3" style="border-bottom:1px solid var(--border);">
        <div>
            <h2 class="card-title mb-1"><i class="bi bi-check-circle-fill me-1" style="color:#059669;"></i> Pengaduan yang Sudah Selesai</h2>
            <p class="mb-0" style="font-size:12px; color:var(--text-muted);">Arsip laporan yang sudah ditindaklanjuti (Selesai / Ditolak)</p>
        </div>
        <a href="{{ route('admin.complaints.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pengaduan</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success m-4 mb-0 d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill"></i><span>{{ session('success') }}</span></div>
    @endif

    <div class="p-3 d-flex flex-wrap gap-2" style="border-bottom:1px solid var(--border); background:#F4FAF0;">
        <form method="GET" action="{{ route('admin.complaints.completed') }}" class="d-flex gap-2 flex-wrap">
            <select name="bidang" class="form-select form-select-sm" style="min-width:190px;" onchange="this.form.submit()">
                <option value="">Semua Bidang</option>
                @foreach ($bidangList as $bidang)
                    <option value="{{ $bidang }}" {{ request('bidang') === $bidang ? 'selected' : '' }}>{{ $bidang }}</option>
                @endforeach
            </select>
            <select name="status" class="form-select form-select-sm" style="min-width:160px;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                @foreach (['Selesai', 'Ditolak'] as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
            <select name="category_id" class="form-select form-select-sm" style="min-width:190px;" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary btn-sm px-3"><i class="bi bi-funnel-fill me-1"></i>Filter</button>
        </form>
    </div>

    @if ($complaints->isEmpty())
        <div class="empty-state">
            <i class="bi bi-check-circle"></i>
            <p class="mb-0 fw-semibold" style="color:var(--text-dark);">Belum ada pengaduan yang selesai{{ request('status') ? ' dengan status "' . request('status') . '"' : '' }}</p>
            <small>Pengaduan yang statusnya diubah menjadi Selesai atau Ditolak akan muncul di sini.</small>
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
                        <th>Tanggal</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($complaints as $c)
                        <tr>
                            <td class="ps-4" style="font-weight:600;">{{ $c->title }}</td>
                            <td>{{ $c->bidang ?: '<span class="text-muted">—</span>' }}</td>
                            <td><span class="badge" style="background: var(--sky-50); color: var(--sky-700); border:1px solid var(--sky-100); font-weight:600;">{{ $c->category->name }}</span></td>
                            <td>
                                @php
                                    $badgeClass = match($c->status) {
                                        'Selesai' => 'badge-done',
                                        'Ditolak' => 'badge-rejected',
                                        default => 'badge-waiting',
                                    };
                                @endphp
                                <span class="badge-status {{ $badgeClass }}">{{ $c->status }}</span>
                            </td>
                            <td class="text-muted" style="font-size:13px;">{{ $c->created_at->format('d M Y') }}</td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.complaints.show', $c->id) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-eye me-1"></i>Lihat</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-3 d-flex flex-wrap justify-content-between align-items-center gap-3" style="border-top:1px solid var(--border);">
            <div class="text-muted" style="font-size:13px;">
                Menampilkan <strong>{{ $complaints->firstItem() }}–{{ $complaints->lastItem() }}</strong> dari <strong>{{ $complaints->total() }}</strong> arsip
                <span class="badge ms-1" style="background: var(--sky-50); color: var(--sky-700); border:1px solid var(--sky-100);">Halaman {{ $complaints->currentPage() }} dari {{ $complaints->lastPage() }}</span>
            </div>
            <div>
                @if (! $complaints->onFirstPage())
                    <a href="{{ $complaints->previousPageUrl() }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-chevron-left me-1"></i>Sebelumnya</a>
                @else
                    <button class="btn btn-outline-secondary btn-sm" disabled><i class="bi bi-chevron-left me-1"></i>Sebelumnya</button>
                @endif
                @if ($complaints->hasMorePages())
                    <a href="{{ $complaints->nextPageUrl() }}" class="btn btn-primary btn-sm">Berikutnya<i class="bi bi-chevron-right ms-1"></i></a>
                @else
                    <button class="btn btn-outline-secondary btn-sm" disabled>Berikutnya<i class="bi bi-chevron-right ms-1"></i></button>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
