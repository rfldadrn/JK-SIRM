# BRD — Sistem Informasi Manajemen Risiko (SIMR) UNP
**Versi:** 1.0 | **Stack:** Laravel 11 + MySQL 8 + Tailwind CSS | **Role:** 4 role

---

## 1. TECH STACK

| Layer | Teknologi |
|---|---|
| Backend | PHP 8.2 + Laravel 11 |
| Frontend | Blade + Tailwind CSS + Alpine.js + Chart.js |
| Database | MySQL 8.x |
| Auth | Laravel Breeze (session-based) |
| Storage | Local disk `storage/app/public` |
| Queue | Laravel Queue (database driver) |
| Export | `maatwebsite/excel` + `barryvdh/laravel-dompdf` |

```
app/
├── Http/Controllers/
│   ├── Auth/LoginController.php
│   ├── DashboardController.php
│   ├── RisikoController.php
│   ├── PenilaianController.php
│   ├── MitigasiController.php
│   ├── PemantauanController.php
│   ├── LaporanController.php
│   ├── NotifikasiController.php
│   └── Admin/
│       ├── UserController.php
│       ├── UnitKerjaController.php
│       ├── KategoriRisikoController.php
│       └── ThresholdController.php
├── Models/
│   ├── User.php, UnitKerja.php, Risiko.php
│   ├── KategoriRisiko.php, PenilaianRisiko.php
│   ├── Mitigasi.php, Pemantauan.php
│   ├── Notifikasi.php, Laporan.php, LogAktivitas.php
│   └── RiskThreshold.php
└── Services/
    ├── RiskMatrixService.php
    ├── EarlyWarningService.php
    └── NotifikasiService.php
```

---

## 2. ROLE & MATRIX HAK AKSES

| Fitur | Admin | Unit Kerja | Pengelola | Pimpinan |
|---|:---:|:---:|:---:|:---:|
| Kelola pengguna & sistem | ✅ | ❌ | ❌ | ❌ |
| Input risiko baru | ✅ | ✅ | ✅ | ❌ |
| Lihat semua risiko | ✅ | Unit sendiri | ✅ | ✅ |
| Nilai risiko | ✅ | Milik sendiri | ✅ | ❌ |
| Buat rencana mitigasi | ✅ | ❌ | ✅ | ❌ |
| Update progres mitigasi | ✅ | Jika PIC | ✅ | ❌ |
| Review & approve risiko | ❌ | ❌ | ✅ | ✅ |
| Dashboard eksekutif | ✅ | Terbatas | ✅ | ✅ |
| Generate laporan & ekspor | ✅ | ❌ | ✅ | ✅ |
| Log aktivitas | ✅ | ❌ | ❌ | ❌ |

---

## 3. DATABASE DDL LENGKAP

