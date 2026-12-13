<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Halaman beranda: statistik singkat, kategori olahraga, dan lapangan unggulan.
     */
    public function index(): View
    {
        $statistik = [
            'total' => Lapangan::count(),
            'jenis' => Lapangan::distinct()->count('jenis'),
            'baik' => Lapangan::where('kondisi', 'Baik')->count(),
        ];

        // [ 'Futsal' => 2, 'Basket' => 2, ... ]
        $jumlahPerJenis = Lapangan::query()
            ->selectRaw('jenis, COUNT(*) as total')
            ->groupBy('jenis')
            ->pluck('total', 'jenis');

        $unggulan = Lapangan::where('kondisi', 'Baik')
            ->latest('id_lapangan')
            ->take(6)
            ->get();

        return view('frontend.home', compact('statistik', 'jumlahPerJenis', 'unggulan'));
    }
}
