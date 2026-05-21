<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
</p>

<h1 align="center">🏫 Sistem Absensi Karyawan UBSI</h1>

<p align="center">
  Sistem absensi digital berbasis QR Code untuk karyawan Universitas Bina Sarana Informatika (UBSI)
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13.x-red?logo=laravel" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.3-blue?logo=php" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-8.0-orange?logo=mysql" alt="MySQL">
  <img src="https://img.shields.io/badge/TailwindCSS-3.x-38bdf8?logo=tailwindcss" alt="Tailwind">
  <img src="https://img.shields.io/badge/License-MIT-green" alt="License">
</p>

---

## 📋 Tentang Project

Sistem Absensi Karyawan UBSI adalah aplikasi web yang memungkinkan karyawan melakukan absensi harian secara digital menggunakan QR Code. Admin dapat mengelola data karyawan, membuat QR Code harian, dan memantau laporan absensi secara real-time.

### 🎯 Tujuan

- Menggantikan sistem absensi manual yang tidak efisien
- Memastikan validitas absensi melalui token QR yang unik dan expired harian
- Mempermudah admin dalam memantau kehadiran karyawan
- Memberikan transparansi kepada karyawan atas riwayat absensi mereka

---

## ✨ Fitur Utama

### 👑 Admin
- Login dashboard admin
- Full CRUD data karyawan
- CRUD & filter laporan absensi
- Generate QR Code absensi harian dengan token unik
- QR Code otomatis expired setiap akhir hari
- Monitoring kehadiran real-time

### 👤 Karyawan
- Login menggunakan username
- Scan QR Code untuk absen via URL `/absen/{token}`
- Validasi token (valid / expired / sudah absen)
- Deteksi keterlambatan otomatis (batas jam 08:00)
- Lihat status absensi hari ini
- Lihat riwayat absensi pribadi

---

## 🛠️ Tech Stack

| Teknologi | Versi | Kegunaan |
|---|---|---|
| **Laravel** | 13.x | PHP Framework utama |
| **Laravel Breeze** | - | Scaffolding autentikasi (dimodifikasi untuk username) |
| **PHP** | 8.3 | Server-side language |
| **MySQL** | 8.0 | Database relasional |
| **Tailwind CSS** | 3.x | Styling UI |
| **Vite** | 8.x | Asset bundler |
| **simplesoftwareio/simple-qrcode** | - | Generate QR Code SVG |
| **endroid/qr-code** | - | Library QR Code tambahan |
| **spatie/laravel-responsecache** | - | Response caching |

---

## 🗄️ Skema Database

```
┌─────────────────────────────────────────────────────────────────┐
│                         SKEMA DATABASE                          │
└─────────────────────────────────────────────────────────────────┘

┌──────────────────┐         ┌──────────────────────┐
│      users       │         │      karyawans        │
├──────────────────┤         ├──────────────────────┤
│ id (PK)          │◄────────│ id (PK)              │
│ name             │  1   1  │ user_id (FK)         │
│ username (unique)│         │ nip (unique)         │
│ password         │         │ nama                 │
│ role (enum)      │         │ jabatan              │
│   - admin        │         │ departemen           │
│   - karyawan     │         │ no_telp              │
│ remember_token   │         │ status (enum)        │
│ created_at       │         │   - aktif            │
│ updated_at       │         │   - nonaktif         │
└──────────────────┘         │ created_at           │
         │                   │ updated_at           │
         │                   └──────────────────────┘
         │ 1
         │
         │ N
┌──────────────────┐         ┌──────────────────────┐
│     absensis     │         │      qr_tokens        │
├──────────────────┤         ├──────────────────────┤
│ id (PK)          │         │ id (PK)              │
│ user_id (FK)     │         │ token (unique/UUID)  │
│ qr_token_id      │────────►│ tanggal              │
│ tanggal          │  N   1  │ expired_at           │
│ check_in         │         │ is_active (boolean)  │
│ status (enum)    │         │ created_at           │
│   - hadir        │         │ updated_at           │
│   - terlambat    │         └──────────────────────┘
│ created_at       │
│ updated_at       │
│                  │
│ UNIQUE:          │
│ (user_id,tanggal)│
└──────────────────┘

Relasi:
  users       1 ──► 1  karyawans     (satu user punya satu profil karyawan)
  users       1 ──► N  absensis      (satu user punya banyak absensi)
  qr_tokens   1 ──► N  absensis      (satu token dipakai banyak karyawan)
```

