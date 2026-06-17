# 📋 Aplikasi Pendaftaran & Pelatihan Jasmani — PUSLATJAS

Sistem informasi berbasis web untuk mengelola seluruh alur pendaftaran peserta, manajemen pelatihan, pembayaran, absensi, serta penilaian jasmani pada **Pusat Latihan Jasmani (PUSLATJAS)**.

Dibangun menggunakan **CodeIgniter 4** dengan arsitektur MVC, sistem multi-role (Admin, Instruktur, Peserta), dan antarmuka responsif.

---

## 🎯 Fitur Utama

### Halaman Publik (Frontend)
- **Beranda** — Landing page dengan hero carousel, informasi lokasi, paket latihan aktif, dan alur pendaftaran.
- **Visi & Misi** — Halaman profil lembaga lengkap dengan nilai-nilai inti.
- **Galeri** — Dokumentasi foto kegiatan dengan filter album dan lightbox slideshow interaktif.
- **Kontak** — Informasi kontak dan formulir hubungi kami.
- **Pendaftaran Online** — Formulir pendaftaran calon peserta baru dengan pemilihan lokasi pelatihan.

### Panel Admin (`/admin`)
- **Dashboard** — Ringkasan data statistik sistem secara keseluruhan.
- **Manajemen Pendaftaran** — Verifikasi/persetujuan/penolakan pendaftaran calon peserta baru.
- **Manajemen Peserta** — Data peserta aktif, aktivasi/nonaktivasi akun peserta.
- **Manajemen Instruktur** — CRUD data instruktur, assign lokasi pelatihan, aktivasi/nonaktivasi.
- **Manajemen Paket** — CRUD paket pelatihan per lokasi (harga, durasi, diskon).
- **Manajemen Transaksi** — Verifikasi bukti pembayaran peserta (pending/lunas/tolak).
- **Manajemen Galeri** — CRUD album foto dan upload multi-foto untuk galeri publik.
- **Manajemen Jadwal** — Pengaturan jadwal latihan per lokasi.
- **Penilaian Bulanan** — Review penilaian dari instruktur, finalisasi nilai peserta.
- **Laporan** — Laporan pendaftaran, peserta, dan pembayaran.
- **Manajemen Pengguna** — CRUD akun admin dengan level akses.
- **Profil Admin** — Ubah data diri dan password admin.

### Panel Instruktur (`/instruktur`)
- **Dashboard** — Ringkasan peserta yang diampu oleh instruktur.
- **Adopsi Peserta** — Instruktur mengadopsi/mengampu peserta berdasarkan lokasi dan jadwal.
- **Input Absensi** — Pencatatan kehadiran harian peserta per sesi latihan dengan upload lampiran.
- **Penilaian Bulanan** — Input nilai jasmani bulanan (Lari 12 menit, Pull Up, Push Up, Sit Up, Shuttle Run), perhitungan otomatis, dan finalisasi.

### Panel Peserta (`/peserta`)
- **Dashboard** — Informasi status paket aktif dan ringkasan peserta.
- **Pilih Paket** — Memilih paket pelatihan yang tersedia di lokasi peserta.
- **Transaksi & Pembayaran** — Upload bukti pembayaran dan lihat riwayat transaksi.
- **Rekap Absensi** — Lihat riwayat kehadiran harian (read-only).
- **Nilai Bulanan** — Lihat hasil penilaian jasmani yang telah difinalisasi instruktur.
- **Profil** — Ubah data diri, password, dan foto profil peserta.

---

## 🏗️ Teknologi

| Komponen        | Teknologi                                        |
|-----------------|--------------------------------------------------|
| Framework       | CodeIgniter 4                                    |
| Bahasa          | PHP 8.1+                                         |
| Database        | MySQL / MariaDB                                  |
| Frontend        | Bootstrap 5.3, Font Awesome 6, jQuery             |
| Server Lokal    | `php spark serve` (development)                  |
| Package Manager | Composer                                         |

---

## ⚙️ Instalasi & Konfigurasi

