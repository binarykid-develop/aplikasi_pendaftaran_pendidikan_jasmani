# 🔐 Setup Login Instruktur - PANDUAN LENGKAP

## ✅ Yang Sudah Dibuat:

1. **Migration** untuk menambah kolom login di tabel instruktur
2. **Login Controller** sudah diupdate untuk handle login instruktur
3. **InstrukturFilter** untuk proteksi route instruktur
4. **InstrukturModel** sudah diupdate
5. **Routes** sudah menggunakan filter 'instruktur'

---

## 🚀 Langkah Setup (PENTING!):

### 1️⃣ Jalankan Migration Baru
```bash
php spark migrate
```

Migration ini akan menambahkan kolom ke tabel `instruktur`:
- `username` (VARCHAR 100, unique)
- `password` (VARCHAR 255)
- `pengalaman` (TEXT)

### 2️⃣ Buat Data Instruktur dengan Login

**Opsi A: Update instruktur yang sudah ada**
```sql
UPDATE instruktur 
SET username = 'budi',
    password = 'password123'
WHERE id = 1;
```

**Opsi B: Insert instruktur baru**
```sql
INSERT INTO instruktur (nama_lengkap, email, username, password, no_telepon, spesialisasi, foto, status, created_at, updated_at) 
VALUES ('Budi Santoso', 'budi@instruktur.com', 'budi', 'password123', '08123456789', 'Sepak Bola', 'default.png', 'aktif', NOW(), NOW());
```

**Lihat file:** `setup_login_instruktur.sql` untuk contoh SQL lengkap

### 3️⃣ Test Login

1. Buka: `http://localhost/aplikasi/login`
2. Login dengan kredensial instruktur:
   - **Username:** budi
   - **Password:** password123
3. Setelah berhasil login, akan redirect ke `/instruktur/dashboard`

---

## 📋 Cara Kerja Login:

### Urutan Pengecekan Login:
1. **ADMIN** (tabel `pengguna`)
2. **PESERTA** (tabel `peserta`)
3. **INSTRUKTUR** (tabel `instruktur`) ← BARU!

### Login Instruktur Bisa Menggunakan:
- Username: `budi`
- Email: `budi@instruktur.com`

Keduanya akan dicek di database.

### Session yang Di-set:
Saat login berhasil sebagai instruktur:
```php
[
    'instruktur_id' => 1,
    'instruktur_username' => 'budi',
    'nama_instruktur' => 'Budi Santoso',
    'instruktur_email' => 'budi@instruktur.com',
    'foto_profil' => 'default.png',
    'instruktur_logged_in' => true
]
```

---

## 🔒 Proteksi Route:

Semua route instruktur sudah dilindungi dengan filter:

```php
// Route yang memerlukan login instruktur:
/instruktur/dashboard
/instruktur/absensi/*
/instruktur/penilaian/*
```

Jika belum login dan akses route di atas, akan redirect ke `/login`

---

## 🧪 Testing Lengkap:

### 1. Buat Data Dummy
Jalankan SQL dari file: `setup_testing_data.sql`

### 2. Buat Login Instruktur
Jalankan SQL dari file: `setup_login_instruktur.sql`

### 3. Test Login
- URL: `/login`
- Username: `budi`
- Password: `password123`

### 4. Setelah Login Berhasil:
- Akan masuk ke Dashboard Instruktur
- Menu yang tersedia:
  - ✅ Absensi Harian
  - 📝 Penilaian Bulanan
  - 👤 Profil Saya

---

## ⚠️ KEAMANAN (PRODUCTION):

### ❌ JANGAN gunakan password plain text!

### ✅ Gunakan password hash:

**Generate hash di terminal:**
```bash
php -r "echo password_hash('password123', PASSWORD_BCRYPT);"
```

**Hasil contoh:**
```
$2y$10$abcdefghijklmnopqrstuvwxyz1234567890
```

**Update di database:**
```sql
UPDATE instruktur 
SET password = '$2y$10$...(hash dari hasil generate)...'
WHERE username = 'budi';
```

Login controller sudah support keduanya:
- Password hash (bcrypt) ← RECOMMENDED
- Password plain text ← Hanya untuk testing

---

## 📁 File yang Dimodifikasi/Dibuat:

### Dimodifikasi:
- ✏️ `app/Controllers/Login.php` - Ditambah login instruktur
- ✏️ `app/Models/InstrukturModel.php` - Ditambah username & password
- ✏️ `app/Config/Filters.php` - Ditambah alias 'instruktur'
- ✏️ `app/Config/Routes.php` - Routes menggunakan filter

### Dibuat Baru:
- ✅ `app/Database/Migrations/2026-01-21-000004_AddLoginFieldsToInstruktur.php`
- ✅ `app/Filters/InstrukturFilter.php`
- ✅ `setup_login_instruktur.sql`

---

## 🐛 Troubleshooting:

### Error: "Column 'username' not found"
**Solusi:** Jalankan migration
```bash
php spark migrate
```

### Login gagal terus
**Cek:**
1. Username/password sudah benar?
2. Status instruktur = 'aktif'?
3. Username/password tidak NULL di database?

**Query cek:**
```sql
SELECT id, nama_lengkap, username, status 
FROM instruktur 
WHERE username = 'budi';
```

### Redirect ke /login terus
**Cek:**
1. Session sudah set dengan benar?
2. Filter instruktur sudah terdaftar?

---

## 📞 Quick Reference:

| Item | Nilai |
|------|-------|
| Login URL | `/login` |
| Dashboard Instruktur | `/instruktur/dashboard` |
| Absensi | `/instruktur/absensi` |
| Penilaian | `/instruktur/penilaian` |
| Session Key | `instruktur_logged_in` |
| Filter Name | `instruktur` |

---

## ✅ Checklist Setup:

- [ ] Jalankan migration: `php spark migrate`
- [ ] Insert/update data instruktur dengan username & password
- [ ] Test login di `/login`
- [ ] Cek redirect ke `/instruktur/dashboard`
- [ ] Test menu Absensi Harian
- [ ] Test menu Penilaian Bulanan
- [ ] Ganti password plain text dengan hash (production)

---

**Selamat! Login instruktur sudah siap! 🎉**

Untuk testing cepat, gunakan:
- Username: `budi`
- Password: `password123`
