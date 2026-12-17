<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Complaint;

class DashboardController extends Controller
{
    public function index()
    {
        // Tampilkan hanya laporan milik pegawai yang sedang login.
        $myComplaints = Complaint::where('user_id', auth()->id());

        $stats = [
            'total' => (clone $myComplaints)->count(),
            'menunggu' => (clone $myComplaints)->where('status', 'Menunggu')->count(),
            'sedang_ditinjau' => (clone $myComplaints)->where('status', 'Sedang Ditinjau')->count(),
            'diproses' => (clone $myComplaints)->where('status', 'Diproses')->count(),
            'selesai' => (clone $myComplaints)->where('status', 'Selesai')->count(),
            'ditolak' => (clone $myComplaints)->where('status', 'Ditolak')->count(),
        ];

        $recent = (clone $myComplaints)
            ->with('category')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('pegawai.dashboard', compact('stats', 'recent'));
    }
}