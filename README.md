# HR Admin Panel - Departemen & Karyawan

Aplikasi Admin Panel berbasis **HTML, CSS, PHP Laravel, MySQL, dan Blade** yang memiliki fitur autentikasi (Login/Logout) serta CRUD data berelasi (**Departemen** dan **Karyawan**).

---

## Fitur Utama

1. **Autentikasi Admin**
   - Login & Logout menggunakan Laravel Session Auth.
   - Proteksi route dengan middleware `auth` dan `guest`.
   - Validasi input form dan pesan error yang jelas.
2. **Dashboard Ringkasan**
   - Menampilkan total departemen, total karyawan, jumlah karyawan aktif, serta ringkasan jumlah karyawan di tiap departemen.
3. **CRUD Departemen**
   - Tambah, lihat daftar, ubah, dan hapus data departemen.
   - Menampilkan jumlah karyawan yang berelasi pada setiap departemen.
---

## Akun Login Dummy

gunakan akun berikut untuk login:

- **Email:** `admin@dot.test`
- **Password:** `password123`

---

## Prasyarat Sistem

- PHP `>= 7.2.5` (disarankan PHP 7.2 - 7.4 untuk Laravel 7) dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`
- Composer
- MySQL / MariaDB

---

## Panduan Instalasi (Lokal)

1. **Clone repository**
   ```bash
   git clone <url-repository-anda>
   cd "Tes DOT"
   ```

2. **Install dependency PHP**
   ```bash
   composer install
   ```

3. **Salin file konfigurasi environment**
   ```bash
   cp .env.example .env
   ```
   *(Di Windows PowerShell/CMD gunakan `copy .env.example .env`)*

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Buat database MySQL & sesuaikan `.env`**
   Buat database baru di MySQL dengan nama `tes_dot_admin` (atau sesuai keinginan):
   ```sql
   CREATE DATABASE tes_dot_admin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
   Lalu sesuaikan konfigurasi database di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tes_dot_admin
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Jalankan migrasi dan seeder (Dummy Data)**
   ```bash
   php artisan migrate --seed
   ```

7. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses: `http://127.0.0.1:8000`

---

## Struktur Relasi Database

- **`departments`**
  - `id` (PK)
  - `code` (unique)
  - `name` (unique)
  - `description` (nullable)
- **`employees`**
  - `id` (PK)
  - `department_id` (FK -> `departments.id`, `onDelete('cascade')`)
  - `employee_code` (unique)
  - `name`
  - `email` (unique)
  - `position`
  - `phone` (nullable)
  - `join_date`
  - `status` (`active` / `inactive`)

---

## Menjalankan Pengujian

```bash
php artisan test
```
