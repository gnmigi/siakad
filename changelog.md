# Changelog - SIAKAD Ma'had Aly / Neco Siakad

Semua perubahan penting pada proyek sistem akademik ini akan didokumentasikan dalam berkas ini. Format penulisan mengacu pada standar Semantic Versioning dan panduan Keep a Changelog.

---

## [v2.3.0] - 2026-10-25

### 🚀 Fitur Baru (New Features)
- **Modul Skripsi / Risalah Ilmiah & Sidang Munaqasyah (Fase 2 Roadmap)**:
  - **Arsitektur Database Terpadu**:
    - `tugas_akhirs`: Tabel utama risalah dengan dukungan judul Latin dan Bahasa Arab (`judul_arab`), abstrak, berkas proposal & laporan akhir, plotting Dospem 1 & 2, serta rekap nilai kelulusan.
    - `bimbingan_tugas_akhirs`: Logbook bimbingan bertahap (proposal, bab 1-3, bab 4-5, naskah lengkap, revisi sidang) dengan upload naskah santri dan berkas koreksi dosen.
    - `sidang_munaqasyahs`: Pengelolaan pendaftaran dan penjadwalan Seminar Proposal (Sempro) dan Sidang Munaqasyah, susunan dewan penguji, dan penomoran Berita Acara resmi.
    - `penilaian_sidang_munaqasyahs`: Rubrik penilaian digital komprehensif khas Ma'had Aly: Metodologi (20%), Penguasaan Kitab/Materi (40%), Kaidah Bahasa (25%), dan Adab Santri (15%).
  - **Sistem Verifikasi 3-Tier Terstruktur & Fleksibel**:
    - *Tier 1 (DPA / Wali Akademik)*: Rekomendasi awal kesiapan santri perwalian.
    - *Tier 2 (Fakultas / BAAK)*: Verifikasi administratif kelayakan SKS ($\ge 100$ SKS) dan keuangan.
    - *Tier 3 (Kaprodi)*: Penyelarasan takhasus keilmuan dan penetapan resmi Dospem 1 & 2.
    - *Aturan Fleksibel*: Pengajuan judul otomatis sah jika Tier 1 & Tier 2 sudah menyetujui, menjamin proses santri tidak terhambat jika Kaprodi berhalangan.
  - **Portal Mahasantri (`/mahasiswa/tugas-akhir`)**:
    - Hero card status risalah dengan indikator visual verifikasi 3-tier.
    - Formulir pengajuan judul baru (mendukung teks Arab dan upload proposal PDF).
    - Tab logbook bimbingan berkala dan modal pendaftaran Sempro/Munaqasyah.
  - **Portal Dosen Dinamis (`/dosen/risalah/*`)**:
    - Menu sidebar otomatis menyesuaikan peran (`is_penasehat`, `is_dospem`, `is_kaprodi`).
    - *Perwalian DPA*: Halaman review & tombol ACC rekomendasi santri asuhan.
    - *Bimbingan Dospem*: Ruang koreksi naskah logbook, upload coretan dosen, dan tombol ACC maju sidang.
    - *Manajemen Kaprodi*: Panel pengesahan judul prodi dan form plotting Dospem 1 & 2.
    - *Dewan Penguji*: Lembar input penilaian digital rubrik munaqasyah dengan kunci nilai (*lock*).
  - **Portal BAAK / Admin (`/akademik/risalah-ilmiah`)**:
    - Tab monitoring seluruh risalah santri dan antrean jadwal sidang.
    - Form verifikasi administratif fakultas dan plotting pembimbing langsung (*override*).
    - Form penjadwalan sidang (tanggal, jam, ruang, ketua, sekretaris, penguji 1 & 2).
    - Generator **Berita Acara Sidang Munaqasyah PDF** resmi dengan QR Code verifikasi publik.

### 🎨 Penyempurnaan Tampilan & Antarmuka (UI/UX & Mobile Adaptation)
- **Perbaikan Kontras Dark Mode**:
  - Mengeliminasi kelas benturan warna (`bg-light`, `text-dark`, `table-light`) pada seluruh modul risalah (Mahasantri, Dosen DPA/Pembimbing/Kaprodi/Penguji, dan Admin BAAK).
  - Penataan header kartu (`#1c273c`), bodi kartu (`#182234`), form input/select (`#101623`), dan kartu tinjau naskah dengan latar transparan gelap berpadu teks putih bersih.
  - Perbaikan pill subtitle hero dan badge SKS/DPA dengan efek glassy gelap (`rgba(0,0,0,0.25)`) dan border tipis kontras tinggi, mencegah tampilan blok putih polos yang menutupi teks.
- **Optimalisasi Responsivitas Mobile (< 768px)**:
  - Hero banner dan kartu status 3-tier menyesuaikan padding dan hierarki font agar nyaman dibaca pada layar ponsel kecil (360px - 480px).
  - Tombol-tombol CTA utama (ajukan judul, catat bimbingan, verifikasi, daftar sidang) otomatis mengadopsi lebar penuh (`.btn-responsive-mobile`) dengan area sentuh jari yang proporsional.
  - Navigasi tab risalah membungkus secara adaptif (*wrapping tabs*) dengan padding ramah sentuhan.

---

## [v2.2.0] - 2026-10-16

