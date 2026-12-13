# Arena Maroon - UAS Rekayasa Web (Laravel)

Aplikasi web **Data Lapangan Olahraga** (NIM berakhiran 9) dengan tema dark + maroon.
Dibuat dengan Laravel 13 (syarat soal: Laravel 12 ke atas), Bootstrap 5, jQuery, dan DataTables.
Tidak memakai Filament, Livewire, Jetstream, Breeze, Nova, atau Voyager.

## Fitur

**Halaman publik (tanpa login)**
- Beranda, Daftar Lapangan (cari + filter jenis/kondisi + pagination), Detail Lapangan, Tentang, Kontak
- Navbar berpindah halaman (multi-page), responsif di HP

**Halaman admin (wajib login)**
- Login memakai kolom `username` dan `password` pada tabel `users`
- Dashboard ringkasan data
- CRUD lengkap Data Lapangan (index, create, show, store, edit, update, destroy) dengan DataTables
- Validasi input (pesan error Bahasa Indonesia) dan upload gambar
- Export laporan PDF (DomPDF)

## Kolom wajib (digit NIM 9: Data Lapangan Olahraga)
`id_lapangan`, `gambar`, `nama_lapangan`, `jenis`, `lokasi`, `kondisi`
Kolom pendukung: `deskripsi`, `fasilitas`, `harga_sewa`, `jam_operasional`

## Cara menjalankan (Laragon)
1. Ganti nama folder ini menjadi `crud_uas_NIM` (contoh `crud_uas_2210510009`) lalu taruh di `C:\laragon\www\`.
2. Buka Terminal Laragon di folder project, jalankan `composer install`.
3. Salin `.env.example` menjadi `.env`.
4. Buat database MySQL di phpMyAdmin bernama `db_uas_NIM`, lalu samakan `DB_DATABASE` di `.env`.
5. Jalankan:
   ```
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
6. Buka http://127.0.0.1:8000

## Akun login admin
- Username: `admin`
- Password: `admin123`

## Struktur penting
- `app/Models/Lapangan.php` - model
- `app/Http/Controllers/Admin/LapanganController.php` - CRUD + export PDF
- `app/Http/Controllers/Frontend/*` - halaman publik
- `app/Http/Requests/LapanganRequest.php` - validasi
- `database/migrations/*_create_lapangan_table.php`, `database/seeders/*`
- `resources/views/{frontend,admin,auth,layouts}` - tampilan Blade
- `public/assets`, `public/vendor` - CSS/JS lokal (tidak perlu internet atau npm)
- `public/uploads` - gambar lapangan

## Checklist pengumpulan (sesuai ketentuan dosen)
1. Satu file PDF: nama, NIM, kelas, judul project, link GitHub (PUBLIC), link deploy, dan screenshot setiap halaman.
2. Cantumkan username + password login di PDF atau halaman login (sudah tampil di halaman login).
3. Kirim ke afif@unpam.ac.id, subject `UAS Rekayasa Web - Kode Kelas`, nama file `UAS_RekayasaWeb_NIM_Nama.pdf`.
