 <p align="center">
  <img src="public/images/foodrescue-banner.png" width="100%" alt="FoodRescue Banner">
</p>

<p align="center">
  <strong>Food Worth Saving.</strong>
  <br>
  Reducing Food Waste, Sharing More Benefits.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white">
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white">
  <img src="https://img.shields.io/badge/Database-SQLite-003B57?logo=sqlite&logoColor=white">
</p>

---

## 🍃 About FoodRescue

FoodRescue adalah aplikasi berbasis web yang dikembangkan untuk membantu mengurangi pemborosan makanan (*food waste*) dengan menghubungkan merchant atau pemilik usaha makanan dengan masyarakat yang ingin memperoleh makanan berlebih yang masih layak dikonsumsi.

Melalui FoodRescue, merchant dapat membagikan informasi makanan berlebih, sedangkan pengguna dapat melihat dan mengajukan klaim terhadap makanan yang tersedia.

## 🎯 Project Objectives

- Mengurangi jumlah makanan yang terbuang.
- Membantu merchant menyalurkan makanan berlebih.
- Memudahkan masyarakat mendapatkan makanan yang masih layak konsumsi.
- Membangun ekosistem berbagi makanan melalui platform digital.

## ✨ Main Features

### 1. Authentication
- Register, login, dan logout.
- Validasi data pengguna.
- Mendukung banyak akun.

### 2. Dashboard
- Informasi akun pengguna.
- Navigasi sidebar.
- Informasi klaim makanan masuk.

### 3. Merchant Management
- Menambahkan merchant.
- Melihat daftar dan detail merchant.
- Mengedit dan menghapus merchant.
- Pengamanan kepemilikan merchant.

### 4. Food Surplus Management
- Menambahkan informasi makanan berlebih.
- Melihat daftar dan detail makanan.
- Mengedit dan menghapus makanan.
- Mengelola jumlah dan tanggal kedaluwarsa.

### 5. Claim Management
- Mengajukan klaim makanan.
- Melihat status klaim.
- Menerima atau menolak klaim.
- Menyelesaikan klaim.
- Memperbarui jumlah makanan berdasarkan klaim yang disetujui.

### 6. Access Control
- Pengunjung dapat melihat merchant dan makanan.
- Login diperlukan untuk tindakan tertentu.
- Merchant hanya dapat mengelola tokonya sendiri.

## 🛠️ Technology Stack

| Technology | Description |
|---|---|
| Laravel 13 | Backend Framework |
| PHP 8.3 | Programming Language |
| Blade | Template Engine |
| SQLite | Database |
| HTML | Page Structure |
| CSS | Styling |
| JavaScript | Interactivity |
| Git & GitHub | Version Control |

## ⚙️ Installation & Setup

### Requirements
- PHP 8.3+
- Composer
- Git
- Laravel 13

### Installation Steps

**1. Clone repository**

```bash
git clone https://github.com/han649779-code/projek-akhir-2c.git
```

**2. Enter project directory**

```bash
cd projek-akhir-2c
```

**3. Install dependencies**

```bash
composer install
```

**4. Create environment file**

```bash
copy .env.example .env
```

**5. Generate application key**

```bash
php artisan key:generate
```

**6. Run database migrations**

Pastikan konfigurasi SQLite pada `.env` sudah benar.

```bash
php artisan migrate
```

**7. Start development server**

```bash
php artisan serve
```

**8. Open in browser**

```text
http://127.0.0.1:8000
```

## 📁 Project Structure

```text
FoodRescue/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
│   └── images/
│       └── foodrescue-banner.png
├── resources/
├── routes/
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
└── README.md
```

## 👥 Team Project

FoodRescue dikembangkan secara berkelompok sebagai bagian dari tugas akhir mata kuliah pemrograman web.

**GitHub Repository:**

https://github.com/han649779-code/projek-akhir-2c

---

<p align="center">
  <strong>🍃 FoodRescue — Food Worth Saving.</strong>
  <br>
  Reducing Food Waste, Saving Food, Sharing Benefits.
</p>