### 🚀 Fitur Baru (New Features)
- **Sistem Notifikasi Real-Time In-App Multi-Role**:
  - Penambahan tabel `in_app_notifications` untuk notifikasi terstruktur berbasis user, role, kategori, icon, badge, dan deep-link action URL.
  - Live polling background engine setiap 25 detik tanpa merefresh halaman (`in-app-notifications.js`).
  - Filter Tabs Interaktif: Kategori tab `Semua`, `KRS`, `Pengumuman`, `Keuangan`, `Sistem` dengan unread counter dinamis di setiap tab.
  - Komponen Navigasi Horizontal: Tombol navigasi chevron `<` dan `>`, touch/drag-to-scroll dengan pointer mouse, serta wheel-scrolling horizontal untuk kenyamanan pengguna desktop maupun mobile.
  - Tombol Dismiss Instan (`[x]`): Pengguna dapat menutup/menghilangkan notifikasi satu per satu dengan animasi fade-out halus tanpa perlu membuka halaman target.
  - Action Dropdown: Dukungan tombol "Tandai Semua Dibaca" (*Mark all as read*) dan "Bersihkan Riwayat" (*Clear all*).
  - Cache Dismiss Notifikasi Dinamis: Dismissal notifikasi statis/pengumuman umum tersimpan di session/cache pengguna (`cleared_notifs_{userKey}` dan `cleared_all_dynamic_{userKey}`).

- **WhatsApp Gateway & Bot Service (`whatsapp-bot/`)**:
  - Integrasi Node.js Baileys engine untuk pengiriman pesan otomatis dari sistem SIAKAD.
  - Antrean outbox database melalui tabel `wa_outbox` dengan status tracking (`pending`, `sent`, `failed`).
  - Notifikasi otomatis WhatsApp untuk pengajuan KRS mahasantri, persetujuan/penolakan oleh Dosen Pembimbing Akademik (DPA), dan pengumuman PMB.
  - Sanitasi nomor otomatis: konversi nomor lokal (`08...`) ke format internasional (`628...`) dan dukungan pengiriman langsung ke JID / LID.

- **Banner Pengumuman Berjalan (Lower-Third Marquee Ticker)**:
  - Banner berita/pengumuman berjalan di halaman depan/landing page dengan posisi fixed yang tidak menutupi tombol navigasi login.
  - Efek CSS mask gradien halus pada sisi kiri dan kanan (smooth edge fading).
  - Dilengkapi tombol tutup (close) dan indikator durasi auto-dismiss.

### 🛡️ Peningkatan Keamanan & Hak Akses (RBAC)
- **Superadmin Web Administrator Override**:
  - Peningkatan middleware `checkUser.php`: Pengguna dengan role `Web Administrator` kini memiliki akses bypass global ke seluruh rute modul (master, akademik, keuangan, publikasi, pmb) tanpa dibatasi oleh atribut departemen tunggal.
  - Proteksi safe redirect fallback: Menghilangkan potensi infinite redirect loop saat berpindah halaman antar menu yang berbeda hak departemen.

- **Isolasi Notifikasi Antar-Peran (Role Notification Isolation)**:
  - Notifikasi status terminal mahasantri kini diisolasi secara ketat hanya kepada mahasantri bersangkutan, menjaga bell dropdown admin tetap bersih dan hanya berisi actionable items (pengajuan KRS, verifikasi pembayaran, dll).

### 🎨 Tampilan & Branding
- **Logo Resmi & Branding Fallback**:
  - Integrasi `WebSetting` terpusat pada header backpage (`resources/views/core-themes/core-backpage.blade.php`) dan halaman portal PMB.
  - Logo resmi Ma'had Aly dan metadata institusi selalu dimuat secara konsisten di seluruh modul, bahkan saat session setting belum terinisialisasi.

### 🐛 Perbaikan Bug (Bug Fixes)
- **False Setup Warning Suppression**:
  - Menyesuaikan `Handler.php` dan `PreventMultipleSetup.php` agar pengecekan tabel database tidak memicu redirect keliru ke `/welcome` atau memunculkan notifikasi "Sistem belum dikonfigurasi" pada instalasi yang sudah live.
- **KRS Detail Navigation Trap**:
  - Memperbaiki tombol kembali dan navigasi sidebar saat admin membuka detail KRS mahasantri agar tidak terkunci atau dilarang oleh filter guard middleware.
- **Remote Hostinger JavaScript 404 Fix**:
  - Menyinkronkan file aset frontend (`in-app-notifications.js`) ke root publik LiteSpeed `/public_html/js/` pada server produksi Hostinger.

---

## [v2.1.0] - 2025-11-20

### Ditambahkan
- Modul Validasi dan Penguncian KRS Mahasantri per Semester.
- Rekapitulasi SKS dan Indeks Prestasi Kumulatif (IPK) otomatis.
- Cetak KRS dan KHS format PDF resmi dengan QR Code verifikasi.
- Integrasi Payment Gateway Midtrans Snap untuk pembayaran SPP dan pendaftaran PMB.

### Diperbaiki
- Sinkronisasi status kelulusan pada modul Master Mahasantri.
- Optimasi query eager loading pada data jadwal kuliah dan absensi dosen.

---

## [v2.0.0] - 2025-06-13

### Rilis Perdana Arsitektur Baru (Re-Adaptasi Total)
- Migrasi arsitektur ke Laravel modern dengan basis Tabler / Argon UI.
- Implementasi sistem log aktivitas otomatis (`HasLogAktivitas`) dengan antrean background Queue.
- Manajemen Data Master: Akademik, Pengguna (Staff, Dosen, Mahasantri), Publikasi, PMB, Infrastruktur, dan Keuangan.
- Sistem Absensi dan Check-in/Check-out harian staff dan dosen.
