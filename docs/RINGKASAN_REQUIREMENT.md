# RINGKASAN REQUIREMENT TERSTRUKTUR
## Sistem Simulasi Antrian ATM

---

## 1. DAFTAR AKTOR/ROLE

| No | Role | Deskripsi | Akses |
|----|------|-----------|-------|
| 1 | **Admin** | Administrator sistem, memiliki akses penuh | Semua fitur + manajemen user |
| 2 | **Operator** | Operator simulasi, dapat menjalankan dan mengkonfigurasi simulasi | Simulasi, Dashboard, Laporan |
| 3 | **Pengguna** | Pengguna biasa, dapat melihat hasil dan laporan | Dashboard (read-only), Laporan |
| 4 | **Guest** | Pengunjung tidak login | Landing page, informasi publik |

---

## 2. USE CASE

### 2.1 Autentikasi
- UC-01: Login ke sistem
- UC-02: Logout dari sistem
- UC-03: Reset password
- UC-04: Register (jika diizinkan)

### 2.2 Manajemen User (Admin)
- UC-05: Tambah user baru
- UC-06: Edit user
- UC-07: Hapus user
- UC-08: Lihat daftar user
- UC-09: Assign role ke user

### 2.3 Simulasi Antrian ATM
- UC-10: Jalankan simulasi baru
- UC-11: Konfigurasi parameter simulasi
- UC-12: Lihat hasil simulasi real-time
- UC-13: Pause/Resume simulasi
- UC-14: Reset simulasi
- UC-15: Simpan skenario simulasi
- UC-16: Load skenario simulasi tersimpan

### 2.4 Dashboard & Monitoring
- UC-17: Lihat dashboard ringkasan statistik
- UC-18: Lihat grafik time-series antrian
- UC-19: Lihat tabel log simulasi
- UC-20: Filter data berdasarkan waktu/skenario
- UC-21: Export data ke CSV

### 2.5 Analisis & Laporan
- UC-22: Lihat metrik evaluasi model
- UC-23: Lihat perbandingan antar model/skenario
- UC-24: Lihat insight dan rekomendasi
- UC-25: Generate laporan PDF (opsional)

---

## 3. ATURAN BISNIS

### 3.1 Parameter Simulasi
| Parameter | Nilai Default | Range | Deskripsi |
|-----------|--------------|-------|-----------|
| Jumlah Pelanggan | 50 | 10-500 | Total pelanggan yang disimulasikan |
| Jam Operasional Mulai | 08:00 | 00:00-23:59 | Jam buka layanan ATM |
| Jam Operasional Selesai | 16:00 | 00:00-23:59 | Jam tutup layanan ATM |
| Jumlah Server (ATM) | 1 | 1-10 | Single/Multi server |
| Distribusi Kedatangan | Eksponensial | - | Pola kedatangan pelanggan |
| Rata-rata Antar Kedatangan | 15 menit | 1-60 | Lambda untuk eksponensial |
| Distribusi Pelayanan | Uniform | - | Pola waktu pelayanan |
| Waktu Pelayanan Min | 2 menit | 0.5-10 | Batas bawah pelayanan |
| Waktu Pelayanan Max | 6 menit | 1-30 | Batas atas pelayanan |

### 3.2 Aturan Antrian
- **Disiplin Antrian**: FIFO (First In First Out)
- **Kapasitas Antrian**: Tidak terbatas (infinite queue)
- **Balking**: Tidak ada (pelanggan tidak meninggalkan antrian)
- **Reneging**: Tidak ada (pelanggan tidak pergi setelah menunggu)

### 3.3 Metrik Kinerja yang Dihitung
1. **Simple-Average Statistics**:
   - Rata-rata waktu tunggu dalam antrian
   - Rata-rata waktu dalam sistem
   - Rata-rata waktu pelayanan

2. **Time-Weighted Average Statistics**:
   - Average Number in Queue (NQ)
   - Utilisasi server
   - Persentase waktu idle