```sql
-- ================================================
-- unit_kerja
-- ================================================
CREATE TABLE unit_kerja (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_unit  VARCHAR(20)  NOT NULL UNIQUE,
    nama_unit  VARCHAR(100) NOT NULL,
    jenis_unit ENUM('fakultas','biro','lembaga','upt','sekolah') NOT NULL,
    deskripsi  TEXT,
    is_active  TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO unit_kerja (kode_unit, nama_unit, jenis_unit) VALUES
('FIP',      'Fakultas Ilmu Pendidikan',                    'fakultas'),
('FBS',      'Fakultas Bahasa dan Seni',                    'fakultas'),
('FMIPA',    'Fakultas Matematika dan IPA',                 'fakultas'),
('FIS',      'Fakultas Ilmu Sosial',                        'fakultas'),
('FT',       'Fakultas Teknik',                             'fakultas'),
('FIK',      'Fakultas Ilmu Keolahragaan',                  'fakultas'),
('FE',       'Fakultas Ekonomi',                            'fakultas'),
('FPP',      'Fakultas Pariwisata dan Perhotelan',          'fakultas'),
('FPsi',     'Fakultas Psikologi',                          'fakultas'),
('FH',       'Fakultas Hukum',                              'fakultas'),
('SPS',      'Sekolah Pascasarjana',                        'sekolah'),
('BIRO-AUK', 'Biro Administrasi Umum & Keuangan',          'biro'),
('BIRO-AKD', 'Biro Administrasi Akademik',                  'biro'),
('LP2M',     'Lembaga Penelitian & Pengabdian Masyarakat',  'lembaga'),
('LP3M',     'Lembaga Pengembangan Pembelajaran',           'lembaga');

-- ================================================
-- users
-- ================================================
CREATE TABLE users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama          VARCHAR(100) NOT NULL,
    email         VARCHAR(100) NOT NULL UNIQUE,
    password      VARCHAR(255) NOT NULL,
    role          ENUM('admin','unit_kerja','pengelola','pimpinan') NOT NULL,
    unit_kerja_id INT UNSIGNED NULL,
    nip           VARCHAR(30)  NULL,
    jabatan       VARCHAR(100) NULL,
    no_hp         VARCHAR(20)  NULL,
    foto          VARCHAR(255) NULL,
    is_active     TINYINT(1) NOT NULL DEFAULT 1,
    last_login_at TIMESTAMP NULL,
    remember_token VARCHAR(100) NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (unit_kerja_id) REFERENCES unit_kerja(id) ON DELETE SET NULL
);

-- ================================================
-- kategori_risiko
-- ================================================
CREATE TABLE kategori_risiko (
    id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode      VARCHAR(10)  NOT NULL UNIQUE,
    nama      VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    warna_hex VARCHAR(7) DEFAULT '#6B7280',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO kategori_risiko (kode, nama, deskripsi, warna_hex) VALUES
('ADM', 'Administratif',        'Risiko proses administrasi & tata kelola',   '#3B82F6'),
('OPS', 'Operasional',          'Risiko operasional sehari-hari',              '#10B981'),
('KEU', 'Keuangan',             'Risiko pengelolaan keuangan & anggaran',      '#F59E0B'),
('SDM', 'Sumber Daya Manusia',  'Risiko SDM, rekrutmen, kompetensi',           '#8B5CF6'),
('TI',  'Teknologi Informasi',  'Risiko sistem IT, keamanan data',             '#EF4444'),
('HKM', 'Hukum & Kepatuhan',    'Risiko regulasi, kepatuhan, akreditasi',     '#EC4899'),
('REP', 'Reputasi',             'Risiko citra institusi',                      '#F97316'),
('AKD', 'Akademik',             'Risiko penyelenggaraan tridharma',            '#06B6D4');

-- ================================================
-- risiko
-- ================================================
CREATE TABLE risiko (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_risiko       VARCHAR(25)  NOT NULL UNIQUE,
    -- Format: {KODE_UNIT}/{KODE_KAT}/{TAHUN}/{NO_URUT} contoh: FT/OPS/2025/001
    judul             VARCHAR(200) NOT NULL,
    deskripsi         TEXT NOT NULL,
    penyebab          TEXT,
    dampak_potensial  TEXT,
    kategori_id       INT UNSIGNED NOT NULL,
    unit_kerja_id     INT UNSIGNED NOT NULL,
    pemilik_risiko_id INT UNSIGNED NOT NULL,
    status            ENUM('draft','diajukan','direview','disetujui','ditolak','selesai') NOT NULL DEFAULT 'draft',
    tahun             YEAR NOT NULL,
    semester          TINYINT(1) NOT NULL DEFAULT 1, -- 1=Ganjil, 2=Genap
    file_lampiran     VARCHAR(255) NULL,
    catatan_penolakan TEXT NULL,
    reviewed_by       INT UNSIGNED NULL,
    reviewed_at       TIMESTAMP NULL,
    approved_by       INT UNSIGNED NULL,
    approved_at       TIMESTAMP NULL,
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id)       REFERENCES kategori_risiko(id),
    FOREIGN KEY (unit_kerja_id)     REFERENCES unit_kerja(id),
    FOREIGN KEY (pemilik_risiko_id) REFERENCES users(id),
    FOREIGN KEY (reviewed_by)       REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (approved_by)       REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_risiko_status   (status),
    INDEX idx_risiko_unit     (unit_kerja_id),
    INDEX idx_risiko_kategori (kategori_id),
    INDEX idx_risiko_tahun    (tahun, semester)
);

-- ================================================
-- penilaian_risiko
-- ================================================
CREATE TABLE penilaian_risiko (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    risiko_id         INT UNSIGNED NOT NULL,
    penilai_id        INT UNSIGNED NOT NULL,
    kemungkinan       TINYINT(1) NOT NULL, -- 1=Sangat Rendah .. 5=Sangat Tinggi
    dampak            TINYINT(1) NOT NULL, -- 1=Tidak Signifikan .. 5=Katastrofik
    skor_risiko       TINYINT(2) NOT NULL, -- kemungkinan x dampak (1-25)
    level_risiko      ENUM('sangat_rendah','rendah','sedang','tinggi','sangat_tinggi') NOT NULL,
    jenis_penilaian   ENUM('inherent','residual') NOT NULL DEFAULT 'inherent',
    catatan           TEXT,
    tanggal_penilaian DATE NOT NULL,
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (risiko_id)  REFERENCES risiko(id) ON DELETE CASCADE,
    FOREIGN KEY (penilai_id) REFERENCES users(id),
    INDEX idx_penilaian_risiko  (risiko_id),
    INDEX idx_penilaian_tanggal (tanggal_penilaian)
);
-- Level dari skor: 1-4=sangat_rendah, 5-8=rendah, 9-14=sedang, 15-19=tinggi, 20-25=sangat_tinggi

-- ================================================
-- mitigasi
-- ================================================
CREATE TABLE mitigasi (
    id                     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    risiko_id              INT UNSIGNED NOT NULL,
    jenis_pengendalian     ENUM('preventif','korektif','detektif','direktif') NOT NULL,
    rencana_aksi           TEXT NOT NULL,
    penanggung_jawab_id    INT UNSIGNED NOT NULL,
    sumber_daya            VARCHAR(255) NULL,
    target_selesai         DATE NOT NULL,
    status                 ENUM('belum_mulai','sedang_berjalan','selesai','ditunda','dibatalkan') NOT NULL DEFAULT 'belum_mulai',
    progres_persen         TINYINT(3) NOT NULL DEFAULT 0,
    hasil_aktual           TEXT NULL,
    tanggal_selesai_aktual DATE NULL,
    dibuat_oleh            INT UNSIGNED NOT NULL,
    created_at             TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at             TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (risiko_id)           REFERENCES risiko(id) ON DELETE CASCADE,
    FOREIGN KEY (penanggung_jawab_id) REFERENCES users(id),
    FOREIGN KEY (dibuat_oleh)         REFERENCES users(id),
    INDEX idx_mitigasi_risiko  (risiko_id),
    INDEX idx_mitigasi_pj      (penanggung_jawab_id),
    INDEX idx_mitigasi_target  (target_selesai)
);

-- ================================================
-- pemantauan
-- ================================================
CREATE TABLE pemantauan (
    id                   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    risiko_id            INT UNSIGNED NOT NULL,
    mitigasi_id          INT UNSIGNED NULL,
    pemantau_id          INT UNSIGNED NOT NULL,
    hasil_pemantauan     TEXT NOT NULL,
    kondisi_terkini      ENUM('membaik','tetap','memburuk') NOT NULL,
    tindak_lanjut        TEXT,
    status_tindak_lanjut ENUM('diperlukan','sedang_proses','selesai','tidak_diperlukan') NOT NULL DEFAULT 'tidak_diperlukan',
    tanggal_pantau          DATE NOT NULL,
    jadwal_pantau_berikut   DATE NULL,
    created_at           TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (risiko_id)   REFERENCES risiko(id) ON DELETE CASCADE,
    FOREIGN KEY (mitigasi_id) REFERENCES mitigasi(id) ON DELETE SET NULL,
    FOREIGN KEY (pemantau_id) REFERENCES users(id),
    INDEX idx_pemantauan_risiko  (risiko_id),
    INDEX idx_pemantauan_jadwal  (jadwal_pantau_berikut)
);

-- ================================================
-- notifikasi
-- ================================================
CREATE TABLE notifikasi (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    penerima_id INT UNSIGNED NOT NULL,
    pengirim_id INT UNSIGNED NULL,
    risiko_id   INT UNSIGNED NULL,
    judul       VARCHAR(200) NOT NULL,
    pesan       TEXT NOT NULL,
    jenis       ENUM('early_warning','status_update','mitigasi_jatuh_tempo','review_required','approval_required','eskalasi','info') NOT NULL,
    is_read     TINYINT(1) NOT NULL DEFAULT 0,
    read_at     TIMESTAMP NULL,
    action_url  VARCHAR(255) NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (penerima_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (pengirim_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (risiko_id)   REFERENCES risiko(id) ON DELETE SET NULL,
    INDEX idx_notif_penerima_read (penerima_id, is_read)
);

-- ================================================
-- laporan
-- ================================================
CREATE TABLE laporan (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    judul         VARCHAR(200) NOT NULL,
    jenis         ENUM('ringkasan_eksekutif','per_unit','per_kategori','tren_risiko','kinerja_mitigasi','custom') NOT NULL,
    periode_awal  DATE NOT NULL,
    periode_akhir DATE NOT NULL,
    unit_kerja_id INT UNSIGNED NULL, -- NULL = semua unit
    parameter     JSON NULL,
    file_pdf      VARCHAR(255) NULL,
    file_excel    VARCHAR(255) NULL,
    dibuat_oleh   INT UNSIGNED NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (dibuat_oleh)   REFERENCES users(id),
    FOREIGN KEY (unit_kerja_id) REFERENCES unit_kerja(id) ON DELETE SET NULL
);

-- ================================================
-- risk_threshold
-- ================================================
CREATE TABLE risk_threshold (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_threshold VARCHAR(100) NOT NULL,
    skor_minimal   TINYINT(2) NOT NULL,
    skor_maksimal  TINYINT(2) NOT NULL,
    level          ENUM('sangat_rendah','rendah','sedang','tinggi','sangat_tinggi') NOT NULL,
    warna_hex      VARCHAR(7) NOT NULL,
    notif_otomatis TINYINT(1) NOT NULL DEFAULT 1,
    updated_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO risk_threshold (nama_threshold, skor_minimal, skor_maksimal, level, warna_hex) VALUES
('Sangat Rendah',  1,  4,  'sangat_rendah', '#22C55E'),
('Rendah',         5,  8,  'rendah',        '#86EFAC'),
('Sedang',         9,  14, 'sedang',        '#FCD34D'),
('Tinggi',        15, 19,  'tinggi',        '#F97316'),
('Sangat Tinggi', 20, 25,  'sangat_tinggi', '#EF4444');

-- ================================================
-- log_aktivitas
-- ================================================
CREATE TABLE log_aktivitas (
    id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id      INT UNSIGNED NULL,
    nama_user    VARCHAR(100) NULL,
    role_user    VARCHAR(20) NULL,
    aksi         VARCHAR(100) NOT NULL,
    tabel_target VARCHAR(50) NULL,
    record_id    INT UNSIGNED NULL,
    detail       JSON NULL,
    ip_address   VARCHAR(45) NULL,
    user_agent   VARCHAR(255) NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_log_user    (user_id),
    INDEX idx_log_tabel   (tabel_target, record_id),
    INDEX idx_log_tanggal (created_at)
);
```

