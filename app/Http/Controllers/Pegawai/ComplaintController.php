<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $bidangList = Complaint::BIDANG;
        return view('pegawai.complaints.create', compact('categories', 'bidangList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'bidang' => 'required|in:' . implode(',', Complaint::BIDANG),
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'evidence' => 'nullable|file|mimes:jpg,jpeg,png,pdf,mp4,mov,avi,mkv,webm|max:51200',
        ], [
            'bidang.required' => 'Bidang wajib dipilih.',
            'bidang.in' => 'Bidang tidak valid.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'title.required' => 'Judul wajib diisi.',
            'body.required' => 'Isi pengaduan wajib diisi.',
            'evidence.mimes' => 'Bukti harus berupa gambar (JPG/PNG), PDF, atau video (MP4/MOV/AVI/MKV/WEBM).',
            'evidence.max' => 'Ukuran bukti maksimal 50 MB.',
        ]);

        $evidencePath = null;
        if ($request->hasFile('evidence')) {
            $evidencePath = $request->file('evidence')->store('evidence', 'public');
        }

        // Simpan dengan user_id agar pegawai dapat melacak laporan miliknya sendiri.
        // Identitas pelapor tidak ditampilkan ke admin.
        Complaint::create([
            'user_id' => auth()->id(),
            'bidang' => $data['bidang'],
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'body' => $data['body'],
            'evidence_path' => $evidencePath,
        ]);

        return redirect()->route('pegawai.complaints.index')
            ->with('success', 'Pengaduan berhasil dikirim.');
    }

    public function index()
    {
        // Tampilkan hanya riwayat laporan milik pegawai yang sedang login.
        $complaints = Complaint::with('category')
            ->where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->paginate(7)
            ->withQueryString();

        return view('pegawai.complaints.index', compact('complaints'));
    }

    /**
     * Detail pengaduan milik pegawai yang sedang login.
     */
    public function show(Complaint $complaint)
    {
        if ($complaint->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke pengaduan ini.');
        }

        $complaint->load('category');
        return view('pegawai.complaints.show', compact('complaint'));
    }

    /**
     * Hapus pengaduan milik pegawai yang sedang login.
     */
    public function destroy(Complaint $complaint)
    {
        if ($complaint->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke pengaduan ini.');
        }

        // Hapus file bukti jika ada
        if ($complaint->evidence_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($complaint->evidence_path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($complaint->evidence_path);
        }

        $complaint->delete();

        return redirect()->route('pegawai.complaints.index')
            ->with('success', 'Pengaduan berhasil dihapus.');
    }
}