# SIMR UNP - Panduan Instalasi & Penggunaan

## Sistem Informasi Manajemen Risiko - Universitas Negeri Padang

---

## 1. Persyaratan Sistem

- PHP >= 7.4 (dengan ekstensi: PDO, pdo_mysql, mbstring, gd)
- MySQL >= 5.7 / MariaDB >= 10.3
- Apache dengan mod_rewrite aktif
- Composer (untuk PDF export via Dompdf)
- Laragon / XAMPP / WAMP (untuk lokal)

## 2. Instalasi

### Langkah 1: Clone / Extract Project
Letakkan folder `SIMR` di document root web server:
```
C:\laragon\www\SIMR\
```

### Langkah 2: Import Database
1. Buka phpMyAdmin atau MySQL CLI
2. Buat database baru: `simr_unp`
3. Import file `database/simr_unp.sql`
```sql
CREATE DATABASE simr_unp;
USE simr_unp;
SOURCE database/simr_unp.sql;
```

### Langkah 3: Konfigurasi
Edit file `app/config/Config.php` sesuai environment:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'simr_unp');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE_URL', 'http://localhost/SIMR/public');
```

### Langkah 4: Install Dompdf (Opsional, untuk PDF Export)
```bash
cd C:\laragon\www\SIMR
composer require dompdf/dompdf
```
Jika tidak install Dompdf, sistem tetap berjalan. PDF export akan menggunakan fallback HTML print.

### Langkah 5: Pastikan mod_rewrite aktif
Di Laragon, mod_rewrite sudah aktif secara default. Untuk Apache manual, aktifkan di `httpd.conf`:
```
LoadModule rewrite_module modules/mod_rewrite.so
```

### Langkah 6: Buat Direktori Upload
Pastikan direktori berikut ada dan writable:
```
public/uploads/lampiran/
public/uploads/foto_profil/
```

## 3. Akses Aplikasi

Buka browser: **http://localhost/SIMR/public**

### Akun Default

| Role        | Email                    | Password   |
|-------------|--------------------------|------------|
| Admin       | admin@unp.ac.id          | password   |
| Unit Kerja  | unit.fmipa@unp.ac.id     | password   |
| Pengelola   | pengelola@unp.ac.id      | password   |
| Pimpinan    | pimpinan@unp.ac.id       | password   |

> **PENTING:** Segera ubah password default setelah login pertama kali.

## 4. Panduan Penggunaan per Role

---
### **Gambaran Aktivitas & Flow Proses Tiap Role**

#### **Admin**
- Login ke dashboard admin
- Menambah/mengedit/nonaktifkan user
- Menambah/mengedit unit kerja
- Menambah/mengedit kategori risiko dan threshold
- Melihat log aktivitas seluruh sistem
- Tidak membuat/mengelola risiko secara langsung

**Flow:**
1. Login → Dashboard
2. Kelola data master (user, unit, kategori, threshold)
3. Pantau log aktivitas

#### **Unit Kerja**
- Login ke dashboard unit
- Membuat risiko baru (draft)
- Mengedit/ajukan risiko draft
- Melakukan penilaian inherent pada risiko
- Melihat detail risiko dan status
- Menambah mitigasi (setelah risiko disetujui)
- Update progres mitigasi
- Menambah pemantauan

**Flow:**
1. Login → Dashboard
2. Tambah risiko → Simpan draft/ajukan
3. (Setelah disetujui) → Tambah mitigasi & pemantauan
4. Update progres mitigasi

#### **Pengelola**
- Login ke dashboard pengelola
- Melihat risiko yang diajukan unit
- Review risiko: setujui/tolak (beri alasan jika tolak)
- Generate laporan dan export PDF
- Pantau early warning risiko tinggi

**Flow:**
1. Login → Dashboard
2. Review risiko diajukan → Setujui/Tolak
3. Generate laporan & pantau EWS

#### **Pimpinan**
- Login ke dashboard pimpinan
- Melihat seluruh risiko (read-only)
- Menyetujui risiko yang sudah direview pengelola
- Melihat laporan dan early warning

**Flow:**
1. Login → Dashboard
2. Lihat risiko & laporan
3. Setujui risiko yang sudah direview

---

### 4.1 Admin
1. **Login** → Dashboard menampilkan statistik keseluruhan
2. **Kelola Pengguna** → Menu Admin > Pengguna → Tambah/Edit/Nonaktifkan user
3. **Kelola Unit Kerja** → Menu Admin > Unit Kerja → Tambah/Edit unit
4. **Kelola Kategori** → Menu Admin > Kategori → Tambah/Edit kategori risiko dengan kode dan warna
5. **Atur Threshold** → Menu Admin > Threshold → Sesuaikan batas skor untuk level risiko
6. **Lihat Log** → Menu Admin > Log Aktivitas → Monitor semua aktivitas sistem

### 4.2 Unit Kerja
1. **Login** → Dashboard menampilkan risiko milik unit
2. **Tambah Risiko** → Menu Risiko > Tambah Baru
   - Isi nama risiko, deskripsi, pilih kategori
   - Pilih tahun dan semester
   - Upload lampiran (opsional, PDF/DOC/DOCX, maks 5MB)
   - Klik **Simpan Draft** atau **Simpan & Ajukan**
3. **Edit Risiko** → Klik Edit pada risiko berstatus Draft
4. **Ajukan Risiko** → Klik tombol Ajukan pada risiko Draft
5. **Detail Risiko** → Klik nama risiko untuk lihat detail lengkap
6. **Tambah Penilaian** → Di tab Penilaian pada halaman detail
   - Isi likelihood (1-5), impact (1-5), dan catatan
   - Skor otomatis dihitung (likelihood × impact)
7. **Tambah Mitigasi** → Di tab Mitigasi pada halaman detail
   - Isi rencana mitigasi, PIC, target tanggal
   - Maksimal 10 mitigasi per risiko
8. **Update Progres Mitigasi** → Klik Update pada mitigasi
   - Isi progres baru (%) dan keterangan
   - Progres tidak boleh lebih kecil dari sebelumnya
9. **Tambah Pemantauan** → Di tab Pemantauan pada halaman detail

### 4.3 Pengelola
1. **Login** → Dashboard menampilkan grafik dan statistik
2. **Review Risiko** → Lihat risiko berstatus "Diajukan"
   - Klik Detail → Review → Pilih Setujui atau Tolak
   - Jika Tolak, wajib isi alasan penolakan
3. **Generate Laporan** → Menu Laporan > Generate
   - Pilih jenis laporan, periode, dan unit
   - Klik Generate
4. **Preview & Export PDF** → Lihat preview, klik Export PDF
5. **Early Warning** → Menu Early Warning untuk monitor risiko tinggi

### 4.4 Pimpinan
1. **Login** → Dashboard menampilkan overview dan top 10 risiko
2. **Lihat Risiko** → Lihat semua risiko (read-only)
3. **Setujui Risiko** → Setujui risiko yang sudah direview
4. **Lihat Laporan** → Akses laporan yang sudah digenerate
5. **Early Warning** → Monitor peringatan dini risiko

## 5. Alur Kerja Status Risiko

```
Draft → Diajukan → Direview → Disetujui → Selesai
                  ↓
               Ditolak → Draft (revisi)
