<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Category;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    /**
     * Daftar pengaduan yang BELUM selesai (Menunggu, Sedang Ditinjau, Diproses).
     * Pengaduan berstatus Selesai / Ditolak tidak masuk di sini — lihat method completed().
     * (tanpa identitas pelapor).
     */
    public function index(Request $request)
    {
        $query = Complaint::with('category')
            ->whereNotIn('status', ['Selesai', 'Ditolak']);

        // Filter berdasarkan status jika ada (hanya status yang belum selesai)
        if ($request->filled('status') && in_array($request->status, ['Menunggu', 'Sedang Ditinjau', 'Diproses'])) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan kategori jika ada (Logika Baru)
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter berdasarkan bidang jika ada
        if ($request->filled('bidang')) {
            $query->where('bidang', $request->bidang);
        }

        // Gunakan paginate(10) bukan get() agar halaman tidak terlalu panjang
        $complaints = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

        // Ambil data kategori untuk dropdown filter
        $categories = Category::orderBy('name')->get();
        $bidangList = Complaint::BIDANG;

        return view('admin.complaints.index', compact('complaints', 'categories', 'bidangList'));
    }

    /**
     * Arsip: pengaduan yang SUDAH selesai / ditolak.
     * Menampilkan semua yang berstatus Selesai atau Ditolak.
     */
    public function completed(Request $request)
    {
        $query = Complaint::with('category')
            ->whereIn('status', ['Selesai', 'Ditolak']);

        // Filter berdasarkan status jika ada (hanya Selesai / Ditolak)
        if ($request->filled('status') && in_array($request->status, ['Selesai', 'Ditolak'])) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan kategori jika ada
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter berdasarkan bidang jika ada
        if ($request->filled('bidang')) {
            $query->where('bidang', $request->bidang);
        }

        $complaints = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

        $categories = Category::orderBy('name')->get();
        $bidangList = Complaint::BIDANG;

        return view('admin.complaints.completed', compact('complaints', 'categories', 'bidangList'));
    }

    /**
     * Detail pengaduan + form ubah status & tanggapan.
     * CATATAN: relasi user TIDAK dimuat agar identitas pelapor tidak terekspos.
     */
    public function show(Complaint $complaint)
    {
        $complaint->load('category');
        return view('admin.complaints.show', compact('complaint'));
    }

    /**
     * Perbarui status dan tanggapan.
     */
    public function update(Request $request, Complaint $complaint)
    {
        $data = $request->validate([
            'status' => 'required|in:Menunggu,Sedang Ditinjau,Diproses,Selesai,Ditolak',
            'response' => 'nullable|string',
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ]);

        $complaint->update([
            'status' => $data['status'],
            'response' => $data['response'],
        ]);

        return redirect()->route('admin.complaints.index')
        ->with('success', 'Pengaduan berhasil diperbarui.');
    }
}