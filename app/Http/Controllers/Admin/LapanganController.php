<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\LapanganRequest;
use App\Models\Lapangan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LapanganController extends Controller
{
    /**
     * Daftar semua data lapangan (ditampilkan dengan DataTables).
     */
    public function index(): View
    {
        $lapangan = Lapangan::orderBy('id_lapangan')->get();

        return view('admin.lapangan.index', compact('lapangan'));
    }

    /**
     * Form tambah data.
     */
    public function create(): View
    {
        return view('admin.lapangan.create', [
            'lapangan' => new Lapangan(),
            'daftarJenis' => Lapangan::JENIS,
            'daftarKondisi' => Lapangan::KONDISI,
        ]);
    }

    /**
     * Simpan data baru.
     */
    public function store(LapanganRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['gambar'] = $this->simpanGambar($request->file('gambar'));

        Lapangan::create($data);

        return redirect()
            ->route('admin.lapangan.index')
            ->with('success', 'Data lapangan berhasil ditambahkan.');
    }

    /**
     * Detail satu data lapangan.
     */
    public function show(Lapangan $lapangan): View
    {
        return view('admin.lapangan.show', compact('lapangan'));
    }

    /**
     * Form ubah data.
     */
    public function edit(Lapangan $lapangan): View
    {
        return view('admin.lapangan.edit', [
            'lapangan' => $lapangan,
            'daftarJenis' => Lapangan::JENIS,
            'daftarKondisi' => Lapangan::KONDISI,
        ]);
    }

    /**
     * Perbarui data. Gambar lama dihapus hanya jika ada gambar baru.
     */
    public function update(LapanganRequest $request, Lapangan $lapangan): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($lapangan->gambar);
            $data['gambar'] = $this->simpanGambar($request->file('gambar'));
        } else {
            unset($data['gambar']);
        }

        $lapangan->update($data);

        return redirect()
            ->route('admin.lapangan.index')
            ->with('success', 'Data lapangan berhasil diperbarui.');
    }

    /**
     * Hapus data beserta file gambarnya.
     */
    public function destroy(Lapangan $lapangan): RedirectResponse
    {
        $this->hapusGambar($lapangan->gambar);
        $lapangan->delete();

        return redirect()
            ->route('admin.lapangan.index')
            ->with('success', 'Data lapangan berhasil dihapus.');
    }

    /**
     * Export laporan seluruh data lapangan ke PDF.
     */
    public function exportPdf()
    {
        $lapangan = Lapangan::orderBy('id_lapangan')->get();

        $pdf = Pdf::loadView('admin.lapangan.pdf', [
            'lapangan' => $lapangan,
            'tanggalCetak' => now()->translatedFormat('d F Y, H:i').' WIB',
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-lapangan-'.now()->format('Ymd').'.pdf');
    }

    /**
     * Simpan file gambar ke public/uploads dan kembalikan nama filenya.
     */
    private function simpanGambar(UploadedFile $file): string
    {
        $namaFile = Str::uuid().'.'.$file->extension();
        $file->move(public_path('uploads'), $namaFile);

        return $namaFile;
    }

    /**
     * Hapus file gambar dari public/uploads bila ada.
     */
    private function hapusGambar(?string $namaFile): void
    {
        if (! $namaFile) {
            return;
        }

        $path = public_path('uploads/'.$namaFile);

        if (is_file($path)) {
            unlink($path);
        }
    }
}
