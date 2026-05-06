# Panduan Akses Menu Absensi dan Penilaian

## 📍 Lokasi Menu

Menu **Absensi** dan **Penilaian** berada di **Portal Instruktur**

### Cara Akses:

#### 1️⃣ **Login sebagai Instruktur**
- URL Login: `/login` atau `/instruktur/login`
- Gunakan kredensial akun instruktur

#### 2️⃣ **Setelah Login, Akses Dashboard Instruktur**
- URL: `/instruktur/dashboard`
- Atau klik menu "Portal Instruktur" di navigasi

#### 3️⃣ **Menu yang Tersedia di Portal Instruktur:**

📋 **Dashboard**
- URL: `/instruktur/dashboard`
- Ringkasan kelas dan quick access

✅ **Absensi Harian**
- URL: `/instruktur/absensi`
- Submenu:
  - Daftar Kelas
  - Input Absensi
  - Rekap Absensi

📝 **Penilaian Bulanan**
- URL: `/instruktur/penilaian`
- Submenu:
  - Daftar Kelas
  - Input Penilaian
  - Statistik Kelas

👤 **Profil Saya**
- URL: `/instruktur/profil`

🚪 **Logout**

---

## 🎯 Alur Penggunaan

### A. Untuk Absensi Harian:
1. Login sebagai instruktur
2. Klik menu **"Absensi Harian"** → **"Daftar Kelas"**
3. Pilih kelas yang akan diabsen
4. Klik **"Input Absensi Hari Ini"**
5. Pilih tanggal (default hari ini)
6. Isi status kehadiran setiap peserta
7. Tambahkan keterangan/lampiran jika perlu
8. Klik **"Simpan Absensi"**

### B. Untuk Penilaian Bulanan:
1. Login sebagai instruktur
2. Klik menu **"Penilaian Bulanan"** → **"Daftar Kelas"**
3. Pilih kelas yang akan dinilai
4. Klik **"Input Penilaian"**
5. Pilih periode (bulan & tahun)
6. Klik **"Lanjutkan"**
7. Input nilai untuk setiap peserta (5 aspek)
8. Tambahkan catatan & modul jika perlu
9. Klik **"Simpan Penilaian"**

---

## 📌 Catatan Penting

### Untuk Instruktur:
- ✅ Hanya bisa mengakses kelas yang Anda ajar
- ✅ Absensi bisa diinput/edit kapan saja
- ✅ Penilaian yang sudah final tidak bisa diubah
- ✅ Upload lampiran max 2MB (absensi) dan 5MB (modul)

### Untuk Admin:
- Jika ingin melihat data absensi/penilaian dari admin panel, bisa menambahkan menu baru di admin
- Data tersimpan di tabel: `absensi` dan `penilaian`

---

## 🔧 Setup untuk Testing

### 1. Pastikan Migration Sudah Dijalankan:
```bash
php spark migrate
```

### 2. Buat Data Dummy:

**a. Instruktur** (tabel `instruktur`)
```sql
INSERT INTO instruktur (nama_lengkap, email, no_telepon, spesialisasi, status) 
VALUES ('Budi Santoso', 'budi@instruktur.com', '08123456789', 'Sepak Bola', 'aktif');
```

**b. Jadwal** (tabel `jadwal`)
```sql
INSERT INTO jadwal (hari, jam_mulai, jam_selesai, lokasi, instruktur_id, status) 
VALUES ('Senin', '08:00:00', '10:00:00', 'Lapangan A', 1, 'aktif');
```

**c. Peserta & Transaksi** (sudah ada dari sistem pendaftaran)

**d. Kelas Peserta** (tabel `kelas_peserta`)
```sql
INSERT INTO kelas_peserta (transaksi_id, peserta_id, jadwal_id, tanggal_bergabung, status) 
VALUES (1, 1, 1, '2026-01-21', 'aktif');
```

### 3. Login sebagai Instruktur
- Jika belum ada login instruktur, gunakan akun admin atau tambahkan di tabel `users` dengan role instruktur

---

## 🔐 Login Instruktur

### Jika Menggunakan Tabel Users yang Sama:
Update tabel `users` untuk menambahkan role instruktur:

```sql
-- Tambahkan kolom role jika belum ada
ALTER TABLE users ADD COLUMN role VARCHAR(20) DEFAULT 'admin';

-- Update instruktur untuk bisa login
UPDATE users SET role = 'instruktur', instruktur_id = 1 WHERE id = X;
```

### Atau Buat Login Terpisah:
Buat tabel `login_instruktur` atau modifikasi Login controller untuk handle login instruktur.

---

## 🎨 Tampilan Menu

Struktur menu di sidebar Portal Instruktur:

```
╔═══════════════════════════════╗
║  Portal Instruktur            ║
╠═══════════════════════════════╣
║  📊 Dashboard                 ║
║  ✅ Absensi Harian            ║
║     ├─ Daftar Kelas          ║
║  📝 Penilaian Bulanan         ║
║     ├─ Daftar Kelas          ║
║  👤 Profil Saya               ║
║  🚪 Logout                    ║
╚═══════════════════════════════╝
```

---

## 📞 Bantuan

Jika ada pertanyaan:
1. Cek dokumentasi di `FITUR_INSTRUKTUR.md`
2. Lihat file routes di `app/Config/Routes.php` (baris 145+)
3. Controller ada di `app/Controllers/Instruktur/`
4. Views ada di `app/Views/instruktur/`

---

**Happy Teaching! 🎓**
