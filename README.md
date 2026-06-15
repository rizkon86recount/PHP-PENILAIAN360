# Sistem Penilaian 360 Core Values AKHLAK

Aplikasi web PHP Native untuk penilaian 360 derajat berbasis Core Values AKHLAK PT Energi Nusantara. Aplikasi mendukung dua role utama, yaitu `HR` dan `KARYAWAN`, dengan workflow mulai dari pengelolaan master data, mapping penilai, pengisian penilaian, sampai generate laporan hasil.

## Fitur Utama

- Login berbasis session dengan password hash (`password_hash` / `password_verify`).
- Hak akses role `HR` dan `KARYAWAN`.
- Dashboard HR dengan ringkasan karyawan, periode aktif, assignment, submitted, dan grafik Chart.js.
- CRUD master data HR:
  - Karyawan
  - Divisi
  - Jabatan
  - Periode penilaian
  - Nilai AKHLAK
  - Kuesioner
  - Mapping penilai
- Jenis penilai 360 derajat: `ATASAN`, `PEER`, `BAWAHAN`, dan `SELF`.
- Form penilaian karyawan dengan skor 1-5 dan catatan opsional.
- Simpan penilaian sebagai `DRAFT` atau kirim sebagai `SUBMITTED`.
- Penilaian yang sudah `SUBMITTED` tidak bisa diedit lagi.
- Generate/recalculate hasil penilaian.
- Laporan HR dengan filter periode, export CSV, dan print.
- Halaman karyawan untuk melihat tugas penilaian, riwayat, dan hasil pribadi.

## Teknologi

- PHP 8.2 Native
- MySQL / MariaDB
- PDO MySQL
- Bootstrap 5
- Bootstrap Icons
- Chart.js
- Docker + Apache, opsional
- CDN jsDelivr untuk Bootstrap, Bootstrap Icons, dan Chart.js

## Struktur Folder

```text
.
|-- assets/
|   |-- css/style.css
|   `-- js/app.js
|-- config/
|   `-- database.php
|-- database/
|   `-- penilaian_360_akhlak.sql
|-- includes/
|   |-- auth.php
|   |-- footer.php
|   |-- functions.php
|   |-- header.php
|   `-- sidebar.php
|-- pages/
|   |-- hr/
|   `-- karyawan/
|-- Dockerfile
|-- docker-compose.yml
|-- index.php
|-- login.php
|-- logout.php
`-- README.md
```

## Konfigurasi Database Saat Ini

Koneksi database ada di `config/database.php`.

```php
$dbHost = 'host.docker.internal';
$dbName = 'PHP_PENILAIAN360';
$dbUser = 'root';
$dbPass = 'root123';
```

Catatan penting:

- File SQL `database/penilaian_360_akhlak.sql` membuat database bernama `penilaian_360_akhlak`.
- Konfigurasi aplikasi saat ini mengarah ke database `PHP_PENILAIAN360`.
- Agar aplikasi berjalan, pastikan salah satu kondisi berikut terpenuhi:
  - Import SQL apa adanya lalu ubah `$dbName` di `config/database.php` menjadi `penilaian_360_akhlak`, atau
  - Tetap gunakan `$dbName = 'PHP_PENILAIAN360'` dan sesuaikan bagian `CREATE DATABASE` serta `USE` pada file SQL sebelum import.

## Menjalankan dengan Docker

Mode Docker hanya menjalankan service PHP + Apache. Database MySQL tetap memakai database di host/local machine.

1. Pastikan MySQL/MariaDB di host sudah berjalan.
2. Tentukan nama database yang akan dipakai:
   - Gunakan `penilaian_360_akhlak` jika import file SQL apa adanya, lalu ubah `$dbName` di `config/database.php`.
   - Gunakan `PHP_PENILAIAN360` jika ingin mengikuti config saat ini, lalu sesuaikan `CREATE DATABASE` dan `USE` di file SQL sebelum import.
3. Import file SQL ke MySQL/MariaDB:

   ```bash
   database/penilaian_360_akhlak.sql
   ```

