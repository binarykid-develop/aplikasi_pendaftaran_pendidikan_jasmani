# Sistem Auto-Assign Peserta dan Manajemen Masa Paket

## Overview
Sistem otomatis yang mengatur penempatan peserta ke kelas instruktur berdasarkan lokasi pelatihan dan membatasi akses peserta yang paketnya sudah habis masa berlaku.

## Fitur Utama

### 1. Auto-Assign Berdasarkan Lokasi
**Cara Kerja:**
- Saat admin **verifikasi pembayaran** (status lunas), sistem otomatis mencari instruktur dengan lokasi pelatihan yang sama
- Peserta langsung ditambahkan ke kelas instruktur tersebut
- Logging lengkap untuk tracking proses auto-assign

**File Terkait:**
- `app/Controllers/Admin/TransaksiAdmin.php` → method `verifikasi()`
- `app/Models/KelasPesertaModel.php` → method `autoAssignPesertaByLokasi()`

**Contoh Flow:**
```
Peserta memilih paket di lokasi "PALEMBANG"
    ↓
Admin verifikasi pembayaran
    ↓
Sistem cari instruktur dengan lokasi_pelatihan = "PALEMBANG"
    ↓
Ambil jadwal aktif instruktur tersebut
    ↓
Tambahkan peserta ke kelas_peserta
```

### 2. Validasi Masa Paket
**Cara Kerja:**
- Setiap request peserta melewati `PesertaFilter`
- Filter mengecek tanggal_selesai dari transaksi terakhir yang lunas
- Jika expired → redirect ke dashboard dengan pesan error
- Jika aktif → set session info (sisa hari, status)

**Status Paket:**
- `tidak_ada`: Belum pernah beli paket
- `expired`: Sudah melewati tanggal_selesai
- `aktif`: Masih dalam masa berlaku

**Akses yang Diblokir (jika expired):**
- ❌ Fitur absensi
- ❌ Fitur penilaian
- ❌ Fitur transaksi lainnya
- ✅ Dashboard (untuk melihat status)
- ✅ Menu paket (untuk perpanjang)

### 3. Informasi untuk Instruktur
**Dashboard Instruktur menampilkan:**
- Total peserta aktif
- Total peserta dengan paket expired
- Tabel detail peserta expired (nama, email, paket, tanggal selesai)

**File:**
- `app/Controllers/Instruktur/Dashboard.php`
- `app/Views/instruktur/dashboard.php`

## Database Schema

### Tabel: instruktur
```sql
ALTER TABLE instruktur 
ADD COLUMN lokasi_pelatihan VARCHAR(100) AFTER spesialisasi 
COMMENT 'Lokasi/domisili pelatihan instruktur';
```

### Tabel: kelas_peserta
```sql
- transaksi_id (FK ke transaksi)
- peserta_id (FK ke peserta)
- jadwal_id (FK ke jadwal)
- tanggal_bergabung (dari transaksi.tanggal_mulai)
- tanggal_selesai (dari transaksi.tanggal_selesai)
- status (aktif/nonaktif)
```

## Penggunaan

### A. Setup Instruktur dengan Lokasi
1. Login sebagai **Admin**
2. Menu **Instruktur** → Tambah/Edit
3. Isi field **Lokasi Pelatihan** (contoh: PALEMBANG, JAKARTA, BANDUNG)
4. Pastikan instruktur punya **jadwal aktif**

### B. Flow Peserta Beli Paket
1. Peserta pilih paket
2. Upload bukti pembayaran
3. Admin verifikasi pembayaran → **AUTO-ASSIGN** ke kelas
4. Peserta masuk ke kelas instruktur dengan lokasi yang sama

### C. Monitoring Paket Expired
1. Login sebagai **Instruktur**
2. Dashboard → lihat card **"Paket Expired"**
3. Tabel di bawah menampilkan detail peserta yang paketnya habis

### D. Session Peserta
```php
// Cek status paket di controller
$paketStatus = session()->get('paket_status'); // 'aktif' | 'expired' | 'tidak_ada'
$paketExpired = session()->get('paket_expired'); // true | false
$sisaHari = session()->get('sisa_hari'); // integer
```

## Method Penting

### KelasPesertaModel
```php
// Auto-assign peserta ke kelas berdasarkan lokasi
autoAssignPesertaByLokasi($transaksiId, $pesertaId, $lokasiPelatihan)

// Cek apakah paket masih aktif
isPaketAktif($transaksiId, $pesertaId)

// Get peserta dengan paket expired
getPesertaPaketExpired($instrukturId = null)
```

### PesertaFilter
```php
// Before request - cek login & validasi masa paket
before(RequestInterface $request, $arguments = null)
```

## Logging

Sistem mencatat aktivitas penting:
```php
log_message('info', "Peserta {$pesertaId} berhasil auto-assign ke kelas");
log_message('warning', "Gagal auto-assign - tidak ada instruktur dengan lokasi {$lokasiPelatihan}");
log_message('error', "Instruktur tidak memiliki jadwal aktif");
```

**Lokasi log:** `writable/logs/log-YYYY-MM-DD.log`

## Troubleshooting

### Peserta tidak otomatis masuk kelas
**Penyebab:**
- Tidak ada instruktur dengan lokasi yang sama
- Instruktur tidak punya jadwal aktif

**Solusi:**
1. Pastikan instruktur sudah set lokasi_pelatihan
2. Pastikan instruktur punya jadwal dengan status = 'aktif'
3. Cek log untuk detail error

### Filter peserta terlalu ketat
**Modifikasi di:** `app/Filters/PesertaFilter.php`
```php
// Tambah path yang boleh diakses meski expired
$allowedPaths = ['/peserta', '/peserta/dashboard', '/peserta/paket'];
if (in_array($currentPath, $allowedPaths)) {
    return null; // Allow access
}
```

### Warning masa paket
Filter akan show warning jika paket tinggal **≤ 7 hari**:
```php
if ($sisaHari <= 7 && $sisaHari > 0) {
    session()->setFlashdata('warning', 'Paket akan habis dalam X hari');
}
```

## Testing

### Test Auto-Assign
1. Buat instruktur dengan lokasi = "PALEMBANG"
2. Buat jadwal untuk instruktur tersebut (status aktif)
3. Peserta beli paket
4. Admin verifikasi pembayaran
5. Cek tabel `kelas_peserta` → harus ada record baru
6. Cek log untuk konfirmasi

### Test Filter Paket
1. Edit `transaksi.tanggal_selesai` ke tanggal kemarin
2. Login sebagai peserta tersebut
3. Coba akses `/peserta/absensi` → harus redirect ke dashboard
4. Dashboard harus tampil pesan "Paket sudah habis"

## Migration Files
1. `2026-01-21-000005_AddLokasiPelatihanToInstruktur.php`

## Dependencies
- CodeIgniter 4.6.1
- Session library
- Database (MySQL)

## Notes
- Auto-assign hanya terjadi saat **verifikasi pembayaran pertama kali**
- Jika peserta sudah ada di kelas, tidak akan duplicate
- Filter tidak memblokir route login/logout
- Instruktur dapat melihat semua peserta expired di dashboard mereka

## Update Future
- [ ] Auto-reminder email untuk peserta yang paketnya akan habis
- [ ] Disable otomatis status peserta di kelas_peserta jika expired
- [ ] Multi-lokasi per instruktur
- [ ] Auto-extend paket untuk member VIP
