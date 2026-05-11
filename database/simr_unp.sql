-- Dummy data risiko
INSERT INTO risiko (kode_risiko, judul, deskripsi, penyebab, dampak_potensial, kategori_id, unit_kerja_id, pemilik_risiko_id, status, tahun, semester, file_lampiran, catatan_penolakan, reviewed_by, reviewed_at, approved_by, approved_at)
VALUES
('RSK-001', 'Keterlambatan Proyek Gedung Baru', 'Proyek pembangunan gedung baru mengalami keterlambatan.', 'Keterbatasan tenaga kerja, cuaca buruk', 'Keterlambatan operasional, biaya tambahan', 2, 5, 2, 'diajukan', 2026, 1, NULL, NULL, NULL, NULL, NULL, NULL),
('RSK-002', 'Kebocoran Data Mahasiswa', 'Data mahasiswa berpotensi bocor ke pihak luar.', 'Keamanan sistem TI lemah', 'Kerugian reputasi, sanksi hukum', 5, 3, 2, 'direview', 2026, 1, NULL, NULL, 3, '2026-05-01 10:00:00', NULL, NULL),
('RSK-003', 'Kekurangan Dana Operasional', 'Dana operasional fakultas tidak mencukupi kebutuhan.', 'Pengelolaan anggaran kurang optimal', 'Gangguan layanan pendidikan', 3, 1, 2, 'disetujui', 2026, 1, NULL, NULL, 3, '2026-05-02 09:00:00', 4, '2026-05-03 08:00:00'),
('RSK-004', 'Tingkat Kehadiran Dosen Rendah', 'Banyak dosen tidak hadir sesuai jadwal.', 'Motivasi rendah, beban kerja tinggi', 'Penurunan kualitas pembelajaran', 4, 2, 2, 'ditolak', 2026, 1, NULL, 'Kurang bukti pendukung', 3, '2026-05-04 11:00:00', NULL, NULL),
('RSK-005', 'Kerusakan Server Akademik', 'Server utama akademik sering mengalami kerusakan.', 'Perangkat keras usang', 'Gangguan layanan akademik', 5, 3, 2, 'selesai', 2026, 1, NULL, NULL, 3, '2026-05-05 12:00:00', 4, '2026-05-06 13:00:00');
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS log_aktivitas;
DROP TABLE IF EXISTS laporan;
DROP TABLE IF EXISTS notifikasi;
DROP TABLE IF EXISTS pemantauan;
DROP TABLE IF EXISTS mitigasi;
DROP TABLE IF EXISTS penilaian_risiko;
DROP TABLE IF EXISTS risiko;
DROP TABLE IF EXISTS risk_threshold;
DROP TABLE IF EXISTS kategori_risiko;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS unit_kerja;

SET FOREIGN_KEY_CHECKS = 1;

-- Dummy data mitigasi
INSERT INTO mitigasi (risiko_id, jenis_pengendalian, rencana_aksi, penanggung_jawab_id, sumber_daya, target_selesai, status, progres_persen, hasil_aktual, tanggal_selesai_aktual, dibuat_oleh)
VALUES
(1, 'preventif', 'Meningkatkan pengawasan proyek dan menambah tenaga kerja.', 2, 'Dana tambahan, tenaga kerja', '2026-06-30', 'sedang_berjalan', 60, NULL, NULL, 2),
(2, 'detektif', 'Audit keamanan sistem TI secara berkala.', 3, 'Tim IT, software audit', '2026-05-20', 'belum_mulai', 0, NULL, NULL, 3),
(3, 'korektif', 'Optimalisasi penggunaan dana dan monitoring anggaran.', 2, 'Tim keuangan', '2026-07-15', 'selesai', 100, 'Dana sudah dialokasikan ulang.', '2026-07-10', 2),
(4, 'direktif', 'Pemberian insentif kehadiran dan monitoring absensi.', 2, 'Dana insentif', '2026-05-31', 'ditunda', 20, NULL, NULL, 2),
(5, 'preventif', 'Penggantian perangkat keras server dan backup rutin.', 3, 'Dana pengadaan, hardware baru', '2026-06-10', 'sedang_berjalan', 50, NULL, NULL, 3);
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
('FIP','Fakultas Ilmu Pendidikan','fakultas'),
('FBS','Fakultas Bahasa dan Seni','fakultas'),
('FMIPA','Fakultas Matematika dan IPA','fakultas'),
('FIS','Fakultas Ilmu Sosial','fakultas'),
('FT','Fakultas Teknik','fakultas'),
('FIK','Fakultas Ilmu Keolahragaan','fakultas'),
('FE','Fakultas Ekonomi','fakultas'),
('FPP','Fakultas Pariwisata dan Perhotelan','fakultas'),
('FPsi','Fakultas Psikologi','fakultas'),
('FH','Fakultas Hukum','fakultas'),
('SPS','Sekolah Pascasarjana','sekolah'),
('BIRO-AUK','Biro Administrasi Umum & Keuangan','biro'),
('BIRO-AKD','Biro Administrasi Akademik','biro'),
('LP2M','Lembaga Penelitian & Pengabdian Masyarakat','lembaga'),
('LP3M','Lembaga Pengembangan Pembelajaran','lembaga');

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
    nip           VARCHAR(30) NULL,
    jabatan       VARCHAR(100) NULL,
    no_hp         VARCHAR(20) NULL,
    foto          VARCHAR(255) NULL,
    is_active     TINYINT(1) NOT NULL DEFAULT 1,
    last_login_at TIMESTAMP NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (unit_kerja_id) REFERENCES unit_kerja(id) ON DELETE SET NULL
);

