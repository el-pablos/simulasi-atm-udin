<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" />
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" />
  <img src="https://img.shields.io/badge/TailwindCSS-3-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" />
  <img src="https://img.shields.io/badge/License-MIT-blue?style=for-the-badge" />
</p>

# 🏧 Simulasi Antrian ATM

> Aplikasi web simulasi antrian ATM berbasis **teori antrian (Queuing Theory)** menggunakan Laravel 11. Menerapkan model antrian **M/M/1** dan **M/M/c** untuk menganalisis performa layanan ATM berdasarkan data kedatangan & pelayanan nasabah.

## ✨ Fitur Utama

| Fitur | Deskripsi |
|-------|-----------|
| **Simulasi Antrian M/M/1** | Model single-server queuing dengan distribusi Poisson & Eksponensial |
| **Simulasi Antrian M/M/c** | Model multi-server untuk analisis perbandingan jumlah ATM |
| **Dashboard Interaktif** | Visualisasi hasil simulasi (rata-rata waktu tunggu, utilitas server, dll.) |
| **Skenario What-If** | Jalankan skenario berbeda (tambah ATM, ubah arrival rate) |
| **Multi-Role Auth** | Role-based access: Admin, Operator, Viewer |
| **Manajemen User** | Admin panel untuk kelola user & role |
| **Data Import** | Import data kedatangan nasabah dari CSV |
| **Laporan Simulasi** | Histori simulasi lengkap dengan statistik detail |

## 📁 Struktur Proyek

```
simulasi-atm-udin/
├── docs/
│   ├── MATRIKS_IMPLEMENTASI.md    # Matriks implementasi fitur
│   └── RINGKASAN_REQUIREMENT.md   # Ringkasan kebutuhan sistem
├── simulasi-antrian-atm/          # Laravel 11 Application
│   ├── app/
│   │   ├── Http/Controllers/
│   │   │   ├── SimulationController.php   # Logic simulasi utama
│   │   │   ├── DashboardController.php    # Dashboard & statistik
│   │   │   └── Admin/UserController.php   # Manajemen user
│   │   ├── Models/
│   │   │   ├── AtmData.php            # Model data ATM
│   │   │   ├── Simulation.php         # Model simulasi
│   │   │   ├── SimulationEvent.php    # Event simulasi
│   │   │   └── SimulationStat.php     # Statistik simulasi
│   │   ├── Services/
│   │   │   ├── QueueService.php       # Service teori antrian
│   │   │   └── SimulationService.php  # Service simulasi
│   │   └── Policies/
│   │       └── SimulationPolicy.php   # Authorization policy
│   ├── database/migrations/           # Schema database
│   ├── resources/views/               # Blade templates
│   │   ├── simulation/                # View simulasi
│   │   ├── dashboard/                 # View dashboard
│   │   └── admin/                     # View admin panel
│   └── routes/web.php                 # Route definitions
├── AggregatedData.csv                 # Sample dataset
└── README.md
```

## 🚀 Instalasi & Setup

### Prerequisites

- **PHP** >= 8.2
- **Composer** >= 2.x
- **Node.js** >= 18.x & **npm**
- **MySQL** / **MariaDB** / **SQLite**

### Langkah Instalasi

```bash
# Clone repo
git clone https://github.com/el-pablos/simulasi-atm-udin.git
cd simulasi-atm-udin/simulasi-antrian-atm

# Install PHP dependencies
composer install

# Install JS dependencies & build assets
npm install && npm run build

# Setup environment
cp .env.example .env
php artisan key:generate

# Konfigurasi database di .env
# DB_CONNECTION=mysql
# DB_DATABASE=simulasi_atm
# DB_USERNAME=root
# DB_PASSWORD=

# Migrasi database
php artisan migrate

# Jalankan seeder (optional, untuk data dummy)
php artisan db:seed

# Start development server
php artisan serve
```

Akses aplikasi di `http://localhost:8000`

## ⚙️ Konfigurasi

Edit file `.env` di folder `simulasi-antrian-atm/`:

```env
APP_NAME="Simulasi Antrian ATM"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=simulasi_atm
DB_USERNAME=root
DB_PASSWORD=
```

## 📊 Teori Antrian yang Digunakan

### Model M/M/1
- **M** = Kedatangan berdistribusi Poisson (Markovian)
- **M** = Waktu pelayanan berdistribusi Eksponensial (Markovian)  
- **1** = Single server (1 ATM)

### Parameter yang Dihitung
| Parameter | Simbol | Deskripsi |
|-----------|--------|-----------|
| Arrival Rate | λ (lambda) | Rata-rata kedatangan nasabah per satuan waktu |
| Service Rate | μ (mu) | Rata-rata pelayanan per satuan waktu |
| Server Utilization | ρ (rho) | Tingkat kesibukan server (λ/μ) |
| Avg Queue Length | Lq | Rata-rata jumlah nasabah dalam antrian |
| Avg System Length | Ls | Rata-rata jumlah nasabah dalam sistem |
| Avg Wait Time | Wq | Rata-rata waktu tunggu dalam antrian |
| Avg System Time | Ws | Rata-rata waktu dalam sistem |

## 🔐 Role & Akses

| Role | Akses |
|------|-------|
| **Admin** | Full access: kelola user, simulasi, dashboard |
| **Operator** | Buat & jalankan simulasi, lihat dashboard |
| **Viewer** | Lihat hasil simulasi & dashboard saja |

## 🛠️ Tech Stack

- **Backend:** Laravel 11, PHP 8.2+
- **Frontend:** Blade Templates, TailwindCSS, Alpine.js
- **Build Tool:** Vite
- **Database:** MySQL / SQLite
- **Auth:** Laravel Breeze

## 📝 License

[MIT](LICENSE)

---

<p align="center">Made with ☕ by <a href="https://github.com/el-pablos">el-pablos</a></p>