### Prasyarat

- PHP >= 8.1 dengan ekstensi `intl`, `mbstring`, `mysqlnd`
- Composer
- MySQL / MariaDB
- Web Server (Apache / Nginx) atau `php spark serve` untuk development

### Langkah Instalasi

```bash
# 1. Clone repositori
git clone <url-repositori> aplikasi_pendaftaran_pendidikan_jasmani
cd aplikasi_pendaftaran_pendidikan_jasmani

# 2. Install dependensi PHP
composer install

# 3. Salin file konfigurasi environment
cp env .env

# 4. Konfigurasi file .env
#    - Set CI_ENVIRONMENT = production (untuk produksi)
#    - Set app.baseURL sesuai domain
#    - Set koneksi database (hostname, database, username, password)
```

### Konfigurasi Database

```ini
# .env
database.default.hostname = localhost
database.default.database = app_pendidikan_jasmani
database.default.username = root
database.default.password = <password_anda>
database.default.DBDriver = MySQLi
database.default.port = 3306
```

> **Catatan**: Import file SQL struktur database yang telah disediakan ke dalam MySQL sebelum menjalankan aplikasi.

### Menjalankan Aplikasi (Development)

```bash
php spark serve
# Akses di http://localhost:8080
```

---

## 🔐 Sistem Autentikasi & Role

Aplikasi memiliki 3 level akses dengan session-based authentication:

| Role         | Login URL              | Filter           | Akses                                 |
|--------------|------------------------|-------------------|---------------------------------------|
| **Admin**    | `/login`               | `AuthFilter`      | `/admin/*` — Kelola seluruh data sistem |
| **Instruktur** | `/login`             | `InstrukturFilter` | `/instruktur/*` — Absensi, penilaian, adopsi peserta |
| **Peserta**  | `/peserta/login`       | `PesertaFilter`   | `/peserta/*` — Paket, transaksi, profil |

---

## 📁 Struktur Direktori Utama

```
app/
├── Config/
│   └── Routes.php            # Konfigurasi semua routing
├── Controllers/
│   ├── Admin/                # Controller panel admin
│   ├── Instruktur/           # Controller panel instruktur
│   ├── Peserta/              # Controller panel peserta
│   ├── FrontController.php   # Controller halaman publik
│   ├── Login.php             # Autentikasi admin & instruktur
│   └── Pendaftaran.php       # Pendaftaran calon peserta
├── Filters/
│   ├── AuthFilter.php        # Guard routes admin
│   ├── InstrukturFilter.php  # Guard routes instruktur
│   └── PesertaFilter.php     # Guard routes peserta
├── Models/                   # Model Eloquent-style (CI4)
│   ├── PesertaModel.php
│   ├── InstrukturModel.php
│   ├── PaketModel.php
│   ├── TransaksiModel.php
│   ├── PenilaianModel.php
│   ├── AbsensiModel.php
│   └── ...
└── Views/
    ├── admin/                # Template panel admin
    ├── front/                # Template halaman publik
    ├── instruktur/           # Template panel instruktur
    └── peserta/              # Template panel peserta

public/
├── assets-admin/             # Aset CSS/JS/gambar panel admin
├── assets-front/             # Aset CSS/JS/gambar halaman publik
└── uploads/                  # File upload (bukti bayar, dll.)
```

---

## 🌐 Lokasi Pelatihan

Sistem mendukung multi-lokasi cabang pelatihan:

- 📍 **Palembang**
- 📍 **Jambi**
- 📍 **Bengkulu**
- 📍 **Bangka Belitung**

Setiap lokasi memiliki paket latihan, jadwal, instruktur, dan admin cabang masing-masing.

---

## 📄 Lisensi

Proyek ini dilisensikan di bawah lisensi [MIT](LICENSE).

---

<p align="center">
  <strong>PUSLATJAS</strong> — Pusat Latihan Jasmani<br>
  <em>Praditya (Cerdas) · Wirya (Perkasa) · Daksina (Tangkas)</em>
</p>