-- Default users (password: password)
INSERT INTO users (nama, email, password, role, unit_kerja_id) VALUES
('Administrator', 'admin@unp.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL),
('Unit Kerja FT', 'unit@unp.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'unit_kerja', 5),
('Pengelola Risiko', 'pengelola@unp.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pengelola', NULL),
('Pimpinan UNP', 'pimpinan@unp.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pimpinan', NULL);

-- ================================================
-- kategori_risiko
-- ================================================
CREATE TABLE kategori_risiko (
    id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode      VARCHAR(10) NOT NULL UNIQUE,
    nama      VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    warna_hex VARCHAR(7) DEFAULT '#6B7280',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO kategori_risiko (kode, nama, warna_hex) VALUES
('ADM','Administratif','#3B82F6'),
('OPS','Operasional','#10B981'),
('KEU','Keuangan','#F59E0B'),
('SDM','Sumber Daya Manusia','#8B5CF6'),
('TI','Teknologi Informasi','#EF4444'),
('HKM','Hukum & Kepatuhan','#EC4899'),
('REP','Reputasi','#F97316'),
('AKD','Akademik','#06B6D4');

-- ================================================
-- risiko
-- ================================================
CREATE TABLE risiko (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_risiko       VARCHAR(25) NOT NULL UNIQUE,
    judul             VARCHAR(200) NOT NULL,
    deskripsi         TEXT NOT NULL,
    penyebab          TEXT,
    dampak_potensial  TEXT,
    kategori_id       INT UNSIGNED NOT NULL,
    unit_kerja_id     INT UNSIGNED NOT NULL,
    pemilik_risiko_id INT UNSIGNED NOT NULL,
    status            ENUM('draft','diajukan','direview','disetujui','ditolak','selesai') NOT NULL DEFAULT 'draft',
    tahun             YEAR NOT NULL,
    semester          TINYINT(1) NOT NULL DEFAULT 1,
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
    INDEX idx_status   (status),
    INDEX idx_unit     (unit_kerja_id),
    INDEX idx_kategori (kategori_id),
    INDEX idx_tahun    (tahun, semester)
);

-- ================================================
-- penilaian_risiko
-- ================================================
CREATE TABLE penilaian_risiko (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    risiko_id         INT UNSIGNED NOT NULL,
    penilai_id        INT UNSIGNED NOT NULL,
    kemungkinan       TINYINT(1) NOT NULL,
    dampak            TINYINT(1) NOT NULL,
    skor_risiko       TINYINT(2) NOT NULL,
    level_risiko      ENUM('sangat_rendah','rendah','sedang','tinggi','sangat_tinggi') NOT NULL,
    jenis_penilaian   ENUM('inherent','residual') NOT NULL DEFAULT 'inherent',
    catatan           TEXT,
    tanggal_penilaian DATE NOT NULL,
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (risiko_id)  REFERENCES risiko(id) ON DELETE CASCADE,
    FOREIGN KEY (penilai_id) REFERENCES users(id),
    INDEX idx_pen_risiko  (risiko_id),
    INDEX idx_pen_tanggal (tanggal_penilaian)
);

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
    INDEX idx_mit_risiko  (risiko_id),
    INDEX idx_mit_pj      (penanggung_jawab_id),
    INDEX idx_mit_target  (target_selesai)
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
    tanggal_pantau       DATE NOT NULL,
    jadwal_pantau_berikut DATE NULL,
    created_at           TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (risiko_id)   REFERENCES risiko(id) ON DELETE CASCADE,
    FOREIGN KEY (mitigasi_id) REFERENCES mitigasi(id) ON DELETE SET NULL,
    FOREIGN KEY (pemantau_id) REFERENCES users(id),
    INDEX idx_pmt_risiko  (risiko_id),
    INDEX idx_pmt_jadwal  (jadwal_pantau_berikut)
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
    INDEX idx_notif (penerima_id, is_read)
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
    unit_kerja_id INT UNSIGNED NULL,
    parameter     TEXT NULL,
    file_pdf      VARCHAR(255) NULL,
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

INSERT INTO risk_threshold VALUES
(1,'Sangat Rendah', 1, 4, 'sangat_rendah','#22C55E',1),
(2,'Rendah',        5, 8, 'rendah',       '#86EFAC',1),
(3,'Sedang',        9,14, 'sedang',       '#FCD34D',1),
(4,'Tinggi',       15,19, 'tinggi',       '#F97316',1),
(5,'Sangat Tinggi',20,25, 'sangat_tinggi','#EF4444',1);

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
    detail       TEXT NULL,
    ip_address   VARCHAR(45) NULL,
    user_agent   VARCHAR(255) NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_log_user    (user_id),
    INDEX idx_log_tanggal (created_at)
);
