<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'menunggu' => Complaint::where('status', 'Menunggu')->count(),
            'sedang_ditinjau' => Complaint::where('status', 'Sedang Ditinjau')->count(),
            'diproses' => Complaint::where('status', 'Diproses')->count(),
            'selesai' => Complaint::where('status', 'Selesai')->count(),
            'ditolak' => Complaint::where('status', 'Ditolak')->count(),
        ];

        $recent = Complaint::with('category')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent'));
    }
}