---

## 4. FUNCTIONAL REQUIREMENTS

### FR-AUTH
- Login email + password → redirect dashboard per role
- Forgot password via email (Laravel built-in)
- Session timeout 2 jam idle
- Catat `last_login_at` setiap login

### FR-RSK: Identifikasi Risiko
- Form: judul, deskripsi, penyebab, dampak potensial, kategori, tahun, semester, upload (PDF/DOC/DOCX max 5MB)
- Kode auto-generate: `{KODE_UNIT}/{KODE_KAT}/{TAHUN}/{NO_URUT}` → contoh: `FT/OPS/2025/001`
- Simpan sebagai draft atau langsung ajukan
- Edit hanya jika status = `draft` atau `ditolak`
- Halaman detail: tab Info | Penilaian | Mitigasi | Pemantauan | Histori

### FR-PEN: Penilaian Risiko

**Skala Kemungkinan:**
| Skor | Label | Frekuensi |
|---|---|---|
| 1 | Sangat Rendah | <5%/tahun |
| 2 | Rendah | 5–25% |
| 3 | Sedang | 26–50% |
| 4 | Tinggi | 51–75% |
| 5 | Sangat Tinggi | >75% |

**Skala Dampak:**
| Skor | Label | Deskripsi |
|---|---|---|
| 1 | Tidak Signifikan | Tidak ganggu operasional |
| 2 | Minor | Dampak kecil, rutin ditangani |
| 3 | Moderat | Perlu penanganan khusus |
| 4 | Mayor | Mengganggu operasional signifikan |
| 5 | Katastrofik | Mengancam keberlangsungan |

