@extends('layouts.app')

@section('title', 'Detail Pengaduan')
@section('page-title', 'Detail Pengaduan')

@section('content')
<div class="card p-4 p-md-5" style="max-width:860px;">
    <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
        <div style="min-width:0; flex:1;">
            <div class="d-flex flex-wrap gap-2 mb-2">
                @if($complaint->bidang)
                    <span class="badge" style="background: var(--sky-50); color: var(--sky-700); border:1px solid var(--sky-100); font-weight:700;"><i class="bi bi-diagram-3 me-1"></i>{{ $complaint->bidang }}</span>
                @endif
                <span class="badge" style="background: var(--sky-50); color: var(--sky-700); border:1px solid var(--sky-100); font-weight:700;"><i class="bi bi-tag-fill me-1"></i>{{ $complaint->category->name }}</span>
            </div>
            <h2 class="card-title mb-1" style="font-size:22px;">{{ $complaint->title }}</h2>
            <div class="text-muted" style="font-size:13px;"><i class="bi bi-calendar3 me-1"></i>{{ $complaint->created_at->format('d M Y, H:i') }}</div>
        </div>
        @php
            $badgeClass = match($complaint->status) {
                'Menunggu' => 'badge-waiting',
                'Sedang Ditinjau' => 'badge-review',
                'Diproses' => 'badge-process',
                'Selesai' => 'badge-done',
                'Ditolak' => 'badge-rejected',
                default => 'badge-waiting',
            };
        @endphp
        <span class="badge-status {{ $badgeClass }}" style="font-size:13px; padding:8px 14px;">{{ $complaint->status }}</span>
    </div>

    <div class="mb-4">
        <div class="mb-2 d-flex align-items-center gap-2" style="font-size:13px; color:var(--text-muted); font-weight:700; letter-spacing:.04em; text-transform:uppercase;"><i class="bi bi-file-text" style="color:var(--sky-500);"></i> Isi Pengaduan</div>
        <div style="background:#F1F8E9; border:1px solid var(--border); padding:20px; border-radius:14px; white-space:pre-wrap; font-size:14px; line-height:1.75;">{{ $complaint->body }}</div>
    </div>

    @if ($complaint->evidence_path)
        <div class="mb-4">
            <div class="mb-2 d-flex align-items-center gap-2" style="font-size:13px; color:var(--text-muted); font-weight:700; letter-spacing:.04em; text-transform:uppercase;"><i class="bi bi-paperclip" style="color:var(--sky-500);"></i> Bukti Lampiran</div>
            @php
                $ext = strtolower(pathinfo($complaint->evidence_path, PATHINFO_EXTENSION));
                $videoExts = ['mp4', 'mov', 'avi', 'mkv', 'webm'];
            @endphp
            @if ($ext === 'pdf')
                <a href="{{ asset('storage/' . $complaint->evidence_path) }}" target="_blank" class="btn btn-outline-primary btn-sm"><i class="bi bi-file-earmark-pdf me-1"></i>Buka PDF</a>
            @elseif (in_array($ext, $videoExts, true))
                <video width="100%" controls style="max-width:720px; border-radius:12px; border:1px solid var(--border); background:#000;">
                    <source src="{{ asset('storage/' . $complaint->evidence_path) }}" type="video/{{ $ext === 'mkv' ? 'mp4' : $ext }}">
                    Browser Anda tidak mendukung pemutar video.
                </video>
                <div class="mt-2">
                    <a href="{{ asset('storage/' . $complaint->evidence_path) }}" target="_blank" class="btn btn-outline-secondary btn-sm"><i class="bi bi-box-arrow-up-right me-1"></i>Buka video</a>
                </div>
            @else
                <a href="{{ asset('storage/' . $complaint->evidence_path) }}" target="_blank" class="d-inline-block rounded-3 overflow-hidden" style="border:1px solid var(--border);">
                    <img src="{{ asset('storage/' . $complaint->evidence_path) }}" alt="Bukti" style="max-width:320px; display:block;">
                </a>
            @endif
        </div>
    @endif

    <div class="mb-4">
        <div class="mb-2 d-flex align-items-center gap-2" style="font-size:13px; color:var(--text-muted); font-weight:700; letter-spacing:.04em; text-transform:uppercase;"><i class="bi bi-chat-dots" style="color:var(--sky-500);"></i> Tanggapan Admin</div>
        @if ($complaint->response)
            <div style="background:#F1F8E9; border:1px solid var(--sky-100); border-left:4px solid var(--sky-500); padding:16px 20px; border-radius:12px; white-space:pre-wrap; font-size:14px; line-height:1.75;">{{ $complaint->response }}</div>
        @else
            <div class="text-muted fst-italic" style="font-size:14px; padding:16px 20px; border:1px dashed var(--border); border-radius:12px; background:#F1F8E9;"><i class="bi bi-hourglass-split me-1"></i> Belum ada tanggapan dari admin. Tim kami sedang meninjau laporan Anda.</div>
        @endif
    </div>

    <hr style="border-color: var(--border); margin: 24px 0;">

    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('pegawai.complaints.index') }}" class="btn btn-outline-secondary px-4"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
        <form method="POST" action="{{ route('pegawai.complaints.destroy', $complaint->id) }}" onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger px-4"><i class="bi bi-trash me-1"></i> Hapus Pengaduan</button>
        </form>
    </div>
</div>
@endsection
