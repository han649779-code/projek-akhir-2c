# 🍃 FoodRescue

**Food Worth Saving.**

FoodRescue adalah aplikasi berbasis web yang bertujuan mengurangi pemborosan makanan (*food waste*) dengan menghubungkan pemilik toko atau merchant yang memiliki surplus makanan dengan pengguna yang ingin mendapatkan makanan tersebut.

Melalui FoodRescue, merchant dapat mengelola toko dan mempublikasikan informasi makanan surplus. Pengguna dapat melihat daftar toko, menemukan makanan yang tersedia, serta mengajukan klaim makanan secara online.

![FoodRescue Banner](public/images/foodrescue-banner.png)

---

## 📌 Project Description

FoodRescue dikembangkan sebagai proyek akhir kelompok untuk membangun platform berbasis web yang membantu pemanfaatan makanan berlebih agar tidak terbuang sia-sia.

Aplikasi ini menyediakan sistem autentikasi pengguna, manajemen merchant, pengelolaan makanan surplus, dan fitur klaim makanan. Dengan adanya platform ini, informasi mengenai makanan yang masih layak dimanfaatkan dapat diakses dengan lebih mudah.

## 🎯 Project Objectives

- Mengurangi pemborosan makanan (*food waste*).
- Menghubungkan merchant dengan pengguna yang membutuhkan makanan.
- Mempermudah merchant dalam mengelola informasi makanan surplus.
- Menyediakan sistem klaim makanan secara online.
- Meningkatkan pemanfaatan makanan yang masih layak dikonsumsi.

## ✨ Features

### 1. Authentication
- Registrasi akun pengguna.
- Login dan logout.
- Validasi data autentikasi.
- Mendukung banyak akun pengguna.
- Setiap pengguna baru secara otomatis mendapatkan role `recipient`.

### 2. Merchant Management
- Melihat daftar merchant.
- Melihat detail merchant.
- Membuat toko atau merchant.
- Mengedit informasi merchant.
- Menghapus merchant.
- Setiap merchant terhubung dengan akun pemiliknya.
- Pengguna hanya dapat mengelola merchant miliknya sendiri.

### 3. Food Surplus Management
- Melihat daftar makanan surplus.
- Melihat detail makanan surplus.
- Menambahkan makanan surplus.
- Mengedit informasi makanan surplus.
- Menghapus makanan surplus.
- Mengelola jumlah dan tanggal kedaluwarsa makanan.
- Mengelola status ketersediaan makanan.

### 4. Claim Management
- Mengajukan klaim makanan surplus.
- Melihat daftar klaim.
- Melihat status klaim.
- Merchant dapat menerima atau menolak klaim.
- Merchant dapat memperbarui status klaim.
- Jumlah makanan diperbarui ketika klaim disetujui.
- Status makanan berubah ketika jumlah tersedia habis.

### 5. Dashboard
- Menampilkan informasi utama aplikasi.
- Menampilkan informasi klaim yang masuk.
- Menampilkan navigasi melalui sidebar.
- Menampilkan notifikasi klaim untuk pemilik merchant.

### 6. Access Control
- Pengunjung dapat melihat daftar merchant dan makanan surplus.
- Pengguna harus login untuk melakukan tindakan tertentu.
- Pengelolaan merchant dibatasi berdasarkan kepemilikan akun.
- Fitur klaim hanya dapat digunakan oleh pengguna yang sudah login.

## 🛠️ Technology Stack

| Technology | Description |
|---|---|
| Laravel 13 | Backend Framework |
| PHP 8.3 | Programming Language |
| MySQL | Database Management System |
| Blade | Template Engine |
| Tailwind CSS 4 | CSS Framework |
| JavaScript | Programming Language |
| Vite | Frontend Build Tool |
| Git & GitHub | Version Control |
| XAMPP | Local Development Environment |

## 📋 Requirements

Pastikan perangkat sudah memiliki:

- PHP 8.3 atau versi yang kompatibel.
- Composer.
- Node.js dan NPM.
- MySQL.
- XAMPP atau lingkungan server lokal lainnya.
- Git.

## 🚀 Installation

Ikuti langkah-langkah berikut untuk menjalankan FoodRescue di komputer lokal.

### 1. Clone Repository

```bash
git clone https://github.com/han649779-code/projek-akhir-2c.git
```

### 2. Masuk ke Folder Project

```bash
cd projek-akhir-2c
```

### 3. Install PHP Dependencies

```bash
composer install
```

### 4. Install JavaScript Dependencies

```bash
npm install
```

### 5. Buat File Environment

```bash
copy .env.example .env
```

### 6. Generate Application Key

```bash
php artisan key:generate
```

### 7. Konfigurasi Database

Buat database dengan nama `foodrescue` melalui MySQL atau phpMyAdmin.

Kemudian sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=foodrescue
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password database dengan konfigurasi MySQL pada komputer masing-masing.

### 8. Run Database Migrations

```bash
php artisan migrate
```

### 9. Build Frontend Assets

```bash
npm run build
```

### 10. Run Laravel Development Server

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## 📁 Project Structure

Struktur direktori utama FoodRescue:

```text
projek-akhir-2c/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── public/
│   └── images/
│       └── foodrescue-banner.png
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── auth/
│       ├── claims/
│       ├── merchants/
│       ├── dashboard.blade.php
│       └── layouts/
│
├── routes/
│   └── web.php
│
├── .env.example
├── package.json
├── composer.json
└── README.md
```

## 👥 Team Members

FoodRescue dikembangkan secara berkelompok sebagai bagian dari proyek akhir.

Setiap anggota kelompok bertanggung jawab atas bagian pengembangan yang telah dibagi, mulai dari pengelolaan merchant, autentikasi, pengelolaan makanan surplus, hingga fitur klaim makanan.

## 📌 Project Status

**Development Completed**

FoodRescue telah memiliki fitur utama berupa autentikasi pengguna, manajemen merchant, pengelolaan makanan surplus, manajemen klaim, dan dashboard.

Pengembangan dilakukan secara bertahap menggunakan Laravel dan MySQL.

---

<p align="center">
  <strong>🍃 FoodRescue — Food Worth Saving.</strong>
  <br>
  <em>Reducing Food Waste, One Meal at a Time.</em>
</p>