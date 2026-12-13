# EventHub

EventHub adalah website pusat informasi kegiatan dan peluang mahasiswa Telkom University: event, lomba, beasiswa, dan magang. Penyelenggara mengajukan kegiatan, admin meninjau, mahasiswa mendaftar, lalu peserta memberi penilaian setelah kegiatan selesai.

Tugas besar mata kuliah Pemrograman Web, Program Studi S1 Teknologi Informasi.

| Anggota | NIM |
| --- | --- |
| Muhammad Arsyad Gunawan | 103032400154 |
| Aldi Ahidin | 103032400139 |

## Fitur

- Beranda dengan pencarian, kategori, kegiatan yang segera ditutup, dan kegiatan yang baru selesai
- Halaman jelajahi untuk mencari kegiatan per kategori
- Detail kegiatan dengan peta lokasi, batas pendaftaran, dan pendaftaran tanpa memuat ulang halaman
- Pengajuan kegiatan oleh penyelenggara, lengkap dengan poster dan dokumen pendukung
- Panel admin untuk menerima atau menolak pengajuan beserta alasannya
- Penilaian 1 sampai 5 bintang dengan saran dan kritik, hanya untuk peserta terdaftar
- Skor kegiatan dan reputasi penyelenggara
- Tampilan yang menyesuaikan layar HP

## Teknologi

Laravel 12, PHP 8.2, MySQL (XAMPP), Blade, Tailwind CSS, Lucide, dan Leaflet. Library tampilan dimuat lewat CDN.

## Menjalankan di komputer lokal

1. Clone repo ini ke `C:\xampp\htdocs\eventhub`, lalu nyalakan Apache dan MySQL di XAMPP.
2. Buat database kosong `db_eventhub` di phpMyAdmin.
3. Jalankan perintah berikut di folder proyek:

```bat
composer install
copy .env.example .env
php artisan key:generate
```

4. Isi koneksi database di `.env` (`DB_DATABASE=db_eventhub`, `DB_PORT=3306`).
5. Buat tabel, akun uji, dan data dummy:

```bash
php artisan migrate --seed
php artisan db:seed --class=DataDummySeeder
php artisan storage:link
php artisan serve
```

6. Buka http://127.0.0.1:8000.

Data dari versi PHP native lama dapat dipindahkan dengan `php artisan import:data-lama --db --uploads`.

## Akun uji

| Peran | Email | Password |
| --- | --- | --- |
| Admin | admin@eventhub.test | password |
| Mahasiswa | user@eventhub.test | password |

Akun ini hanya untuk pengujian di komputer lokal.