3. **Klasifikasi Pelanggan**:
   - Langsung dilayani (waktu tunggu = 0)
   - Harus menunggu (waktu tunggu > 0)

---

## 4. ENTITAS DATA

### 4.1 ERD - Entity Relationship Diagram

```
+----------------+       +------------------+       +-------------------+
|     users      |       |   simulations    |       | simulation_events |
+----------------+       +------------------+       +-------------------+
| id (PK)        |<----->| id (PK)          |<----->| id (PK)           |
| name           |       | user_id (FK)     |       | simulation_id (FK)|
| email          |       | name             |       | customer_no       |
| password       |       | status           |       | arrival_time      |
| role           |       | parameters (JSON)|       | service_start     |
| created_at     |       | created_at       |       | service_time      |
| updated_at     |       | updated_at       |       | service_end       |
+----------------+       +------------------+       | waiting_time      |
                                                    | time_in_system    |
                                                    | server_idle       |
                                                    | created_at        |
                                                    +-------------------+
                                   |
                                   v
                         +-------------------+
                         | simulation_stats  |
                         +-------------------+
                         | id (PK)           |
                         | simulation_id (FK)|
                         | avg_waiting_time  |
                         | avg_time_in_system|
                         | avg_service_time  |
                         | average_nq        |
                         | server_utilization|
                         | idle_percentage   |
                         | total_customers   |
                         | customers_waiting |
                         | customers_direct  |
                         | created_at        |
                         +-------------------+
                                   |
                                   v
                         +-------------------+
                         | simulation_models |
                         +-------------------+
                         | id (PK)           |
                         | simulation_id (FK)|
                         | model_type        |
                         | model_params(JSON)|
                         | metrics (JSON)    |
                         | predictions (JSON)|
                         | created_at        |
                         +-------------------+
```

### 4.2 Tabel Database

| Tabel | Deskripsi |
|-------|-----------|
| users | Data pengguna sistem |
| simulations | Konfigurasi dan status simulasi |
| simulation_events | Event per pelanggan dalam simulasi |
| simulation_stats | Statistik hasil simulasi |
| simulation_models | Hasil model ML/prediksi |
| scenarios | Skenario what-if tersimpan |
| atm_data | Data ATM dari dataset eksternal |

---

## 5. ALUR PROSES

### 5.1 Alur Simulasi Utama

```
┌─────────────────┐
│ 1. Konfigurasi  │
│   Parameter     │
└────────┬────────┘
         │
         v
┌─────────────────┐
│ 2. Inisialisasi │
│   Simulasi      │
└────────┬────────┘
         │
         v
┌─────────────────┐
│ 3. Generate     │──────────────────┐
│   Kedatangan    │                  │
└────────┬────────┘                  │
         │                           │
         v                           │ Loop untuk
┌─────────────────┐                  │ n pelanggan
│ 4. Generate     │                  │
│   Pelayanan     │                  │
└────────┬────────┘                  │
         │                           │
         v                           │
┌─────────────────┐                  │
│ 5. Hitung       │                  │
│   Metrik        │<─────────────────┘
└────────┬────────┘
         │
         v
┌─────────────────┐
│ 6. Agregasi     │
│   Statistik     │
└────────┬────────┘
         │
         v
┌─────────────────┐
│ 7. Tampilkan    │
│   Hasil         │
└─────────────────┘
```

### 5.2 Alur Model ML/Prediksi