- Heatmap matriks 5×5 visual saat input, titik posisi skor terkini
- Skor = kemungkinan × dampak, level dari tabel `risk_threshold`
- Histori tersimpan semua (tidak overwrite) untuk tracking tren
- Penilaian `residual` hanya boleh setelah ada mitigasi `selesai`

### FR-MIT: Mitigasi
- Jenis pengendalian: `preventif` | `detektif` | `korektif` | `direktif`
- Assign PIC → notifikasi otomatis ke PIC
- PIC update progres 0–100% + hasil aktual
- Status otomatis `selesai` jika progres = 100
- Notifikasi reminder H-7 dan H-1 sebelum deadline ke PIC + pengelola

### FR-PMT: Pemantauan
- Pengelola catat: hasil, kondisi (membaik/tetap/memburuk), tindak lanjut, jadwal pantau berikutnya
- Notifikasi otomatis ke pengelola pada `jadwal_pantau_berikut`
- Timeline histori tampil di detail risiko

### FR-EWS: Early Warning System
- Auto-flag risiko jika skor ≥ 15 (level tinggi)
- Notifikasi ke pengelola + pimpinan saat skor ≥ 15
- Badge merah di dashboard untuk risiko EWS belum dimitigasi
- Eskalasi: risiko skor ≥ 15 tanpa mitigasi aktif > 7 hari → notif ke pimpinan

### FR-DSH: Dashboard

| Dashboard | Konten |
|---|---|
| Unit Kerja | KPI unit, pie level, daftar risiko terkini |
| Pengelola | KPI semua unit, heatmap agregat, bar per-unit, line tren 12 bulan, daftar butuh tindakan |
| Pimpinan | KPI eksekutif (4 card), pie per-kategori, bar per-unit, line tren, top 10 risiko tertinggi |

**KPI Pimpinan:**
- Total Risiko (semua status kecuali draft)
- Risiko Kritis (skor ≥ 15, bukan selesai)
- % Termitigasi (risiko ada mitigasi / total disetujui × 100)
- Risiko Selesai (status=selesai)

### FR-LAP: Laporan
- Jenis: Ringkasan Eksekutif | Per Unit | Per Kategori | Tren Risiko | Kinerja Mitigasi
- Filter: periode tanggal, unit, kategori, level
- Ekspor PDF (DomPDF) + Excel (Maatwebsite)
- Histori laporan tersimpan, dapat diunduh ulang

### FR-NOT: Notifikasi

| Event | Penerima |
|---|---|
| Risiko baru diajukan | Pengelola |
| Risiko disetujui | Pemilik risiko |
| Risiko ditolak | Pemilik risiko |
| Skor risiko ≥ 15 | Pengelola + Pimpinan |
| Ditugaskan sebagai PIC | PIC bersangkutan |
| H-7 & H-1 deadline mitigasi | PIC + Pengelola |
| Jadwal pemantauan tiba | Pengelola |
| Eskalasi > 7 hari tanpa mitigasi | Pimpinan |

---

## 5. ALUR SISTEM (FLOW)

### Alur Utama