```

1. **Draft**: Risiko baru dibuat, bisa diedit
2. **Diajukan**: Dikirim untuk review (tidak bisa diedit)
3. **Direview**: Sudah direview pengelola
4. **Disetujui**: Disetujui pimpinan, bisa dilakukan mitigasi & pemantauan
5. **Ditolak**: Dikembalikan ke unit kerja untuk revisi
6. **Selesai**: Risiko sudah ditangani

## 6. Early Warning System (EWS)

Sistem secara otomatis mengirim notifikasi jika:
- Skor risiko >= 15 (threshold EWS)
- Risiko skor tinggi belum memiliki mitigasi aktif (eskalasi)
- Mitigasi mendekati deadline tapi progres masih rendah

### Setup Cron Job (Opsional)
Untuk menjalankan EWS otomatis, setup cron job:
```bash
# Jalankan setiap jam
0 * * * * php /path/to/SIMR/cron/run.php >> /path/to/SIMR/cron/log.txt 2>&1
```

Di Windows (Task Scheduler):
1. Buka Task Scheduler
2. Create Basic Task → Nama: "SIMR EWS"
3. Trigger: Daily, repeat every 1 hour
4. Action: Start Program → `php.exe` dengan argument `C:\laragon\www\SIMR\cron\run.php`

## 7. Fitur Laporan & PDF

- Laporan tersedia dalam format **DataTable** (preview di browser)
- Export ke **PDF** dengan header surat UNP dan footer
- Jenis laporan: Risiko per Unit, per Kategori, Progres Mitigasi, Penilaian, Rekapitulasi
- PDF dihasilkan via Dompdf (jika terinstall) atau HTML print fallback

## 8. Troubleshooting

| Masalah | Solusi |
|---------|--------|
| Halaman blank/404 | Pastikan mod_rewrite aktif dan .htaccess ada |
| Database error | Cek konfigurasi DB di Config.php |
| Upload gagal | Pastikan folder `public/uploads/` writable |
| PDF tidak jadi | Install Dompdf: `composer require dompdf/dompdf` |
| Session expired | Default timeout 2 jam, login ulang |

## 9. Keamanan

- Semua form menggunakan CSRF token
- Password di-hash dengan bcrypt
- Input disanitasi untuk mencegah XSS
- Prepared statements untuk mencegah SQL Injection
- File upload dibatasi tipe dan ukuran (5MB)
- Session timeout otomatis setelah 2 jam
- Role-based access control pada setiap controller

---

*SIMR UNP v2.0 - Sistem Informasi Manajemen Risiko Universitas Negeri Padang*
