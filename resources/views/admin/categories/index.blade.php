@extends('layouts.app')

@section('title', 'Kategori Pengaduan')
@section('page-title', 'Kategori Pengaduan')

@section('content')
<div class="card">
    <div class="p-4 d-flex justify-content-between align-items-center flex-wrap gap-3" style="border-bottom:1px solid var(--border);">
        <div>
            <h2 class="card-title mb-1"><i class="bi bi-tags-fill me-1" style="color:var(--sky-500);"></i> Daftar Kategori</h2>
            <p class="mb-0" style="font-size:12px; color:var(--text-muted);">{{ auth()->user()->isAdmin() ? 'Atur jenis pengaduan yang tersedia' : 'Daftar jenis pengaduan (lihat saja)' }}</p>
        </div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm px-3 py-2"><i class="bi bi-plus-circle-fill me-1"></i> Tambah Kategori</a>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success m-4 mb-0 d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill"></i><span>{{ session('success') }}</span></div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger m-4 mb-0 d-flex align-items-center gap-2"><i class="bi bi-exclamation-circle-fill"></i><span>{{ session('error') }}</span></div>
    @endif

    <div class="table-responsive table-wrap">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th class="ps-4">Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah</th>
                    @if (auth()->user()->isAdmin())
                        <th class="text-end pe-4">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $cat)
                    <tr>
                        <td class="ps-4">
                            <a href="{{ route('admin.complaints.index', ['category_id' => $cat->id]) }}" style="color:var(--sky-700); font-weight:700;"><i class="bi bi-tag-fill me-1"></i>{{ $cat->name }}</a>
                        </td>
                        <td class="text-muted" style="font-size:13px;">{{ $cat->description ?: '—' }}</td>
                        <td>
                            <a href="{{ route('admin.complaints.index', ['category_id' => $cat->id]) }}" style="text-decoration:none;">
                                <span class="badge-status badge-waiting">{{ $cat->complaints_count }} Laporan</span>
                            </a>
                        </td>
                        @if (auth()->user()->isAdmin())
                            <td class="text-end pe-4" style="white-space:nowrap;">
                                <a href="{{ route('admin.categories.edit', $cat->id) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $cat->id) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i>Hapus</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