```
[UNIT KERJA]
  │
  ▼
1. Input risiko → status: DRAFT
  ▼
2. Ajukan → status: DIAJUKAN → notif ke Pengelola

[PENGELOLA]
  ├─ TOLAK → status: DITOLAK → notif ke Unit Kerja → balik ke DRAFT
  └─ REVIEW → status: DIREVIEW
                  │
                  ▼
             Penilaian Risiko (skor, level)
                  │
                  ├─ Skor ≥ 15 → EWS: notif ke Pengelola + Pimpinan
                  └─ Submit ke Pimpinan

[PIMPINAN]
  ├─ TOLAK → notif ke Unit Kerja & Pengelola
  └─ SETUJUI → status: DISETUJUI → notif ke Pengelola
                    │
                    ▼
           [PENGELOLA] Buat Rencana Mitigasi
                    ▼
           Assign PIC → notif ke PIC
                    ▼
           [PIC] Update progres 0–100%
                    ▼
           [PENGELOLA] Pemantauan berkala
                    ▼
           Semua mitigasi selesai → status: SELESAI ✅
```

### Alur Early Warning

```
Setiap penilaian disimpan:
  RiskMatrixService::calculateLevel()
    │
    ├─ Skor < 15 → tidak ada aksi
    └─ Skor ≥ 15
          │
          ├─ Sudah ada notif EWS hari ini? → skip
          └─ Belum → kirim notif EWS ke semua pengelola + pimpinan
                        │
                        └─ Risiko tanpa mitigasi aktif > 7 hari?
                               └─ Ya → kirim notif ESKALASI ke Pimpinan
```

### Alur Reminder (Scheduled Daily 08:00)

```
mitigasi WHERE target_selesai = TODAY + 7 → notif H-7 ke PIC + Pengelola
mitigasi WHERE target_selesai = TODAY + 1 → notif H-1 ke PIC + Pengelola
pemantauan WHERE jadwal_pantau_berikut = TODAY → notif ke Pengelola
```

---

## 6. API ENDPOINTS (Laravel Routes)

```php
// AUTH
Route::get('/login',   [LoginController::class, 'showForm'])->name('login');
Route::post('/login',  [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('/forgot-password', [ForgotPasswordController::class, 'send']);
Route::post('/reset-password',  [ResetPasswordController::class, 'reset']);

Route::middleware(['auth', 'check.role'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [ProfilController::class, 'edit']);
    Route::put('/profil', [ProfilController::class, 'update']);

    // RISIKO
    Route::resource('risiko', RisikoController::class);
    Route::post('/risiko/{id}/ajukan',  [RisikoController::class, 'ajukan']);
    Route::post('/risiko/{id}/review',  [RisikoController::class, 'review']);
    Route::post('/risiko/{id}/setujui', [RisikoController::class, 'setujui']);
    Route::post('/risiko/{id}/tolak',   [RisikoController::class, 'tolak']);
    Route::post('/risiko/{id}/selesai', [RisikoController::class, 'selesai']);

    // PENILAIAN
    Route::get('/risiko/{id}/penilaian',            [PenilaianController::class, 'index']);
    Route::post('/risiko/{id}/penilaian',           [PenilaianController::class, 'store']);
    Route::get('/risiko/{id}/penilaian/{pid}/edit', [PenilaianController::class, 'edit']);
    Route::put('/risiko/{id}/penilaian/{pid}',      [PenilaianController::class, 'update']);

    // MITIGASI
    Route::get('/risiko/{id}/mitigasi',                        [MitigasiController::class, 'index']);
    Route::post('/risiko/{id}/mitigasi',                       [MitigasiController::class, 'store']);
    Route::get('/risiko/{id}/mitigasi/{mid}/edit',             [MitigasiController::class, 'edit']);
    Route::put('/risiko/{id}/mitigasi/{mid}',                  [MitigasiController::class, 'update']);
    Route::patch('/risiko/{id}/mitigasi/{mid}/update-progres', [MitigasiController::class, 'updateProgres']);

    // PEMANTAUAN
    Route::get('/risiko/{id}/pemantauan',  [PemantauanController::class, 'index']);
    Route::post('/risiko/{id}/pemantauan', [PemantauanController::class, 'store']);

    // EARLY WARNING
    Route::get('/early-warning', [EarlyWarningController::class, 'index'])->name('early-warning');

    // LAPORAN
    Route::get('/laporan',              [LaporanController::class, 'index']);
    Route::get('/laporan/create',       [LaporanController::class, 'create']);
    Route::post('/laporan/generate',    [LaporanController::class, 'generate']);
    Route::get('/laporan/{id}/preview', [LaporanController::class, 'preview']);
    Route::get('/laporan/{id}/pdf',     [LaporanController::class, 'downloadPdf']);
    Route::get('/laporan/{id}/excel',   [LaporanController::class, 'downloadExcel']);

    // NOTIFIKASI
    Route::get('/notifikasi',             [NotifikasiController::class, 'index']);
    Route::post('/notifikasi/{id}/read',  [NotifikasiController::class, 'markRead']);
    Route::post('/notifikasi/read-all',   [NotifikasiController::class, 'markAllRead']);

    // ADMIN
    Route::prefix('admin')->middleware('role:admin')->group(function () {
        Route::resource('users',     Admin\UserController::class);
        Route::post('users/{id}/reset-password', [Admin\UserController::class, 'resetPassword']);
        Route::post('users/{id}/toggle-active',  [Admin\UserController::class, 'toggleActive']);
        Route::resource('unit-kerja',Admin\UnitKerjaController::class);
        Route::resource('kategori',  Admin\KategoriRisikoController::class);
        Route::get('threshold',      [Admin\ThresholdController::class, 'index']);
        Route::put('threshold/{id}', [Admin\ThresholdController::class, 'update']);
        Route::get('log-aktivitas',  [Admin\LogAktivitasController::class, 'index']);
    });
});
```

