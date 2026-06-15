# Sistem Penilaian 360 Core Values AKHLAK PT Energi Nusantara

Aplikasi web PHP Native + MySQL + Bootstrap 5 untuk penilaian 360 derajat berdasarkan Core Values AKHLAK.

## Teknologi

- PHP Native dengan session login.
- MySQL dengan koneksi PDO.
- Bootstrap 5, Bootstrap Icons, dan Chart.js via CDN.
- Password menggunakan `password_hash` dan `password_verify`.
- Role aplikasi hanya `HR` dan `KARYAWAN`.
- `ATASAN`, `PEER`, `BAWAHAN`, dan `SELF` adalah jenis penilai pada tabel `rater_assignments`, bukan role user.

## Instalasi di XAMPP atau Laragon

1. Salin folder project ini ke document root, misalnya:
   - XAMPP: `htdocs/PHP-PENILAIAN360`
   - Laragon: `www/PHP-PENILAIAN360`
2. Buat/import database melalui phpMyAdmin atau MySQL client:
   - Import file `database/penilaian_360_akhlak.sql`
   - File SQL sudah membuat database `penilaian_360_akhlak` dan data seeder.
3. Sesuaikan koneksi bila perlu di `config/database.php`.
   Default:
   - host: `localhost`
   - database: `penilaian_360_akhlak`
   - user: `root`
   - password: kosong
4. Jalankan di browser:
   `http://localhost/PHP-PENILAIAN360/login.php`

## Akun Demo

Semua akun demo memakai password: `password`

- HR: `hr@energinusantara.test`
- Karyawan: `andi@energinusantara.test`
- Karyawan: `budi@energinusantara.test`
- Karyawan: `citra@energinusantara.test`
- Karyawan: `dewi@energinusantara.test`
- Karyawan: `eko@energinusantara.test`

## Alur Penggunaan

1. Login sebagai HR.
2. Kelola master data: karyawan, divisi, jabatan, periode, nilai AKHLAK, dan kuesioner.
3. Buat mapping penilai di menu Mapping Penilai.
4. Login sebagai karyawan yang ditugaskan.
5. Buka Tugas Penilaian, isi skor 1-5, lalu Simpan Draft atau Submit Final.
6. Penilaian yang sudah `SUBMITTED` tidak bisa diedit lagi.
7. Login kembali sebagai HR, buka Laporan, lalu klik Generate/Recalculate Hasil.
8. HR dapat export CSV atau print laporan.

## Rumus

Bobot penilaian:

- ATASAN: 40%
- PEER: 20%
- BAWAHAN: 30%
- SELF: 10%

Rumus:

```text
final_score = (atasan * 0.40) + (peer * 0.20) + (bawahan * 0.30) + (self * 0.10)
idp_score = final_score * 0.60
talent_mapping_score = final_score * 0.40
```

Kategori:

- 4.21-5.00: Sangat Baik
- 3.41-4.20: Baik
- 2.61-3.40: Cukup
- 1.81-2.60: Kurang
- 1.00-1.80: Sangat Kurang

## Catatan Akses

- User yang belum login akan diarahkan ke `login.php`.
- HR hanya bisa membuka halaman HR.
- Karyawan hanya bisa membuka halaman karyawan.
- Karyawan hanya bisa mengisi assignment miliknya sendiri.
- Assignment dengan status `SUBMITTED` tidak bisa diedit.

