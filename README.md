# REST API Wilayah — City & District

## Identitas Mahasiswa

- **Nama:** Fery Wahyu Wiranata
- **NIM:** 24010110105
- **Mata Kuliah:** Pemrograman Web Service

## Deskripsi Project

Project ini merupakan implementasi REST API pengelolaan data wilayah menggunakan Laravel 13 dan MySQL. API menyediakan pengelolaan data Province, City, dan District dengan relasi antarwilayah.

## Hasil Perhitungan Provinsi (Bagian A)

Berdasarkan NIM **24010110105**, dua digit terakhir NIM adalah **05**.

Perhitungan nomor provinsi:

- Dua digit terakhir NIM: 05
- Nilai perhitungan: 5 mod 38 = 5
- Nomor provinsi: 5 + 1 = **6**
- Provinsi nomor 6: **Sumatera Selatan**
- Kode Provinsi: **SUMSEL**

Data City dan District pada project ini mengacu pada provinsi Sumatera Selatan.

## Daftar Endpoint API

Base URL: `http://127.0.0.1:8000/api`

### Province

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/provinces` | Menampilkan seluruh provinsi |
| GET | `/provinces/{id}` | Menampilkan detail provinsi |
| POST | `/provinces` | Menambahkan provinsi |
| PUT/PATCH | `/provinces/{id}` | Memperbarui provinsi |
| DELETE | `/provinces/{id}` | Menghapus provinsi |

### City

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/cities` | Menampilkan seluruh kota |
| GET | `/provinces/{id}/cities` | Menampilkan kota berdasarkan provinsi |
| GET | `/cities/{id}` | Menampilkan detail kota |
| POST | `/cities` | Menambahkan kota |
| PUT/PATCH | `/cities/{id}` | Memperbarui kota |
| DELETE | `/cities/{id}` | Menghapus kota |

### District

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/districts` | Menampilkan seluruh kecamatan |
| GET | `/cities/{id}/districts` | Menampilkan kecamatan berdasarkan kota |
| GET | `/districts/{id}` | Menampilkan detail kecamatan |
| POST | `/districts` | Menambahkan kecamatan |
| PUT/PATCH | `/districts/{id}` | Memperbarui kecamatan |
| DELETE | `/districts/{id}` | Menghapus kecamatan |

## Menjalankan Project

1. Clone repository.
2. Jalankan `composer install`.
3. Salin `.env.example` menjadi `.env`.
4. Sesuaikan konfigurasi database pada `.env`.
5. Jalankan `php artisan key:generate`.
6. Jalankan migrasi dan seeder dengan `php artisan migrate --seed`.
7. Jalankan server menggunakan `php artisan serve`.

## Teknologi

- PHP 8.5
- Laravel 13
- MySQL
- REST API
- Postman
