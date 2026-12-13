<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Ringkasan data lapangan untuk halaman dashboard admin.
     */
    public function index(): View
    {
        $total = Lapangan::count();

        $statistik = [
            'total' => $total,
            'jenis' => Lapangan::distinct()->count('jenis'),
            'baik' => Lapangan::where('kondisi', 'Baik')->count(),
            'perbaikan' => Lapangan::where('kondisi', 'Perlu Perbaikan')->count(),
        ];

        $perJenis = Lapangan::query()
            ->selectRaw('jenis, COUNT(*) as total')
            ->groupBy('jenis')
            ->orderByDesc('total')
            ->pluck('total', 'jenis');

        $perKondisi = Lapangan::query()
            ->selectRaw('kondisi, COUNT(*) as total')
            ->groupBy('kondisi')
            ->pluck('total', 'kondisi');

        $terbaru = Lapangan::latest('id_lapangan')->take(5)->get();

        return view('admin.dashboard', compact('statistik', 'perJenis', 'perKondisi', 'terbaru', 'total'));
    }
}
