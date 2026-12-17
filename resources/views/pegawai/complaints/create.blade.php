@extends('layouts.app')

@section('title', 'Buat Pengaduan')
@section('page-title', 'Buat Pengaduan')

@section('content')
<div class="card p-4 p-md-5" style="max-width:800px;">
    <div class="d-flex align-items-start gap-3 mb-4 pb-3" style="border-bottom:1px solid var(--border);">
        <div class="stat-icon" style="width:52px; height:52px; border-radius:14px;"><i class="bi bi-pencil-fill" style="font-size:22px;"></i></div>
        <div>
            <h2 class="card-title mb-1" style="font-size:20px;">Formulir Pengaduan</h2>
            <p class="mb-0 text-muted" style="font-size:13px;">Identitas Anda dilindungi — admin hanya melihat isi laporan, bukan nama Anda. 🔒</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger d-flex gap-2"><i class="bi bi-exclamation-triangle-fill mt-1"></i><ul class="mb-0 ps-3">@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
    @endif

    <form method="POST" action="{{ route('pegawai.complaints.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-diagram-3 me-1" style="color:var(--sky-500);"></i> Bidang</label>
            <p class="text-muted mb-2" style="font-size:12px;">Pilih bidang yang terkait dengan laporan Anda di Dinas Pertanian dan Ketahanan Pangan Kota Palu.</p>
            <div class="row g-2" id="bidangOptions">
                @foreach ($bidangList as $bidang)
                    <div class="col-12 col-md-6">
                        <label class="bidang-radio" style="display:block; cursor:pointer;">
                            <input type="radio" name="bidang" value="{{ $bidang }}" {{ old('bidang') === $bidang ? 'checked' : '' }} required class="d-none">
                            <div class="bidang-card d-flex align-items-center gap-3 p-3 h-100" style="border:1.5px solid var(--border); border-radius:14px; transition: all .2s; background:#fff;">
                                <span class="bidang-icon" style="width:38px; height:38px; flex-shrink:0; display:flex; align-items:center; justify-content:center; border-radius:11px; background: var(--sky-50); color: var(--sky-600); font-size:17px;">
                                    @switch($bidang)
                                        @case('Perencanaan')<i class="bi bi-compass"></i>@break
                                        @case('Kepegawaian')<i class="bi bi-person-badge"></i>@break
                                        @case('Keuangan')<i class="bi bi-wallet2"></i>@break
                                        @case('Peternakan')<i class="bi bi-bucket"></i>@break
                                        @case('Perikanan')<i class="bi bi-water"></i>@break
                                        @case('Tanaman Pangan dan Hortikultura')<i class="bi bi-flower1"></i>@break
                                        @default<i class="bi bi-grid"></i>
                                    @endswitch
                                </span>
                                <span style="font-size:14px; font-weight:600; line-height:1.3;">{{ $bidang }}</span>
                                <i class="bi bi-check-circle-fill bidang-check ms-auto" style="color:var(--sky-600); font-size:18px; display:none;"></i>
                            </div>
                        </label>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-tag me-1" style="color:var(--sky-500);"></i> Kategori</label>
            <select name="category_id" class="form-select" required>
                <option value="">— Pilih kategori pengaduan —</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <style>
            .bidang-radio input:checked + .bidang-card { border-color: var(--sky-600); background: #F1F8E9; box-shadow: 0 4px 16px rgba(74,158,107,.18); }
            .bidang-radio input:checked + .bidang-card .bidang-check { display:block !important; }
            .bidang-radio input:checked + .bidang-card .bidang-icon { background: linear-gradient(135deg, #A8D8B9, #4A9E6B); color:#fff; }
            .bidang-radio:hover .bidang-card { border-color: var(--sky-400); transform: translateY(-1px); }
        </style>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-type" style="color:var(--sky-500);"></i> Judul Pengaduan</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" maxlength="255" required placeholder="Ringkasan singkat masalah Anda">
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-file-text me-1" style="color:var(--sky-500);"></i> Isi Pengaduan</label>
            <textarea name="body" class="form-control" rows="6" required placeholder="Ceritakan detail kejadiannya di sini — semakin jelas, semakin cepat ditindaklanjuti.">{{ old('body') }}</textarea>
        </div>

        <div class="mb-4">
            <label class="form-label"><i class="bi bi-paperclip me-1" style="color:var(--sky-500);"></i> Bukti <span class="text-muted fw-normal">(opsional)</span></label>
            <input type="file" name="evidence" class="form-control" accept=".jpg,.jpeg,.png,.pdf,.mp4,.mov,.avi,.mkv,.webm">
            <div class="text-muted mt-2" style="font-size:12px;"><i class="bi bi-info-circle me-1"></i>Format: PDF, JPG, PNG, MP4, MOV, AVI, MKV, WEBM. Maksimal 50 MB.</div>
        </div>

        <div class="d-flex gap-2 flex-wrap pt-2" style="border-top:1px solid var(--border);">
            <button type="submit" class="btn btn-primary px-4 py-2"><i class="bi bi-send-fill me-1"></i> Kirim Pengaduan</button>
            <a href="{{ route('pegawai.dashboard') }}" class="btn btn-outline-secondary px-4 py-2">Batal</a>
        </div>
    </form>
</div>
@endsection
