<?php

namespace Database\Seeders;

use App\Models\Lapangan;
use Illuminate\Database\Seeder;

class LapanganSeeder extends Seeder
{
    /**
     * Data awal lapangan olahraga beserta gambarnya (public/uploads).
     */
    public function run(): void
    {
        $data = [
            [
                'gambar' => 'lapangan-01.jpg',
                'nama_lapangan' => 'Stadion Maroon Utama',
                'jenis' => 'Sepak Bola',
                'lokasi' => 'Jl. Puspitek Raya No. 10, Serpong, Tangerang Selatan',
                'kondisi' => 'Baik',
                'deskripsi' => 'Lapangan sepak bola standar ukuran penuh dengan rumput sintetis kualitas tinggi, cocok untuk pertandingan resmi maupun latihan klub.',
                'fasilitas' => 'Tribun penonton, Lampu sorot, Ruang ganti, Toilet, Area parkir',
                'harga_sewa' => 1500000,
                'jam_operasional' => '06.00 - 22.00',
            ],
            [
                'gambar' => 'lapangan-02.jpg',
                'nama_lapangan' => 'Lapangan Garuda Pamulang',
                'jenis' => 'Sepak Bola',
                'lokasi' => 'Jl. Surya Kencana No. 21, Pamulang, Tangerang Selatan',
                'kondisi' => 'Cukup Baik',
                'deskripsi' => 'Lapangan rumput natural yang luas dan sering dipakai turnamen antar kampus dan sekolah di wilayah Pamulang.',
                'fasilitas' => 'Ruang ganti, Toilet, Kantin, Area parkir',
                'harga_sewa' => 900000,
                'jam_operasional' => '06.00 - 18.00',
            ],
            [
                'gambar' => 'lapangan-03.jpg',
                'nama_lapangan' => 'Mini Soccer Arena Barat',
                'jenis' => 'Mini Soccer',
                'lokasi' => 'Jl. Raya Serpong KM 7, Tangerang Selatan',
                'kondisi' => 'Baik',
                'deskripsi' => 'Lapangan mini soccer berumput sintetis dengan pencahayaan malam yang terang, ideal untuk main bareng teman kantor atau komunitas.',
                'fasilitas' => 'Lampu sorot, Kursi penonton, Toilet, Mushola',
                'harga_sewa' => 450000,
                'jam_operasional' => '08.00 - 23.00',
            ],
            [
                'gambar' => 'lapangan-04.jpg',
                'nama_lapangan' => 'Futsal Court A',
                'jenis' => 'Futsal',
                'lokasi' => 'Jl. Pahlawan No. 12, Ciputat, Tangerang Selatan',
                'kondisi' => 'Baik',
                'deskripsi' => 'Lapangan futsal indoor dengan lantai vinyl anti slip dan pendingin ruangan, nyaman dipakai sepanjang hari.',
                'fasilitas' => 'AC, Lantai vinyl, Ruang ganti, Wi-Fi, Kantin',
                'harga_sewa' => 200000,
                'jam_operasional' => '08.00 - 24.00',
            ],
            [
                'gambar' => 'lapangan-05.jpg',
                'nama_lapangan' => 'Futsal Court B',
                'jenis' => 'Futsal',
                'lokasi' => 'Jl. Pahlawan No. 12, Ciputat, Tangerang Selatan',
                'kondisi' => 'Cukup Baik',
                'deskripsi' => 'Lapangan futsal dengan lantai sintetis hijau. Beberapa garis lapangan sedang dijadwalkan untuk dicat ulang.',
                'fasilitas' => 'Ruang ganti, Toilet, Kantin',
                'harga_sewa' => 160000,
                'jam_operasional' => '08.00 - 24.00',
            ],
            [
                'gambar' => 'lapangan-06.jpg',
                'nama_lapangan' => 'Basket Hall Prime',
                'jenis' => 'Basket',
                'lokasi' => 'Jl. Bintaro Utama Sektor 3, Tangerang Selatan',
                'kondisi' => 'Baik',
                'deskripsi' => 'Lapangan basket indoor berlantai kayu parket dengan ring standar FIBA dan area penonton di dua sisi.',
                'fasilitas' => 'Lantai parket, Tribun, Scoreboard digital, Ruang ganti, AC',
                'harga_sewa' => 350000,
                'jam_operasional' => '07.00 - 22.00',
            ],
            [
                'gambar' => 'lapangan-07.jpg',
                'nama_lapangan' => 'Lapangan Basket Outdoor Pamulang',
                'jenis' => 'Basket',
                'lokasi' => 'Jl. Siliwangi No. 45, Pamulang, Tangerang Selatan',
                'kondisi' => 'Perlu Perbaikan',
                'deskripsi' => 'Lapangan basket outdoor yang ramai di sore hari. Permukaan lantai di beberapa titik mulai retak dan akan segera diperbaiki.',
                'fasilitas' => 'Lampu penerangan, Tempat duduk, Toilet umum',
                'harga_sewa' => 100000,
                'jam_operasional' => '15.00 - 21.00',
            ],
            [
                'gambar' => 'lapangan-08.jpg',
                'nama_lapangan' => 'Voli Indoor Sentosa',
                'jenis' => 'Voli',
                'lokasi' => 'Jl. Ki Hajar Dewantara No. 8, Serpong, Tangerang Selatan',
                'kondisi' => 'Baik',
                'deskripsi' => 'Lapangan voli indoor dengan tiang net adjustable dan lantai sport flooring yang empuk untuk melindungi persendian pemain.',
                'fasilitas' => 'Net standar, Wasit & papan skor, Ruang ganti, Toilet',
                'harga_sewa' => 175000,
                'jam_operasional' => '08.00 - 22.00',
            ],
            [
                'gambar' => 'lapangan-09.jpg',
                'nama_lapangan' => 'Badminton Hall 1',
                'jenis' => 'Badminton',
                'lokasi' => 'Jl. Raya Pondok Cabe No. 33, Pamulang, Tangerang Selatan',
                'kondisi' => 'Baik',
                'deskripsi' => 'Lapangan badminton karpet vinyl dengan pencahayaan anti silau dan sirkulasi udara yang baik.',
                'fasilitas' => 'Karpet vinyl, Lampu anti silau, Penyewaan raket, Kantin',
                'harga_sewa' => 65000,
                'jam_operasional' => '08.00 - 23.00',
            ],
            [
                'gambar' => 'lapangan-10.jpg',
                'nama_lapangan' => 'Badminton Hall 2',
                'jenis' => 'Badminton',
                'lokasi' => 'Jl. Raya Pondok Cabe No. 33, Pamulang, Tangerang Selatan',
                'kondisi' => 'Cukup Baik',
                'deskripsi' => 'Lapangan badminton biru dengan empat court berdampingan, cocok untuk latihan rutin dan turnamen kecil.',
                'fasilitas' => 'Empat court, Tempat duduk, Toilet, Mushola',
                'harga_sewa' => 55000,
                'jam_operasional' => '08.00 - 23.00',
            ],
            [
                'gambar' => 'lapangan-11.jpg',
                'nama_lapangan' => 'Tenis Court Cendana',
                'jenis' => 'Tenis',
                'lokasi' => 'Jl. Cendana Raya No. 5, Bintaro, Tangerang Selatan',
                'kondisi' => 'Baik',
                'deskripsi' => 'Lapangan tenis hard court berstandar turnamen dengan net dan garis yang selalu dirawat secara berkala.',
                'fasilitas' => 'Hard court, Lampu malam, Ruang ganti, Penyewaan raket',
                'harga_sewa' => 120000,
                'jam_operasional' => '06.00 - 21.00',
            ],
            [
                'gambar' => 'lapangan-12.jpg',
                'nama_lapangan' => 'Tenis Court Tanah Liat Bintaro',
                'jenis' => 'Tenis',
                'lokasi' => 'Jl. Bintaro Raya No. 18, Tangerang Selatan',
                'kondisi' => 'Perlu Perbaikan',
                'deskripsi' => 'Lapangan tenis tanah liat dengan karakter pantulan bola yang lambat. Sedang menunggu pelapisan ulang permukaan.',
                'fasilitas' => 'Tempat duduk, Toilet, Area parkir',
                'harga_sewa' => 90000,
                'jam_operasional' => '06.00 - 18.00',
            ],
        ];

        foreach ($data as $item) {
            Lapangan::updateOrCreate(
                ['nama_lapangan' => $item['nama_lapangan']],
                $item
            );
        }
    }
}
