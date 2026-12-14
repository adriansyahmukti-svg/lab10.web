# Lab10Web — Praktikum 12: Integrasi API dan Web Dinamis

Pengembangan lanjutan dari Base Project Praktikum 10 (PHP OOP & Modular) dan Praktikum 11 (Autentikasi & Session) dengan menambahkan **REST API JSON** dan komunikasi **Fetch/AJAX** tanpa reload halaman.

## 1. Struktur Direktori
```text
Lab10Web/
├── api/
│   └── artikel.php          # Endpoint REST API (GET, POST, PUT, PATCH, DELETE)
├── assets/
│   ├── css/style.css        # Styling antarmuka
│   └── js/artikel-api.js    # Client Fetch API (GET, POST, PUT, DELETE)
├── class/
│   ├── Auth.php             # Manajemen session, autentikasi, dan token CSRF
│   ├── Database.php         # Koneksi MySQLi & method publik terenkapsulasi
│   └── Form.php             # Generator form modular
├── module/
│   ├── artikel/
│   │   ├── api-demo.php     # Halaman pemanggil REST API (Fetch)
│   │   ├── index.php        # CRUD klasik daftar artikel
│   │   ├── tambah.php       # CRUD klasik tambah artikel
│   │   ├── ubah.php         # CRUD klasik ubah artikel
│   │   └── hapus.php        # CRUD klasik hapus artikel
│   ├── auth/
│   │   ├── login.php        # Halaman login
│   │   └── logout.php       # Proses logout
│   └── dashboard/
│       └── index.php        # Halaman dashboard utama
├── template/
│   ├── header.php           # Header HTML + meta CSRF token
│   └── footer.php           # Footer HTML
├── .htaccess                # URL Rewriting modular
├── config.php               # Konfigurasi database dan BASE_URL
├── database.sql             # Skema tabel users & artikel beserta data awal
└── index.php                # Front controller & whitelist routing
```

## 2. Cara Menjalankan Aplikasi
1. Ekstrak folder `Lab10Web` ke direktori `htdocs` (XAMPP) atau `www` (Laragon).
2. Jalankan layanan **Apache** dan **MySQL/MariaDB**.
3. Import file `database.sql` ke phpMyAdmin (database `latihan1`).
4. Sesuaikan kredensial database dan `BASE_URL` pada file `config.php` bila diperlukan.
5. Akses aplikasi di browser melalui `http://localhost/Lab10Web/`.
6. Akun default login:
   - **Username:** `admin`
   - **Password:** `admin123`

## 3. Dokumentasi Endpoint REST API
Base Endpoint: `http://localhost/Lab10Web/api/artikel.php`

| Method | Endpoint | Autentikasi & CSRF | Deskripsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/artikel.php` | Tidak perlu | Mengambil seluruh daftar artikel |
| `GET` | `/api/artikel.php?id={id}` | Tidak perlu | Mengambil detail 1 artikel berdasarkan ID |
| `POST` | `/api/artikel.php` | Wajib Login + `X-CSRF-Token` | Menambahkan artikel baru |
| `PUT` | `/api/artikel.php?id={id}` | Wajib Login + `X-CSRF-Token` | Memperbarui seluruh data artikel (`judul` & `isi`) |
| `PATCH` | `/api/artikel.php?id={id}` | Wajib Login + `X-CSRF-Token` | Memperbarui sebagian data artikel |
| `DELETE` | `/api/artikel.php?id={id}` | Wajib Login + `X-CSRF-Token` | Menghapus artikel berdasarkan ID |

### Contoh Request & Response
#### A. GET `/api/artikel.php`
- **Response (`200 OK`):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "judul": "Pengenalan REST API dengan PHP",
      "isi": "REST API memungkinkan pertukaran data dalam format JSON secara terstruktur antara client dan server.",
      "created_at": "2026-12-14 14:00:00",
      "updated_at": "2026-12-14 14:00:00"
    }
  ]
}
```

#### B. POST `/api/artikel.php`
- **Headers:**
  - `Content-Type: application/json`
  - `X-CSRF-Token: <token_dari_meta_tag>`
- **Request Body:**
```json
{
  "judul": "Artikel Baru via Fetch",
  "isi": "Konten dikirim tanpa reload halaman."
}
```
- **Response Sukses (`201 Created`):**
```json
{
  "success": true,
  "message": "Artikel berhasil ditambahkan",
  "id": 3
}
```
- **Response Belum Login (`401 Unauthorized`):**
```json
{
  "success": false,
  "message": "Silakan login terlebih dahulu"
}
```
- **Response Input Kosong (`400 Bad Request`):**
```json
{
  "success": false,
  "message": "Judul dan isi wajib diisi"
}
```

## 4. Fitur Keamanan yang Diterapkan
1. **Enkapsulasi Koneksi Database:** Properti `$conn` pada `Database.php` bersifat `protected`; endpoint memanggil method publik (`getAllArticles`, `createArticle`, `updateArticle`, `deleteArticle`).
2. **Prepared Statement:** Seluruh query berparameter menggunakan `mysqli::prepare()` dan `bind_param()` untuk mencegah SQL Injection.
3. **Autentikasi Session & Proteksi CSRF:** Endpoint tulis (`POST`, `PUT`, `PATCH`, `DELETE`) memeriksa status login `$_SESSION['user']` serta memvalidasi header `X-CSRF-Token`.
4. **Pencegahan XSS:** Rendering di frontend menggunakan `document.createElement()` dan `.textContent` (bukan `innerHTML`).
5. **Safe Error Handling:** Exception dicatat ke `error_log()` server dan mengembalikan pesan umum `500 Internal Server Error` tanpa membocorkan detail database.
