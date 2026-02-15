# MATRIKS REQUIREMENT → IMPLEMENTASI
## Sistem Simulasi Antrian ATM

---

## 1. AUTENTIKASI & OTORISASI

| ID | Requirement | Dokumen Sumber | Route | Controller | Service | View | Migration | Test |
|----|-------------|----------------|-------|------------|---------|------|-----------|------|
| AUTH-01 | Login sistem | Rubrik penilaian | POST /login | AuthController@login | AuthService | auth/login.blade.php | users | AuthTest |
| AUTH-02 | Logout sistem | Rubrik penilaian | POST /logout | AuthController@logout | AuthService | - | - | AuthTest |
| AUTH-03 | Register user | Rubrik penilaian | POST /register | AuthController@register | AuthService | auth/register.blade.php | - | AuthTest |
| AUTH-04 | Role-based access | Rubrik penilaian | Middleware | RoleMiddleware | - | - | - | RoleTest |

---

## 2. MANAJEMEN USER (ADMIN)

| ID | Requirement | Dokumen Sumber | Route | Controller | Service | View | Migration | Test |
|----|-------------|----------------|-------|------------|---------|------|-----------|------|
| USER-01 | CRUD User | Rubrik penilaian | /admin/users/* | UserController | UserService | admin/users/*.blade.php | users | UserTest |
| USER-02 | Assign role | Rubrik penilaian | PUT /admin/users/{id}/role | UserController@updateRole | UserService | - | - | UserTest |

---

## 3. SIMULASI ANTRIAN ATM

| ID | Requirement | Dokumen Sumber | Route | Controller | Service | View | Migration | Test |
|----|-------------|----------------|-------|------------|---------|------|-----------|------|
| SIM-01 | Jalankan simulasi | MAKALAH_ILMIAH.md | POST /simulation/run | SimulationController@run | SimulationService | simulation/run.blade.php | simulations | SimulationTest |
| SIM-02 | Konfigurasi parameter | LAPORAN_SIMULASI.md | GET/POST /simulation/config | SimulationController@config | SimulationService | simulation/config.blade.php | - | SimulationTest |
| SIM-03 | Generate kedatangan (Eksponensial) | MAKALAH_ILMIAH.md Sec 4.1.1 | - | - | QueueService@generateArrival | - | - | QueueServiceTest |
| SIM-04 | Generate pelayanan (Uniform) | MAKALAH_ILMIAH.md Sec 4.1.2 | - | - | QueueService@generateService | - | - | QueueServiceTest |
| SIM-05 | Hitung waktu tunggu | docs.md | - | - | QueueService@calculateWaitTime | - | - | QueueServiceTest |
| SIM-06 | Hitung waktu dalam sistem | docs.md | - | - | QueueService@calculateTimeInSystem | - | - | QueueServiceTest |
| SIM-07 | Simple-Average Statistics | LAPORAN_SIMULASI.md | - | - | StatisticsService@simpleAverage | - | - | StatisticsTest |
| SIM-08 | Time-Weighted Average | LAPORAN_SIMULASI.md | - | - | StatisticsService@timeWeighted | - | - | StatisticsTest |
| SIM-09 | Klasifikasi pelanggan | MAKALAH_ILMIAH.md Sec 4.2 | - | - | ClassificationService | - | - | ClassificationTest |
| SIM-10 | Pause/Resume simulasi | Rubrik penilaian | POST /simulation/toggle | SimulationController@toggle | SimulationService | - | - | SimulationTest |
| SIM-11 | Reset simulasi | Rubrik penilaian | POST /simulation/reset | SimulationController@reset | SimulationService | - | - | SimulationTest |

---

## 4. DASHBOARD & MONITORING

| ID | Requirement | Dokumen Sumber | Route | Controller | Service | View | Migration | Test |
|----|-------------|----------------|-------|------------|---------|------|-----------|------|
| DASH-01 | Dashboard utama | Rubrik penilaian | GET /dashboard | DashboardController@index | DashboardService | dashboard/index.blade.php | - | DashboardTest |
| DASH-02 | Grafik NQ vs Waktu | LAPORAN_SIMULASI.md | GET /api/chart/nq | ChartController@nqChart | ChartService | - | - | ChartTest |
| DASH-03 | Grafik waktu tunggu | LAPORAN_SIMULASI.md | GET /api/chart/wait | ChartController@waitChart | ChartService | - | - | ChartTest |
| DASH-04 | Pie chart utilisasi | LAPORAN_SIMULASI.md | GET /api/chart/utilization | ChartController@utilization | ChartService | - | - | ChartTest |
| DASH-05 | Tabel log simulasi | PANDUAN_LENGKAP.md | GET /simulation/logs | SimulationController@logs | SimulationService | simulation/logs.blade.php | simulation_events | - |
| DASH-06 | Filter waktu/skenario | Rubrik penilaian | GET /simulation?filter=* | SimulationController | SimulationService | - (Livewire) | - | - |
| DASH-07 | Export CSV | PANDUAN_LENGKAP.md | GET /simulation/export | SimulationController@export | ExportService | - | - | ExportTest |

---

## 5. MODEL ML & PREDIKSI

| ID | Requirement | Dokumen Sumber | Route | Controller | Service | View | Migration | Test |
|----|-------------|----------------|-------|------------|---------|------|-----------|------|
| ML-01 | Preprocessing data | Rubrik penilaian | - | - | DataPreprocessingService | - | - | PreprocessingTest |
| ML-02 | Feature engineering waktu | Rubrik penilaian | - | - | FeatureEngineeringService | - | - | FeatureTest |
| ML-03 | Model Linear Regression | Rubrik (PREDIKSI) | - | - | LinearRegressionModel | - | simulation_models | ModelTest |
| ML-04 | Model Random Forest | Rubrik (PREDIKSI) | - | - | RandomForestModel | - | - | ModelTest |
| ML-05 | Ensemble/Hybrid Model | Rubrik penilaian | - | - | EnsembleModelService | - | - | EnsembleTest |
| ML-06 | Metrik MAE | Rubrik penilaian | - | - | MetricsService@mae | - | - | MetricsTest |
| ML-07 | Metrik RMSE | Rubrik penilaian | - | - | MetricsService@rmse | - | - | MetricsTest |
| ML-08 | Metrik MAPE | Rubrik penilaian | - | - | MetricsService@mape | - | - | MetricsTest |
| ML-09 | Prediksi waiting time | MAKALAH_ILMIAH.md Sec 4.3 | POST /predict | PredictionController@predict | PredictionService | prediction/result.blade.php | - | PredictionTest |

---

## 6. SIMULASI SKENARIO (WHAT-IF)

| ID | Requirement | Dokumen Sumber | Route | Controller | Service | View | Migration | Test |
|----|-------------|----------------|-------|------------|---------|------|-----------|------|
| SCEN-01 | Ubah parameter runtime | Rubrik (adaptif) | PUT /simulation/params | SimulationController@updateParams | SimulationService | - | - | ScenarioTest |
| SCEN-02 | Tambah noise data | Rubrik penilaian | POST /scenario/noise | ScenarioController@addNoise | ScenarioService | - | - | ScenarioTest |
| SCEN-03 | Ubah distribusi | Rubrik penilaian | POST /scenario/distribution | ScenarioController@changeDistribution | ScenarioService | - | - | ScenarioTest |
| SCEN-04 | What-if tambah ATM | Rubrik penilaian | POST /scenario/add-server | ScenarioController@addServer | ScenarioService | scenario/result.blade.php | scenarios | ScenarioTest |
| SCEN-05 | What-if jam operasional | Rubrik penilaian | POST /scenario/hours | ScenarioController@changeHours | ScenarioService | - | - | ScenarioTest |
| SCEN-06 | Simpan skenario | Rubrik penilaian | POST /scenario/save | ScenarioController@save | ScenarioService | - | scenarios | ScenarioTest |
| SCEN-07 | Load skenario | Rubrik penilaian | GET /scenario/{id} | ScenarioController@load | ScenarioService | - | - | ScenarioTest |
| SCEN-08 | Perbandingan skenario | Rubrik penilaian | GET /scenario/compare | ScenarioController@compare | ScenarioService | scenario/compare.blade.php | - | ScenarioTest |

---

## 7. LAPORAN & ANALISIS

| ID | Requirement | Dokumen Sumber | Route | Controller | Service | View | Migration | Test |
|----|-------------|----------------|-------|------------|---------|------|-----------|------|
| RPT-01 | Tabel metrik evaluasi | Rubrik penilaian | GET /report/metrics | ReportController@metrics | ReportService | report/metrics.blade.php | - | ReportTest |
| RPT-02 | Perbandingan model | Rubrik penilaian | GET /report/comparison | ReportController@comparison | ReportService | report/comparison.blade.php | - | ReportTest |
| RPT-03 | Insight hasil | MAKALAH_ILMIAH.md Sec 5 | GET /report/insights | ReportController@insights | ReportService | report/insights.blade.php | - | - |
| RPT-04 | Rekomendasi keputusan | MAKALAH_ILMIAH.md Sec 4.3.7 | GET /report/recommendations | ReportController@recommendations | ReportService | report/recommendations.blade.php | - | - |
| RPT-05 | Keterbatasan model | Rubrik penilaian | - | - | - | report/limitations.blade.php | - | - |

---

## 8. LANDING PAGE & UI

| ID | Requirement | Dokumen Sumber | Route | Controller | Service | View | Migration | Test |
|----|-------------|----------------|-------|------------|---------|------|-----------|------|
| UI-01 | Landing page custom | Rubrik penilaian | GET / | HomeController@index | - | welcome.blade.php | - | - |
| UI-02 | Hero section | Rubrik penilaian | - | - | - | components/hero.blade.php | - | - |
| UI-03 | Value proposition | Rubrik penilaian | - | - | - | components/features.blade.php | - | - |
| UI-04 | CTA login | Rubrik penilaian | - | - | - | components/cta.blade.php | - | - |
| UI-05 | Preview dashboard | Rubrik penilaian | - | - | - | components/preview.blade.php | - | - |
| UI-06 | Tema simulasi antrian ATM | Rubrik penilaian | - | - | - | layouts/app.blade.php | - | - |

---

## 9. NOTEBOOK & DOKUMENTASI

| ID | Requirement | Dokumen Sumber | File Output | Deskripsi |
|----|-------------|----------------|-------------|-----------|
| DOC-01 | Notebook Colab | Rubrik penilaian | notebooks/simulasi_antrian_atm.ipynb | Self-contained notebook |
| DOC-02 | README.md | Rubrik penilaian | README.md | Panduan setup dan penggunaan |
| DOC-03 | Laporan teknis | Rubrik penilaian | docs/LAPORAN_TEKNIS.md | Arsitektur, ERD, endpoint |
| DOC-04 | Model konseptual | Rubrik penilaian | docs/MODEL_KONSEPTUAL.md | Diagram alur, causal loop |
| DOC-05 | ERD | Rubrik penilaian | docs/ERD.md | Entity Relationship Diagram |

---

## 10. DATA & DATASET

| ID | Requirement | Dokumen Sumber | File | Deskripsi |
|----|-------------|----------------|------|-----------|
| DATA-01 | Dataset ATM | AggregatedData.csv | database/data/AggregatedData.csv | Data transaksi ATM 11591 baris |
| DATA-02 | Dataset simulasi | data_simulasi_atm.csv | database/data/data_simulasi_atm.csv | Data simulasi 50 pelanggan |
| DATA-03 | Seeder data | Rubrik penilaian | database/seeders/*.php | Seed user, simulasi awal |

---

## CATATAN IMPLEMENTASI

### Arsitektur Layer
```
┌─────────────────────────────────────────────────────────────────┐
│                         PRESENTATION                             │
│  (Blade Views + Livewire Components + Chart.js)                 │
├─────────────────────────────────────────────────────────────────┤
│                         CONTROLLER                               │
│  (HTTP Controllers - thin, delegate to services)                │
├─────────────────────────────────────────────────────────────────┤
│                         SERVICE                                  │
│  (Business Logic - SimulationService, QueueService, etc.)       │
├─────────────────────────────────────────────────────────────────┤
│                         REPOSITORY                               │
│  (Data Access - Eloquent Models with scopes)                    │
├─────────────────────────────────────────────────────────────────┤
│                         DATABASE                                 │
│  (MySQL - migrations, seeders)                                  │
└─────────────────────────────────────────────────────────────────┘
```

### Technology Stack
- **Backend**: Laravel 11+ (PHP 8.2+)
- **Database**: MySQL 8.0+
- **Frontend**: Blade + Tailwind CSS + Alpine.js
- **Interaktivitas**: Livewire 3
- **Charts**: Chart.js / ECharts
- **Template**: TailAdmin Laravel
- **ML Integration**: Python scripts via exec() atau HTTP API

---

*Matriks ini menjadi referensi untuk tracking implementasi*
