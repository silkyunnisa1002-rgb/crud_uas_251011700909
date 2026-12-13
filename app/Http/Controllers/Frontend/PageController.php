<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Halaman Tentang Kami.
     */
    public function tentang(): View
    {
        $totalLapangan = Lapangan::count();
        $totalJenis = Lapangan::distinct()->count('jenis');

        return view('frontend.tentang', compact('totalLapangan', 'totalJenis'));
    }

    /**
     * Halaman Kontak.
     */
    public function kontak(): View
    {
        return view('frontend.kontak');
    }
}
