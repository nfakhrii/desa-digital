# 🏡 Sistem Informasi Desa Digital

Prototype **Sistem Informasi Desa Digital** berbasis web yang dikembangkan menggunakan **Laravel + Blade + Tailwind CSS**.

Project ini dibuat untuk mendukung program **Digitalisasi Desa Kabupaten Katingan**, dengan fokus pada pengelolaan data kependudukan, pelayanan publik, dan potensi desa.

---

## 🎯 Tujuan Project

-   Digitalisasi layanan administrasi desa
-   Transparansi pelayanan publik
-   Kemudahan warga dalam mengajukan dan memantau surat
-   Pengelolaan profil dan potensi desa secara terpusat

---

## 🚀 Fitur Utama

### 1️⃣ Landing Page (Public)

-   Informasi umum Sistem Informasi Desa
-   Profil Desa
-   Potensi Wisata & UMKM
-   Galeri Foto Desa
-   Akses Login & Ajukan Surat

### 2️⃣ Autentikasi

-   Register akun warga
-   Login multi-role

    -   Warga
    -   Kepala Desa
    -   Sekretaris
    -   Kaur

### 3️⃣ Dashboard Admin Desa

-   Overview statistik penduduk
-   Manajemen data warga (CRUD)
-   Manajemen surat masuk
-   Update status surat
-   Manajemen profil desa
-   Manajemen galeri desa

### 4️⃣ Dashboard Warga

-   Ajukan surat online
-   Tracking status pengajuan
-   Download surat (PDF/printable)

---

## 🧩 Teknologi yang Digunakan

-   **Backend**: Laravel
-   **Frontend**: Blade Template + Tailwind CSS
-   **Database**: MySQL
-   **Build Tool**: Vite
-   **Authentication**: Laravel Auth (custom)

---

## 📦 Instalasi Project (Local)

### 1️⃣ Clone Repository

```bash
git clone https://github.com/USERNAME/desa-digital.git
cd desa-digital
```

### 2️⃣ Install Dependency PHP

```bash
composer install
```

### 3️⃣ Copy Environment

```bash
cp .env.example .env
```

### 4️⃣ Generate App Key

```bash
php artisan key:generate
```

### 5️⃣ Setup Database

-   Buat database MySQL
-   Sesuaikan konfigurasi di `.env`

```env
DB_DATABASE=desa_digital
DB_USERNAME=root
DB_PASSWORD=
```

### 6️⃣ Migrasi Database

```bash
php artisan migrate
```

### 7️⃣ Install Dependency Frontend

```bash
npm install
```

### 8️⃣ Jalankan Development Server

```bash
php artisan serve
npm run dev
```

Akses aplikasi di:

```
http://127.0.0.1:8000
```

---

## 🏗️ Build Asset (Production)

```bash
npm run build
```

Digunakan saat aplikasi akan di-deploy ke server / hosting.

---

## 🔐 Role & Akses

| Role        | Akses                   |
| ----------- | ----------------------- |
| Warga       | Ajukan & tracking surat |
| Kepala Desa | Full admin              |
| Sekretaris  | Admin surat & data      |
| Kaur        | Admin data tertentu     |

---

## 📁 Struktur Folder Penting

```
resources/views
├── auth
├── dashboard_admin.blade.php
├── dashboard_warga.blade.php
├── desa
├── gallery
├── surat
└── layouts
```

---

## 🌐 Rencana Deployment

-   Hosting: **Railway**
-   Database: Managed MySQL
-   Build otomatis menggunakan `npm run build`

---

## 👨‍💻 Developer

Dikembangkan sebagai **prototype tugas kompetensi Pemrograman Website & Aplikasi**.

---

## 📄 Lisensi

Project ini bersifat **prototype & edukasi**.

Bebas digunakan untuk pembelajaran dan pengembangan lanjutan.