---

## 🔄 Flowchart Sistem

```
                        ┌─────────────┐
                        │    START    │
                        └──────┬──────┘
                               │
                        ┌──────▼──────┐
                        │    LOGIN    │
                        │  (username) │
                        └──────┬──────┘
                               │
                    ┌──────────▼──────────┐
                    │   Cek Role User     │
                    └──────────┬──────────┘
                               │
              ┌────────────────┴────────────────┐
              │                                 │
       ┌──────▼──────┐                   ┌──────▼──────┐
       │    ADMIN    │                   │  KARYAWAN   │
       └──────┬──────┘                   └──────┬──────┘
              │                                 │
    ┌─────────▼──────────┐            ┌─────────▼──────────┐
    │  /admin/dashboard  │            │ /karyawan/dashboard │
    └─────────┬──────────┘            └─────────┬──────────┘
              │                                 │
    ┌─────────▼──────────┐            ┌─────────▼──────────┐
    │  Generate QR Code  │            │    Scan QR Code     │
    │  token = UUID      │            │  akses /absen/{tok} │
    │  expired = 23:59   │            └─────────┬──────────┘
    │  simpan qr_tokens  │                      │
    └─────────┬──────────┘           ┌──────────▼──────────┐
              │                      │   Token ada di DB?   │
    ┌─────────▼──────────┐           └──────────┬──────────┘
    │  Tampilkan QR Code │                       │
    │  di layar / print  │          ┌────────────┴────────────┐
    └─────────┬──────────┘          │ TIDAK                   │ YA
              │                     │                          │
    ┌─────────▼──────────┐  ┌───────▼────────┐  ┌────────────▼────────┐
    │  Monitor Absensi   │  │ Token INVALID  │  │  Token Expired?     │
    │  - filter tanggal  │  │ Tampilkan pesan│  └────────────┬────────┘
    │  - filter status   │  └────────────────┘               │
    │  - edit/hapus      │                       ┌───────────┴──────────┐
    └────────────────────┘                       │ YA                   │ TIDAK
                                                 │                      │
                                        ┌────────▼───────┐  ┌──────────▼──────────┐
                                        │ Token EXPIRED  │  │  Sudah Absen Hari   │
                                        │ Tampilkan pesan│  │  Ini?               │
                                        └────────────────┘  └──────────┬──────────┘
                                                                        │
                                                           ┌────────────┴────────────┐
                                                           │ YA                      │ TIDAK
                                                           │                         │
                                                  ┌────────▼───────┐  ┌─────────────▼────────┐
                                                  │ SUDAH ABSEN    │  │  Cek Jam Masuk        │
                                                  │ Tampilkan pesan│  │  > 08:00 → terlambat  │
                                                  └────────────────┘  │  ≤ 08:00 → hadir      │
                                                                       └─────────────┬────────┘
                                                                                     │
                                                                       ┌─────────────▼────────┐
                                                                       │  Simpan ke absensis   │
                                                                       │  - user_id            │
                                                                       │  - qr_token_id        │
                                                                       │  - tanggal            │
                                                                       │  - check_in           │
                                                                       │  - status             │
                                                                       └─────────────┬────────┘
                                                                                     │
                                                                       ┌─────────────▼────────┐
                                                                       │   ABSEN BERHASIL ✅   │
                                                                       └──────────────────────┘
```

---

## 📁 Struktur Folder

