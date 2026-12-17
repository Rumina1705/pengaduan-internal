@extends('layouts.app')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori')

@section('content')
<div class="card p-4 p-md-5" style="max-width:680px;">
    <div class="d-flex align-items-start gap-3 mb-4 pb-3" style="border-bottom:1px solid var(--border);">
        <div class="stat-icon" style="width:52px; height:52px; border-radius:14px;"><i class="bi bi-pencil-square" style="font-size:22px;"></i></div>
        <div>
            <h2 class="card-title mb-1" style="font-size:20px;">Edit Kategori</h2>
            <p class="mb-0 text-muted" style="font-size:13px;">Perbarui nama dan deskripsi kategori pengaduan.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger d-flex gap-2"><i class="bi bi-exclamation-triangle-fill mt-1"></i><ul class="mb-0 ps-3">@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
    @endif

    <form method="POST" action="{{ route('admin.categories.update', $category->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-tag me-1" style="color:var(--sky-500);"></i> Nama Kategori</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required placeholder="Contoh: Infrastruktur">
        </div>

        <div class="mb-4">
            <label class="form-label"><i class="bi bi-file-text me-1" style="color:var(--sky-500);"></i> Deskripsi <span class="text-muted fw-normal">(opsional)</span></label>
            <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi singkat kategori ini...">{{ old('description', $category->description) }}</textarea>
        </div>

        <div class="d-flex gap-2 flex-wrap pt-2" style="border-top:1px solid var(--border);">
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check2-square me-1"></i> Perbarui</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
        </div>
    </form>
</div>
@endsection