4. Jalankan container:

   ```bash
   docker compose up -d --build
   ```

5. Buka aplikasi:

   ```text
   http://localhost:8080/login.php
   ```

## Menjalankan dengan XAMPP atau Laragon

1. Salin folder project ke document root:
   - XAMPP: `htdocs/PHP-PENILAIAN360`
   - Laragon: `www/PHP-PENILAIAN360`
2. Import file `database/penilaian_360_akhlak.sql` melalui phpMyAdmin atau MySQL client.
3. Sesuaikan `config/database.php`, contoh untuk XAMPP/Laragon default:

   ```php
   $dbHost = 'localhost';
   $dbName = 'penilaian_360_akhlak';
   $dbUser = 'root';
   $dbPass = '';
   ```

4. Buka aplikasi:

   ```text
   http://localhost/PHP-PENILAIAN360/login.php
   ```

## Akun Demo

Semua akun demo memakai password:

```text
password
```

| Role | Nama | Email |
| --- | --- | --- |
| HR | HR Energi Nusantara | `hr@energinusantara.test` |
| KARYAWAN | Andi Pratama | `andi@energinusantara.test` |
| KARYAWAN | Budi Santoso | `budi@energinusantara.test` |
| KARYAWAN | Citra Lestari | `citra@energinusantara.test` |
| KARYAWAN | Dewi Anggraini | `dewi@energinusantara.test` |
| KARYAWAN | Eko Saputra | `eko@energinusantara.test` |

## Alur Penggunaan

1. Login sebagai HR.
2. Kelola master data: karyawan, divisi, jabatan, periode, nilai AKHLAK, dan kuesioner.
3. Buat mapping penilai di menu Mapping Penilai.
4. Login sebagai karyawan yang ditugaskan sebagai penilai.
5. Buka Tugas Penilaian.
6. Isi skor 1-5 untuk setiap pertanyaan dan tambahkan catatan bila diperlukan.
7. Klik Simpan Draft bila penilaian belum final.
8. Klik Submit Final untuk mengirim penilaian.
9. Login kembali sebagai HR.
10. Buka Laporan dan klik Generate/Recalculate Hasil.
11. HR dapat melihat hasil, memfilter periode, export CSV, atau print laporan.

## Rumus Penilaian

Bobot penilaian:

| Jenis Penilai | Bobot |
| --- | ---: |
| ATASAN | 40% |
| PEER | 20% |
| BAWAHAN | 30% |
| SELF | 10% |

Rumus:

```text
final_score = (atasan * 0.40) + (peer * 0.20) + (bawahan * 0.30) + (self * 0.10)
idp_score = final_score * 0.60
talent_mapping_score = final_score * 0.40
```

Kategori:

| Rentang Skor | Kategori |
| --- | --- |
| 4.21 - 5.00 | Sangat Baik |
| 3.41 - 4.20 | Baik |
| 2.61 - 3.40 | Cukup |
| 1.81 - 2.60 | Kurang |
| 1.00 - 1.80 | Sangat Kurang |
| 0 atau belum ada nilai | Belum Dinilai |

## Aturan Akses

- User yang belum login diarahkan ke `login.php`.
- HR diarahkan ke dashboard HR.
- Karyawan diarahkan ke dashboard karyawan.
- HR dapat membuka halaman HR dan, bila memiliki `employee_id`, juga dapat membuka halaman tugas/hasil karyawan miliknya.
- Karyawan hanya dapat membuka halaman karyawan.
- Karyawan hanya dapat mengisi assignment yang memang ditugaskan kepadanya.
- Assignment dengan status `SUBMITTED` tidak bisa diedit atau dihapus melalui halaman mapping.
- Form penilaian hanya menerima skor 1 sampai 5.

## Catatan Seeder

Seeder awal berisi:

- 4 divisi.
- 4 jabatan.
- 1 periode aktif: `Semester 1 2026`.
- 6 nilai AKHLAK.
- 18 pertanyaan kuesioner.
- 1 akun HR dan 5 akun karyawan.
- Beberapa assignment demo, termasuk data submitted untuk contoh hasil laporan.