```
absensi-ubsi/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   └── AuthController.php          # Login & logout
│   │   │   ├── Admin/
│   │   │   │   ├── DashboardController.php     # Dashboard admin
│   │   │   │   ├── KaryawanController.php      # CRUD karyawan
│   │   │   │   ├── AbsensiController.php       # CRUD & laporan
│   │   │   │   └── QrCodeController.php        # Generate QR
│   │   │   └── Karyawan/
│   │   │       ├── DashboardController.php     # Dashboard karyawan
│   │   │       └── AbsensiController.php       # Scan & riwayat
│   │   ├── Middleware/
│   │   │   └── RoleMiddleware.php              # Proteksi role
│   │   └── Requests/
│   │       ├── LoginRequest.php
│   │       ├── KaryawanRequest.php
│   │       └── AbsensiRequest.php
│   └── Models/
│       ├── User.php
│       ├── Karyawan.php
│       ├── Absensi.php
│       └── QrToken.php
├── database/
│   ├── migrations/
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/views/
│   ├── auth/login.blade.php
│   ├── admin/
│   │   ├── dashboard.blade.php
│   │   ├── karyawan/
│   │   ├── absensi/
│   │   └── qrcode/
│   └── karyawan/
│       ├── dashboard.blade.php
│       ├── absen.blade.php
│       └── riwayat.blade.php
├── routes/
│   ├── web.php
│   └── auth.php
└── bootstrap/
    └── app.php
```

---

## 🚀 Cara Install (Git Clone)

### 1. Clone Repository

```bash
git clone https://github.com/jojohyperbackend-hub/absensi-ubsi.git
cd absensi-ubsi
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi `.env`

```env
APP_NAME="Absensi UBSI"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=absensi_ubsi
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
```

### 5. Buat Database

```bash
mysql -u root -p -e "CREATE DATABASE absensi_ubsi;"
```

### 6. Jalankan Migration & Seeder

```bash
php artisan session:table
php artisan migrate:fresh --seed
```

### 7. Jalankan Aplikasi

```bash
# Terminal 1
npm run dev

# Terminal 2
php artisan serve
```

Buka browser: **http://localhost:8000**

---

### 🌐 Akses dari HP (Jaringan Lokal)

```bash
# Cari IP komputer kamu
ipconfig   # Windows
ifconfig   # Mac/Linux

# Jalankan dengan host terbuka
php artisan serve --host=0.0.0.0 --port=8000
```

Update `.env`:
```env
APP_URL=http://192.168.x.x:8000
```

Buka di HP: **http://192.168.x.x:8000**

---

## 👤 Akun Default (Seeder)

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| Karyawan | `budi` | `budi123` |
| Karyawan | `siti` | `siti123` |

---

## 🔐 Role & Akses

| Route | Middleware | Akses |
|---|---|---|
| `/login` | guest | Semua |
| `/admin/*` | auth, role:admin | Admin only |
| `/karyawan/*` | auth, role:karyawan | Karyawan only |
| `/absen/{token}` | auth, role:karyawan | Karyawan only |

---

## 📌 Step-by-Step Logic Sistem

```
Step 1: Admin login → redirect /admin/dashboard
Step 2: Admin buka /admin/qrcode → klik Generate QR Code
Step 3: Sistem buat token UUID baru di tabel qr_tokens
        expired_at = hari ini jam 23:59:59
Step 4: QR Code ditampilkan berisi URL /absen/{token}
Step 5: Admin tampilkan QR Code ke karyawan (layar/print)
Step 6: Karyawan login di HP → /login
Step 7: Karyawan scan QR Code menggunakan kamera HP
Step 8: HP membuka URL /absen/{token}
Step 9: Sistem validasi token:
        - Tidak ada di DB    → tampilkan "Token Invalid"
        - is_active = false  → tampilkan "Token Expired"
        - expired_at < now() → tampilkan "Token Expired"
        - Sudah absen hari ini → tampilkan "Sudah Absen"
Step 10: Jika valid → cek jam sekarang
         - Jam ≤ 08:00 → status = hadir
         - Jam > 08:00 → status = terlambat
Step 11: Simpan record ke tabel absensis
Step 12: Tampilkan halaman sukses + jam check_in
Step 13: Admin pantau laporan di /admin/absensi
```

---

## 📄 License

Project ini dibuat untuk keperluan akademik **Universitas Bina Sarana Informatika (UBSI)**.  
Laravel framework dilisensikan di bawah [MIT License](https://opensource.org/licenses/MIT).
