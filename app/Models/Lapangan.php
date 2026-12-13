<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Lapangan extends Model
{
    /**
     * Daftar pilihan jenis lapangan (dipakai form, filter, dan validasi).
     */
    public const JENIS = [
        'Sepak Bola',
        'Mini Soccer',
        'Futsal',
        'Basket',
        'Voli',
        'Badminton',
        'Tenis',
    ];

    /**
     * Daftar pilihan kondisi lapangan.
     */
    public const KONDISI = [
        'Baik',
        'Cukup Baik',
        'Perlu Perbaikan',
    ];

    /**
     * Ikon emoji untuk tiap jenis lapangan.
     */
    public const IKON = [
        'Sepak Bola' => '⚽',
        'Mini Soccer' => '🥅',
        'Futsal' => '👟',
        'Basket' => '🏀',
        'Voli' => '🏐',
        'Badminton' => '🏸',
        'Tenis' => '🎾',
    ];

    protected $table = 'lapangan';

    protected $primaryKey = 'id_lapangan';

    protected $fillable = [
        'gambar',
        'nama_lapangan',
        'jenis',
        'lokasi',
        'kondisi',
        'deskripsi',
        'fasilitas',
        'harga_sewa',
        'jam_operasional',
    ];

    protected function casts(): array
    {
        return [
            'harga_sewa' => 'integer',
        ];
    }

    /**
     * Ambil ikon berdasarkan nama jenis lapangan.
     */
    public static function ikonUntuk(?string $jenis): string
    {
        return self::IKON[$jenis] ?? '🏟️';
    }

    /*
    |--------------------------------------------------------------------------
    | Accessor
    |--------------------------------------------------------------------------
    */

    /**
     * Kode tampilan ID lapangan, contoh: LP-001.
     */
    protected function kode(): Attribute
    {
        return Attribute::make(
            get: fn () => 'LP-'.str_pad((string) $this->id_lapangan, 3, '0', STR_PAD_LEFT),
        );
    }

    /**
     * Ikon emoji sesuai jenis lapangan.
     */
    protected function ikon(): Attribute
    {
        return Attribute::make(
            get: fn () => self::ikonUntuk($this->jenis),
        );
    }

    /**
     * URL publik gambar lapangan. Jika belum ada gambar, pakai gambar bawaan.
     */
    protected function gambarUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->gambar && file_exists(public_path('uploads/'.$this->gambar))) {
                    return asset('uploads/'.$this->gambar);
                }

                return asset('images/hero.jpg');
            },
        );
    }

    /**
     * Harga sewa dalam format rupiah, contoh: Rp 150.000.
     */
    protected function hargaFormat(): Attribute
    {
        return Attribute::make(
            get: fn () => 'Rp '.number_format($this->harga_sewa, 0, ',', '.'),
        );
    }

    /**
     * Nama class CSS untuk badge kondisi.
     */
    protected function kondisiClass(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->kondisi) {
                'Baik' => 'kondisi-baik',
                'Cukup Baik' => 'kondisi-cukup',
                default => 'kondisi-rusak',
            },
        );
    }

    /**
     * Daftar fasilitas dalam bentuk array (dipisah koma di database).
     *
     * @return list<string>
     */
    protected function fasilitasList(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (blank($this->fasilitas)) {
                    return [];
                }

                return array_values(array_filter(array_map('trim', explode(',', $this->fasilitas))));
            },
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Query scope
    |--------------------------------------------------------------------------
    */

    /**
     * Pencarian berdasarkan nama atau lokasi lapangan.
     */
    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        if (blank($kata)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($kata) {
            $q->where('nama_lapangan', 'like', "%{$kata}%")
                ->orWhere('lokasi', 'like', "%{$kata}%");
        });
    }

    public function scopeJenis(Builder $query, ?string $jenis): Builder
    {
        return filled($jenis) ? $query->where('jenis', $jenis) : $query;
    }

    public function scopeKondisi(Builder $query, ?string $kondisi): Builder
    {
        return filled($kondisi) ? $query->where('kondisi', $kondisi) : $query;
    }
}