```
┌─────────────────┐
│ 1. Load Dataset │
│   (CSV/ATM Data)│
└────────┬────────┘
         │
         v
┌─────────────────┐
│ 2. Preprocessing│
│   & Feature Eng │
└────────┬────────┘
         │
         v
┌─────────────────┐       ┌─────────────────┐
│ 3a. Model 1     │       │ 3b. Model 2     │
│ (Linear Reg/    │       │ (Random Forest/ │
│  ARIMA)         │       │  Time Series)   │
└────────┬────────┘       └────────┬────────┘
         │                         │
         v                         v
┌─────────────────────────────────────────────┐
│ 4. Ensemble/Hybrid Prediction               │
└────────────────────┬────────────────────────┘
                     │
                     v
┌─────────────────────────────────────────────┐
│ 5. Evaluasi (MAE, RMSE, MAPE)               │
└────────────────────┬────────────────────────┘
                     │
                     v
┌─────────────────────────────────────────────┐
│ 6. Simulasi Skenario What-If                │
└─────────────────────────────────────────────┘
```

---

## 6. LAPORAN YANG DIMINTA

### 6.1 Dashboard Statistik
- Ringkasan metrik kinerja sistem
- Grafik time-series: NQ vs Waktu
- Grafik waktu tunggu per pelanggan
- Pie chart utilisasi server
- Timeline kedatangan dan pelayanan

### 6.2 Tabel Data
- Tabel simulasi lengkap (semua pelanggan)
- Tabel time-weighted calculation
- Tabel perbandingan model

### 6.3 Laporan Analisis
- Metrik evaluasi model (MAE, RMSE, MAPE)
- Perbandingan antar model/skenario
- Insight dan interpretasi
- Rekomendasi keputusan
- Keterbatasan model

### 6.4 Export
- Export CSV untuk data simulasi
- Export hasil analisis

---

## 7. BATASAN SISTEM

### 7.1 Batasan Teknis
- Database: MySQL (wajib)
- Framework: Laravel (PHP)
- Frontend: Blade + Tailwind CSS
- Real-time: Livewire untuk interaktivitas
- Chart: Chart.js/ECharts

### 7.2 Batasan Fungsional
- Simulasi berjalan di server (bukan client-side)
- Model ML dijalankan via Python (dipanggil dari Laravel)
- Dataset: AggregatedData.csv (data ATM) sebagai sumber utama

### 7.3 Batasan Non-Fungsional
- Responsif untuk mobile dan desktop
- Minimal 2 model ensemble/hybrid
- Simulasi adaptif (parameter dapat diubah runtime)

---

## 8. DEFINISI SUKSES

### 8.1 Kriteria Penerimaan
1. ✅ Aplikasi Laravel berjalan tanpa error
2. ✅ Autentikasi role-based berfungsi
3. ✅ Landing page custom dengan tema simulasi antrian ATM
4. ✅ Dashboard interaktif dengan grafik real-time
5. ✅ Modul simulasi antrian berfungsi lengkap
6. ✅ Minimal 2 model ML terintegrasi (ensemble)
7. ✅ Metrik evaluasi ditampilkan
8. ✅ Simulasi skenario what-if tersedia
9. ✅ Notebook Colab self-contained
10. ✅ Dokumentasi lengkap

### 8.2 Metrik Keberhasilan
- Model prediksi: MAE, RMSE, MAPE dihitung dan ditampilkan
- Klasifikasi (jika ada): Accuracy, Precision, Recall, F1-Score
- Response time dashboard: < 2 detik
- Test coverage: minimal 70%

---

## 9. REFERENSI DOKUMEN SUMBER

| File Sumber | Konten |
|-------------|--------|
| docs.md | Analisis sistem antrian single-server |
| LAPORAN_SIMULASI_ANTRIAN_ATM.md | Laporan hasil simulasi |
| MAKALAH_ILMIAH_SIMULASI_ANTRIAN_ATM.md | Makalah lengkap dengan metodologi |
| PANDUAN_LENGKAP_SIMULASI.md | Panduan teknis simulasi |
| data_simulasi_atm.csv | Dataset simulasi 50 pelanggan |
| AggregatedData.csv | Dataset ATM (11591 baris) |
| app.py (Flask) | Referensi implementasi Python |
| index.html | Referensi UI/UX |

---

*Dokumen ini dibuat berdasarkan audit dokumen di D:\backup_work\work\tugas-evan*
