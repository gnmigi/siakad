<p align="center"><a href="https://maalamin.ac.id" target="_blank"><img src="./public/logo.png" width="380" alt="SIAKAD Ma'had Aly"></a></p>

<p align="center">
  <strong>SIAKAD (Sistem Informasi Akademik) Ma'had Aly</strong><br>
  <a href="changelog.md"><strong>v2.2.0 - Changelog</strong></a> • 
  <a href="docs/ARCHITECTURE.md">Arsitektur</a> • 
  <a href="docs/NOTIFIKASI.md">Notifikasi In-App</a> • 
  <a href="docs/WHATSAPP_BOT.md">WhatsApp Bot</a> • 
  <a href="docs/DEPLOYMENT_HOSTINGER.md">Panduan Deployment</a>
  <br>
  <span>Rilis Pembaruan: Oktober 2026</span>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-10%2F12-FF2D20.svg?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4.svg?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-8.0%2B-4479A1.svg?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Node.js-18%2B-339933.svg?style=for-the-badge&logo=nodedotjs&logoColor=white" alt="Node.js">
  <img src="https://img.shields.io/badge/WhatsApp-Baileys%20Gateway-25D366.svg?style=for-the-badge&logo=whatsapp&logoColor=white" alt="WhatsApp">
</p>

---

## 📌 Status Sistem & Fitur Utama

SIAKAD telah diperbarui dan dioptimalkan secara menyeluruh dengan penambahan modul real-time dan otomasi komunikasi kampus:

