<?php

namespace App\Http\Requests;

use App\Models\Lapangan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LapanganRequest extends FormRequest
{
    /**
     * Akses sudah dibatasi oleh middleware auth pada route.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi untuk tambah (POST) dan ubah (PUT) data lapangan.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        // Gambar wajib saat tambah data, opsional saat edit (boleh tetap memakai gambar lama).
        $aturanGambar = $this->isMethod('POST') ? 'required' : 'nullable';

        return [
            'nama_lapangan' => ['required', 'string', 'max:100'],
            'jenis' => ['required', Rule::in(Lapangan::JENIS)],
            'lokasi' => ['required', 'string', 'max:255'],
            'kondisi' => ['required', Rule::in(Lapangan::KONDISI)],
            'gambar' => [$aturanGambar, 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'fasilitas' => ['nullable', 'string', 'max:255'],
            'harga_sewa' => ['required', 'integer', 'min:0', 'max:100000000'],
            'jam_operasional' => ['required', 'string', 'max:50'],
        ];
    }

    /**
     * Pesan error dalam Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute tidak boleh kurang dari :min.',
            'in' => ':attribute yang dipilih tidak valid.',
            'nama_lapangan.max' => 'Nama lapangan maksimal 100 karakter.',
            'lokasi.max' => 'Lokasi maksimal 255 karakter.',
            'deskripsi.max' => 'Deskripsi maksimal 1000 karakter.',
            'fasilitas.max' => 'Fasilitas maksimal 255 karakter.',
            'jam_operasional.max' => 'Jam operasional maksimal 50 karakter.',
            'harga_sewa.max' => 'Harga sewa terlalu besar.',
            'gambar.required' => 'Gambar lapangan wajib diunggah.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'gambar.uploaded' => 'Gambar gagal diunggah. Coba file dengan ukuran lebih kecil.',
        ];
    }

    /**
     * Nama field yang ramah dibaca pada pesan error.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nama_lapangan' => 'Nama lapangan',
            'jenis' => 'Jenis lapangan',
            'lokasi' => 'Lokasi',
            'kondisi' => 'Kondisi',
            'gambar' => 'Gambar',
            'deskripsi' => 'Deskripsi',
            'fasilitas' => 'Fasilitas',
            'harga_sewa' => 'Harga sewa',
            'jam_operasional' => 'Jam operasional',
        ];
    }
}
