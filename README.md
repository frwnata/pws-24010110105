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
6. Jalankan `php artisan jwt:secret` untuk membuat JWT secret.
7. Jalankan migrasi dan seeder dengan `php artisan migrate --seed`.
8. Jalankan server menggunakan `php artisan serve`.

## Teknologi

- PHP 8.5
- Laravel 13
- MySQL
- REST API
- Postman

## Tugas 3 – Mengamankan API Wilayah dengan JWT dan Hak Akses

### 1. Authentication menggunakan JWT

API wilayah diamankan menggunakan JSON Web Token (JWT). Pengguna harus melakukan login untuk mendapatkan token sebelum mengakses endpoint yang membutuhkan autentikasi.

Endpoint authentication:

| Method | Endpoint | Fungsi |
|---|---|---|
| POST | `/api/login` | Login dan mendapatkan token |
| GET | `/api/me` | Melihat informasi pengguna |
| POST | `/api/refresh` | Memperbarui token |
| POST | `/api/logout` | Logout |

### 2. Akun Pengujian

Berikut akun yang disediakan melalui `UserSeeder`:

| Role | Email | Password |
|---|---|---|
| Admin | admin@example.com | admin123 |
| Operator | operator@example.com | operator123 |
| User | user@example.com | user123 |

### 3. Hak Akses Berdasarkan Role

| Hak Akses | Admin | Operator | User |
|---|:---:|:---:|:---:|
| Melihat Province, City, District | ✓ | ✓ | ✓ |
| Mengelola Province | ✓ | ✗ | ✗ |
| Mengelola City dan District | ✓ | ✓ | ✗ |
| Restore City dan District | ✓ | ✗ | ✗ |

### 4. Endpoint Restore

Restore digunakan untuk mengembalikan data City atau District yang sebelumnya dihapus menggunakan soft delete.

| Method | Endpoint | Hak Akses |
|---|---|---|
| POST | `/api/cities/{id}/restore` | Admin |
| POST | `/api/districts/{id}/restore` | Admin |

### 5. Hasil Pengujian

Pengujian dilakukan menggunakan Postman dengan hasil:

- Request tanpa token menghasilkan **401 Unauthorized**.
- User dapat melihat data wilayah dengan **200 OK**.
- User tidak dapat mengelola City dan District (**403 Forbidden**).
- Operator dapat mengelola City dan District.
- Operator tidak dapat mengelola Province (**403 Forbidden**).
- Operator tidak dapat melakukan restore (**403 Forbidden**).
- Admin berhasil melakukan restore data (**200 OK**).
- Restore data yang sudah aktif menghasilkan **404 Not Found**.
- Restore City ketika Province induknya dihapus menghasilkan **409 Conflict**.
- Restore District ketika City induknya dihapus menghasilkan **409 Conflict**.

### 6. Contoh Respons Restore Berhasil (200 OK)

Request:

`POST /api/districts/11/restore`

Response:

```json
{
  "data": {
    "id": 11,
    "city_id": 6,
    "code": "16.99.01",
    "name": "Kecamatan Percobaan",
    "city": {
      "id": 6,
      "province_id": 6,
      "code": "16.99",
      "name": "Kota Percobaan",
      "created_at": "2026-12-21T05:12:48.000000Z",
      "updated_at": "2026-12-21T05:22:37.000000Z"
    },
    "created_at": "2026-12-21T05:24:35.000000Z",
    "updated_at": "2026-12-21T05:27:21.000000Z"
  }
}
```

### 7. Contoh Respons Restore Ditolak (409 Conflict)

Request:

`POST /api/cities/7/restore`

Response:

```json
{
  "message": "Province is deleted."
}
```

### 8. Kesimpulan

Implementasi Tugas 3 telah mencakup autentikasi JWT, pembagian hak akses berdasarkan role admin, operator, dan user, serta fitur restore City dan District dengan validasi kondisi data induk.

Seluruh pengujian dilakukan untuk memastikan endpoint terlindungi dan menghasilkan status HTTP sesuai ketentuan tugas.