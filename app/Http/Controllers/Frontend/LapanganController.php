<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LapanganController extends Controller
{
    /**
     * Daftar lapangan dengan pencarian, filter jenis, dan filter kondisi.
     */
    public function index(Request $request): View
    {
        $lapangan = Lapangan::query()
            ->cari($request->query('q'))
            ->jenis($request->query('jenis'))
            ->kondisi($request->query('kondisi'))
            ->orderBy('jenis')
            ->orderBy('nama_lapangan')
            ->paginate(9)
            ->withQueryString();

        return view('frontend.lapangan.index', [
            'lapangan' => $lapangan,
            'daftarJenis' => Lapangan::JENIS,
            'daftarKondisi' => Lapangan::KONDISI,
        ]);
    }

    /**
     * Detail satu lapangan beserta rekomendasi lapangan sejenis.
     */
    public function show(Lapangan $lapangan): View
    {
        $serupa = Lapangan::where('jenis', $lapangan->jenis)
            ->where('id_lapangan', '!=', $lapangan->id_lapangan)
            ->take(3)
            ->get();

        return view('frontend.lapangan.show', compact('lapangan', 'serupa'));
    }
}