---

## 7. UI PAGES & BLADE COMPONENTS

### Halaman

| Route | Halaman | Role |
|---|---|---|
| `/login` | Login | Semua |
| `/dashboard` | Dashboard (view per role) | Semua |
| `/risiko` | Daftar risiko + filter | Semua |
| `/risiko/create` | Form input risiko | Admin, Unit, Pengelola |
| `/risiko/{id}` | Detail (tab view) | Sesuai hak akses |
| `/risiko/{id}/edit` | Form edit | Admin, Pemilik (draft/ditolak) |
| `/early-warning` | Daftar risiko EWS | Admin, Pengelola, Pimpinan |
| `/laporan` | Generate & histori laporan | Admin, Pengelola, Pimpinan |
| `/notifikasi` | Semua notifikasi | Semua |
| `/admin/users` | Kelola pengguna | Admin |
| `/admin/unit-kerja` | Kelola unit | Admin |
| `/admin/kategori` | Kelola kategori | Admin |
| `/admin/threshold` | Konfigurasi threshold | Admin |
| `/admin/log-aktivitas` | Audit log | Admin |
| `/profil` | Edit profil | Semua |

### Sidebar Navigasi per Role

```
Admin:      Dashboard | Risiko | Early Warning | Laporan | Notifikasi
            [Admin] Pengguna | Unit Kerja | Kategori | Threshold | Log

Unit Kerja: Dashboard | Risiko Saya | Mitigasi Saya | Notifikasi

Pengelola:  Dashboard | Semua Risiko | Early Warning | Mitigasi
            Pemantauan | Laporan | Notifikasi

Pimpinan:   Dashboard | Semua Risiko | Early Warning | Laporan | Notifikasi
```

### Blade Components

```blade
{{-- Badge level risiko --}}
<x-risk-level-badge :level="$risiko->levelTerkini" />
{{-- sangat_rendah=#22C55E, rendah=#86EFAC, sedang=#FCD34D, tinggi=#F97316, sangat_tinggi=#EF4444 --}}

{{-- Badge status workflow --}}
<x-status-badge :status="$risiko->status" />
{{-- draft=abu, diajukan=biru, direview=ungu, disetujui=hijau, ditolak=merah, selesai=teal --}}

{{-- Heatmap matriks 5x5 --}}
<x-risk-matrix :kemungkinan="$penilaian->kemungkinan" :dampak="$penilaian->dampak" />

{{-- Dropdown notifikasi navbar --}}
<x-notifikasi-dropdown :count="$unread" :items="$latestNotif" />

{{-- Progress bar mitigasi --}}
<x-progress-bar :value="$mitigasi->progres_persen" :status="$mitigasi->status" />

{{-- KPI card --}}
<x-stat-card title="Total Risiko" :value="42" icon="shield" color="blue" />

{{-- Charts (Chart.js) --}}
<x-chart-donut id="chart-level" :data="$levelData" />
<x-chart-bar   id="chart-unit"  :data="$unitData" />
<x-chart-line  id="chart-tren"  :data="$trenData" />
```

---

## 8. BUSINESS RULES & VALIDASI

### Validasi Form

```php
// Risiko
'judul'         => 'required|string|min:10|max:200',
'deskripsi'     => 'required|string|min:20',
'kategori_id'   => 'required|exists:kategori_risiko,id',
'tahun'         => 'required|integer|min:2020|max:'.(date('Y')+1),
'semester'      => 'required|in:1,2',
'file_lampiran' => 'nullable|file|mimes:pdf,doc,docx|max:5120',

// Penilaian
'kemungkinan'       => 'required|integer|between:1,5',
'dampak'            => 'required|integer|between:1,5',
'jenis_penilaian'   => 'required|in:inherent,residual',
'tanggal_penilaian' => 'required|date|before_or_equal:today',

// Mitigasi
'jenis_pengendalian'  => 'required|in:preventif,korektif,detektif,direktif',
'rencana_aksi'        => 'required|string|min:20',
'penanggung_jawab_id' => 'required|exists:users,id',
'target_selesai'      => 'required|date|after_or_equal:today',
'progres_persen'      => 'required|integer|between:0,100',
```

### Workflow Status

| Dari | Ke | Oleh | Syarat |
|---|---|---|---|
| draft | diajukan | Pemilik | — |
| diajukan | direview | Pengelola | — |
| diajukan | ditolak | Pengelola | Wajib isi catatan_penolakan |
| direview | disetujui | Pengelola / Pimpinan | — |
| direview | ditolak | Pengelola / Pimpinan | Wajib isi catatan |
| ditolak | draft | Otomatis | Dapat diedit ulang |
| disetujui | selesai | Pengelola | Semua mitigasi = selesai |