- ✅ **Sistem Notifikasi Real-Time In-App Multi-Role** (Polling 25 detik, Tabs Filter: *Semua, KRS, Pengumuman, Keuangan, Sistem*, unread counter dinamis, navigasi scroll horizontal via chevron & mouse drag, instant dismiss `[x]`, mark all read & clear all).
- ✅ **WhatsApp Gateway & Bot Engine (`whatsapp-bot/`)** (Otomasi pesan berbasis antrean database `wa_outbox`, notifikasi persetujuan/penolakan KRS, konfirmasi pembayaran, dan broadcast pengumuman).
- ✅ **Banner Pengumuman Berjalan (Lower-Third Marquee Ticker)** (Ticker berita dinamis dengan gradient mask halus, auto-dismiss progress bar, dan tombol tutup).
- ✅ **Role-Based Access Control (RBAC)** (Bypass Superadmin global untuk `Web Administrator` lintas rute departemen tanpa terjebak *redirect loop*).
- ✅ **Modul Akademik & KRS Terpadu** (Alur pengajuan KRS mahasantri, validasi SKS & kuota, verifikasi Dosen Pembimbing Akademik, cetak dokumen PDF).
- ✅ **Modul PMB & Branding Terintegrasi** (Fallback otomatis `WebSetting` untuk logo resmi Ma'had Aly dan identitas institusi di seluruh halaman).
- ✅ **Sistem Log Aktivitas Audit Trail (`HasLogAktivitas`)** (Pencatatan riwayat perubahan data model via background queue).
- ✅ **Arsitektur Dual-Root Deployment** (Dukungan server produksi Hostinger / cPanel LiteSpeed dengan pemisahan direktori `siakad/` dan `public_html/`).

---

## 📑 Dokumentasi Teknis

Untuk kemudahan pemeliharaan dan pengembangan lanjutan, dokumentasi teknis telah dipisahkan ke dalam modul khusus:

| Dokumen | Deskripsi |
| :--- | :--- |
| 📄 **[CHANGELOG.md](changelog.md)** | Catatan lengkap versi, fitur baru, dan perbaikan bug historis. |
| 🏛️ **[docs/ARCHITECTURE.md](docs/ARCHITECTURE.md)** | Arsitektur kernel Laravel, skema database utama, dan diagram alur sistem. |
| 🔔 **[docs/NOTIFIKASI.md](docs/NOTIFIKASI.md)** | Spesifikasi frontend `in-app-notifications.js`, tab kategori, navigasi scroll, dismiss, dan API. |
| 💬 **[docs/WHATSAPP_BOT.md](docs/WHATSAPP_BOT.md)** | Setup bot WhatsApp Baileys, pairing QR, listener antrean `wa_outbox`, dan panduan PM2. |
| 🚀 **[docs/DEPLOYMENT_HOSTINGER.md](docs/DEPLOYMENT_HOSTINGER.md)** | Panduan deployment server produksi Hostinger / cPanel Dual-Root (`siakad/` + `public_html/`). |

---

## 🌟 Fitur Berdasarkan Peran Pengguna

### 1. Web Administrator / Staff Akademik & Keuangan
- **Dashboard Ringkasan Real-Time**: Statistik jumlah santri aktif, dosen, permohonan KRS pending, dan grafik pendaftaran PMB.
- **Bell Notifikasi Interaktif**: Filter notifikasi berdasarkan kategori (*Semua, KRS, Pengumuman, Keuangan, Sistem*) dengan tombol navigasi chevron dan tombol hapus instan.
- **Manajemen Akademik**: Tahun Akademik, Program Studi, Kurikulum, Mata Kuliah, Jadwal Kuliah, Ruang, dan Verifikasi KRS.
- **Manajemen Keuangan**: Pos tarif pendaftaran PMB, tagihan semester, dan integrasi Midtrans Payment Gateway.
- **Manajemen Publikasi & Landing Page**: Berita kampus, pengumuman marquee berjalan, galeri, dan konfigurasi identitas instansi.
- **Log Aktivitas**: Pemantauan audit aktivitas staf, dosen, dan santri secara terperinci.

### 2. Dosen Pembimbing Akademik (DPA) & Pengajar
- **Dashboard Dosen**: Jadwal mengajar mingguan dan kalender akademik.
- **Review & Approval KRS**: Notifikasi instan saat mahasantri bimbingan mengajukan KRS, dengan opsi Setujui atau Tolak disertai catatan revisi.
- **Presensi & Nilai**: Input presensi perkuliahan harian dan penilaian akhir semester.

### 3. Mahasantri
- **Portal Akademik & KRS Online**: Pemilihan mata kuliah sesuai semester dan kurikulum aktif, validasi kuota kelas, serta unduh KRS berformat resmi.
- **Notifikasi Personal**: Pembaruan status KRS, pengumuman akademik, dan rincian pembayaran langsung di bell notifikasi dan WhatsApp.
- **Kartu Hasil Studi (KHS) & Transkrip**: Pantauan Indeks Prestasi Kumulatif (IPK) dan riwayat nilai semester.

---

## 💻 Persyaratan Sistem

- **PHP**: Versi **8.3+** (ekstensi `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `json`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`)
- **Database**: **MySQL 8.0+** atau **MariaDB 10.5+**
- **Web Server**: Apache / LiteSpeed / Nginx
- **Node.js & NPM**: Node.js **v18+** / NPM **v9+** (untuk asset build dan WhatsApp Bot)
- **Composer**: Versi **2.6+**

---

## 🚀 Panduan Instalasi Lokal (Laragon / XAMPP)

### 1. Clone Repository
```bash
git clone https://github.com/mjaya69703/siakad-pt.internal-dev.id.git siakad
cd siakad
```

### 2. Install Dependensi PHP
```bash
composer install
```

### 3. Konfigurasi Environment (`.env`)
Salin file `.env.example` ke `.env`:
```bash
copy .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi koneksi database di `.env`:
```env
APP_NAME="SIAKAD Ma'had Aly"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=siakad
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database
```

### 4. Migrasi & Seeder Database
```bash
php artisan migrate --seed
```

### 5. Buat Symlink Storage
```bash
php artisan storage:link
```

### 6. Menjalankan Aplikasi & Queue Worker
Jalankan server pengembangan Laravel:
```bash
php artisan serve
```

Di terminal terpisah, jalankan antrean worker untuk memproses log aktivitas dan pengiriman pesan:
```bash
php artisan queue:work database --sleep=3 --tries=3
```

### 7. Menjalankan WhatsApp Bot (Opsional)
```bash
cd whatsapp-bot
npm install
npm start
```
Pindai kode QR yang muncul di terminal menggunakan nomor WhatsApp resmi kampus.

---

## 🌐 Panduan Deployment Produksi (Hostinger / cPanel)

Pada server produksi dengan arsitektur Dual-Root:
1. Letakkan source code Laravel di:  
   `/home/USERNAME/domains/DOMAIN/siakad/`
2. Konfigurasikan direktori publik LiteSpeed/Apache di:  
   `/home/USERNAME/domains/DOMAIN/public_html/`
3. **PENTING**: Ketika mengubah file JS atau CSS di `public/`, selalu pastikan disinkronkan ke `public_html/`:
   ```bash
   cp -ru ~/domains/DOMAIN/siakad/public/js/* ~/domains/DOMAIN/public_html/js/
   cp -ru ~/domains/DOMAIN/siakad/public/css/* ~/domains/DOMAIN/public_html/css/
   ```
4. Baca panduan lengkap di **[docs/DEPLOYMENT_HOSTINGER.md](docs/DEPLOYMENT_HOSTINGER.md)**.

---

## 🔑 Akun Demo Pengujian

Setelah menjalankan `php artisan db:seed`, Anda dapat menguji sistem menggunakan akun bawaan berikut:

| Peran | URL Login | Username / Email | Password Default |
| :--- | :--- | :--- | :--- |
| **Super Admin (Web Administrator)** | `/signin` | `admin` | `Admin123` |
| **Staf Akademik** | `/signin` | `academic` | `Admin123` |
| **Staf Keuangan** | `/signin` | `finance` | `Admin123` |
| **Dosen** | `/dosen/auth-signin` | `dosen.a@example.com` | `Dosen123` |
| **Mahasantri** | `/mahasiswa/auth-signin` | `mahasiswa.a@example.com` | `Mahasiswa123` |

---

## 🛡️ Keamanan

- **CSRF & XSS Protection**: Proteksi otomatis melalui token CSRF Laravel dan sanitasi Blade engine.
- **SQL Injection Prevention**: Penggunaan prepared statement melalui Eloquent ORM.
- **Role Isolation**: Pemisahan notifikasi privat dan data sensitif antar-mahasantri.
- **Bypass Superadmin Aman**: Validasi ganda pada middleware `checkUser` untuk menjaga integritas rute.

---

## 🤝 Kontribusi & Lisensi

Proyek ini dikembangkan di bawah lisensi **[MIT License](LICENSE)**. Kontribusi terbuka untuk komunitas pengembang ekosistem pendidikan dan Ma'had Aly di seluruh Indonesia.
