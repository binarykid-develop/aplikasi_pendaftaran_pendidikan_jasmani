# Update Level Pengguna dan Lokasi Admin Cabang

## Perubahan yang Dilakukan

### 1. Level Pengguna (4 Level)
Sistem level pengguna telah diperbarui menjadi 4 level:
- **Owner** - Pemilik/pimpinan tertinggi
- **Admin Pusat** - Administrator pusat yang mengelola seluruh sistem
- **Admin Cabang** - Administrator yang mengelola lokasi tertentu
- **User** - Pengguna biasa

### 2. Field Lokasi untuk Admin Cabang
- Ditambahkan field `lokasi` di tabel `users`
- Field lokasi akan muncul hanya jika level yang dipilih adalah "Admin Cabang"
- Pilihan lokasi:
  - Palembang
  - Jambi
  - Bengkulu
  - Bangka Belitung

### 3. Integrasi dengan Pendaftaran
Data pendaftaran peserta baru akan otomatis diarahkan ke admin cabang sesuai dengan lokasi yang dipilih oleh peserta.

## Cara Penggunaan

### Menambah Admin Cabang Baru
1. Login sebagai Owner atau Admin Pusat
2. Buka menu **Pengguna**
3. Klik tombol **Tambah Pengguna**
4. Isi form:
   - Nama, Username, Email, dll
   - **Level**: Pilih "Admin Cabang"
   - **Lokasi**: Pilih lokasi cabang (akan muncul otomatis setelah memilih Admin Cabang)
5. Klik Submit

### Mengedit Level/Lokasi Pengguna
1. Di halaman Pengguna, klik tombol Edit (ikon pensil)
2. Update level atau lokasi sesuai kebutuhan
3. Klik Submit

## Instalasi Database

Jalankan SQL script berikut untuk menambahkan kolom lokasi:

```sql
-- File: alter_users_add_lokasi.sql
ALTER TABLE `users` 
ADD COLUMN `lokasi` VARCHAR(50) NULL DEFAULT NULL AFTER `level`;

UPDATE `users` SET `level` = 'admin_pusat' WHERE `level` = 'admin';

CREATE INDEX idx_lokasi ON users(lokasi);
CREATE INDEX idx_level_lokasi ON users(level, lokasi);
```

## File yang Diubah

1. **app/Models/PenggunaModel.php**
   - Ditambahkan field `lokasi` di `allowedFields`
   - Ditambahkan method `getAdminByLokasi()` untuk mengambil admin berdasarkan lokasi

2. **app/Controllers/Pengguna.php**
   - Update form() untuk menambahkan field lokasi dengan toggle visibility
   - Update insert_data() dan update_data() untuk menyimpan lokasi
   - Update getData() untuk menampilkan badge level dan lokasi

3. **app/Views/admin/pengguna/js.php**
   - Update validasi untuk lokasi
   - Update _btnEdit() untuk populate data lokasi saat edit

4. **alter_users_add_lokasi.sql**
   - Script SQL untuk alter table

## Fitur Selanjutnya

### Filter Data Berdasarkan Lokasi
Admin cabang hanya bisa melihat data peserta yang sesuai dengan lokasi mereka.

Implementasi:
- Tambahkan filter di controller admin untuk membatasi data berdasarkan lokasi
- Update query pendaftaran untuk join dengan tabel users berdasarkan lokasi

### Kontak Admin per Lokasi
Sistem sudah terintegrasi dengan WhatsApp admin per lokasi:
- **Palembang**: +62 813-6874-0856 / +62 838-9761-6915
- **Bangka Belitung**: +62 877-8806-5618
- **Jambi**: +62 896-5733-5371 / +62 838-0249-4993
- **Bengkulu**: +62 821-7979-3758

## Default Password
Password default untuk pengguna baru: **123456**

Disarankan untuk mengubah password setelah login pertama kali.

## Catatan Penting
- Field lokasi **wajib diisi** untuk level Admin Cabang
- Field lokasi **tidak akan muncul** untuk level Owner, Admin Pusat, dan User
- Data lokasi menggunakan format lowercase dengan underscore (contoh: `bangka_belitung`)
- Display di UI menggunakan format Title Case dengan spasi (contoh: "Bangka Belitung")