### Aturan Bisnis Tambahan
- Kode risiko auto-generate, tidak dapat diedit manual
- Edit risiko hanya jika status = `draft` atau `ditolak`
- Penilaian `residual` hanya setelah ada mitigasi status `selesai`
- Progres mitigasi tidak bisa dikurangi (kecuali admin)
- PIC mitigasi harus user aktif (`is_active = 1`)
- Satu risiko maksimal 10 rencana mitigasi aktif bersamaan

---

## 9. NON-FUNCTIONAL REQUIREMENTS

| Aspek | Ketentuan |
|---|---|
| Keamanan | Bcrypt hash, CSRF semua form, middleware role-check, Eloquent ORM, file MIME validation |
| Performa | Pagination 15/hal, index DB kolom filter, eager loading, cache dashboard 5 menit |
| UI | Responsive mobile-first, Bahasa Indonesia, warna level konsisten, loading state tombol |
| Environment | PHP ≥8.1, Laravel 11, MySQL 8, queue worker, cron schedule |

### Setup Commands

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan queue:work --daemon
# Cron job: * * * * * cd /path && php artisan schedule:run >> /dev/null 2>&1
```

### .env Minimal

```env
APP_NAME="SIMR UNP"
APP_URL=http://localhost
DB_CONNECTION=mysql
DB_DATABASE=simr_unp
DB_USERNAME=root
DB_PASSWORD=
MAIL_MAILER=smtp
QUEUE_CONNECTION=database
FILESYSTEM_DISK=public
```

---

## 10. PROMPT VIBE CODING

### Prompt Utama (Lovable / Bolt / v0 / Cursor)

```
Bangun aplikasi web "Sistem Informasi Manajemen Risiko (SIMR) Universitas Negeri Padang".

TECH STACK: PHP 8.2 + Laravel 11 + MySQL 8 + Tailwind CSS + Alpine.js + Chart.js

4 ROLE:
- admin       → akses penuh, kelola sistem & pengguna
- unit_kerja  → input risiko unit sendiri, update progres mitigasi jika ditugaskan sebagai PIC
- pengelola   → review, nilai, buat mitigasi, pantau semua risiko
- pimpinan    → monitoring dashboard eksekutif, approve/reject risiko

DATABASE: [paste seluruh DDL dari seksi 3]

BANGUN DALAM URUTAN INI:
1. Migration + seeder (unit kerja UNP, kategori, threshold, admin default: admin@unp.ac.id / password)
2. Auth + middleware CheckRole + redirect dashboard per role
3. Layout app.blade.php: sidebar per role, navbar dengan badge notifikasi, flash message
4. CRUD Risiko + workflow status (draft→diajukan→direview→disetujui/ditolak→selesai)
5. Penilaian risiko + heatmap matriks 5×5 visual
6. Modul mitigasi + update progres oleh PIC
7. Notifikasi in-app: badge navbar, dropdown 5 terbaru, halaman /notifikasi
8. Dashboard per role dengan KPI cards + Chart.js
9. Halaman /early-warning untuk risiko skor ≥ 15
10. Generate laporan + ekspor PDF & Excel

BUSINESS RULES KRITIS:
- Kode risiko auto-generate: {KODE_UNIT}/{KODE_KAT}/{TAHUN}/{NO_URUT} contoh: FT/OPS/2025/001
- Skor = kemungkinan × dampak; level: 1-4=sangat_rendah, 5-8=rendah, 9-14=sedang, 15-19=tinggi, 20-25=sangat_tinggi
- Edit risiko hanya jika status = draft atau ditolak
- Penilaian residual hanya setelah ada mitigasi selesai
- Progres mitigasi tidak dapat dikurangi (kecuali admin)

UI:
- Tailwind CSS, full Bahasa Indonesia, responsive
- Warna level: #22C55E (sangat rendah) → #86EFAC (rendah) → #FCD34D (sedang) → #F97316 (tinggi) → #EF4444 (sangat tinggi)
- Buat Blade components: x-risk-level-badge, x-status-badge, x-progress-bar, x-stat-card
- Sidebar berbeda per role (lihat seksi 7 BRD)

Mulai dari migration + seeder + auth + layout + dashboard routing.
```

---

### Prompt Modul: Penilaian + Heatmap

```
Tambahkan modul penilaian risiko (tab Penilaian di halaman detail risiko).

Form input:
- kemungkinan: select 1-5 dengan label (Sangat Rendah s/d Sangat Tinggi)
- dampak: select 1-5 dengan label (Tidak Signifikan s/d Katastrofik)
- jenis_penilaian: radio inherent/residual
- tanggal_penilaian: date input
- catatan: textarea opsional

Heatmap matriks 5×5:
- CSS grid 5 kolom × 5 baris
- Warna sel berdasarkan skor (kemungkinan × dampak):
  1-4=#22C55E, 5-8=#86EFAC, 9-14=#FCD34D, 15-19=#F97316, 20-25=#EF4444
- Tandai posisi skor terkini dengan dot/marker
- Update live saat user memilih kemungkinan/dampak (Alpine.js)

Backend (PenilaianController@store):
- Hitung skor = kemungkinan × dampak
- Tentukan level dari tabel risk_threshold
- Simpan ke penilaian_risiko (tidak overwrite, append)
- Panggil EarlyWarningService::checkAndNotify($risiko) jika skor >= 15

Tampilkan histori semua penilaian dalam tabel di bawah form.
```

---

### Prompt Modul: EarlyWarningService

```
Buat app/Services/EarlyWarningService.php:

Method 1 - checkAndNotify(Risiko $risiko):
  - Ambil penilaian terbaru risiko
  - Jika skor >= 15 DAN belum ada notifikasi jenis early_warning
    untuk risiko ini hari ini:
    → Buat notifikasi ke semua users WHERE role IN ('pengelola','pimpinan'):
      judul: "[PERINGATAN] Risiko {kode_risiko} level {level_risiko}"
      jenis: early_warning
      action_url: /risiko/{id}

Method 2 - checkEskalasi():
  - Query: risiko disetujui dengan penilaian terbaru skor >= 15
    AND tidak punya mitigasi status IN (belum_mulai, sedang_berjalan)
    AND approved_at < NOW() - interval 7 day
  - Buat notifikasi jenis 'eskalasi' ke semua users WHERE role = 'pimpinan'
    judul: "[ESKALASI] Risiko {kode_risiko} belum dimitigasi > 7 hari"

Daftarkan checkEskalasi() di Kernel schedule:
  $schedule->call([EarlyWarningService::class, 'checkEskalasi'])->dailyAt('08:00');
```

---

### Prompt Modul: Dashboard Pimpinan

```
Buat dashboard pimpinan di resources/views/dashboard/pimpinan.blade.php.

Ambil data di DashboardController::pimpinan(), cache 5 menit.

ROW 1 — 4 KPI cards:
- Total Risiko: COUNT risiko WHERE status != draft
- Risiko Kritis: COUNT risiko dengan penilaian terbaru skor >= 15 AND status != selesai
- % Termitigasi: (COUNT risiko dengan min 1 mitigasi / total disetujui) × 100
- Risiko Selesai: COUNT WHERE status = selesai

ROW 2 — 3 chart (Chart.js via CDN):
- Pie chart: distribusi level risiko (5 warna threshold)
- Bar chart horizontal: jumlah risiko per unit kerja (top 10)
- Line chart: risiko baru per bulan 12 bulan terakhir

ROW 3 — Tabel top 10 risiko tertinggi:
  Kolom: kode_risiko | judul | unit_kerja | level (badge) | status (badge) | link detail

Kirim data dari controller sebagai @json() untuk Chart.js.
```

---

### Prompt Modul: Reminder Scheduled Job

```
Tambahkan scheduled commands di app/Console/Kernel.php:

1. Command: reminders:mitigasi
   Jalankan: harian jam 08:00
   Logic:
   - Query mitigasi WHERE status IN (belum_mulai, sedang_berjalan)
     AND target_selesai = CURDATE() + INTERVAL 7 DAY
     → Notifikasi H-7 ke penanggung_jawab_id + semua pengelola
   - Query mitigasi WHERE status IN (belum_mulai, sedang_berjalan)
     AND target_selesai = CURDATE() + INTERVAL 1 DAY
     → Notifikasi H-1 ke penanggung_jawab_id + semua pengelola

2. Command: reminders:pemantauan
   Jalankan: harian jam 08:00
   Logic:
   - Query pemantauan WHERE jadwal_pantau_berikut = CURDATE()
     → Notifikasi ke pemantau_id (pengelola)
     judul: "Jadwal pemantauan risiko {kode_risiko} hari ini"

3. Panggil EarlyWarningService::checkEskalasi() harian jam 08:00
```

---

### Prompt Modul: Laporan + Ekspor

```
Buat modul laporan lengkap.

LaporanController:
- index(): tampil histori laporan yang pernah dibuat
- create(): form pilih jenis + filter periode, unit, kategori, level
- generate(): proses data, simpan record ke tabel laporan, redirect ke preview
- preview(): tampil laporan dalam format HTML (layouts/print.blade.php)
- downloadPdf(): generate PDF via DomPDF dari view yang sama
- downloadExcel(): generate Excel via Maatwebsite

Jenis laporan:
1. ringkasan_eksekutif: total per level, per unit, per kategori (semua unit)
2. per_unit: filter 1 unit kerja, detail semua risikonya
3. per_kategori: filter kategori, semua risiko dalam kategori
4. tren_risiko: perbandingan jumlah risiko per bulan antar 2 periode
5. kinerja_mitigasi: % selesai, ketepatan waktu, progres rata-rata

Layout print (layouts/print.blade.php):
- Header: Logo UNP + nama laporan + periode + tanggal cetak
- Konten: tabel data + summary
- Footer: nama pembuat + halaman

Install: composer require maatwebsite/excel barryvdh/laravel-dompdf
```

---

*Dokumen ini adalah BRD untuk penelitian "Rancang Bangun Sistem Informasi Manajemen Risiko UNP Berbasis Web"*
*Gunakan seluruh dokumen ini sebagai konteks lengkap saat melakukan vibe coding.*
