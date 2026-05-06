# Fitur Adopsi Peserta Aktif untuk Instruktur

## Deskripsi
Fitur ini memungkinkan instruktur untuk "mengadopsi" peserta yang sudah melakukan pembayaran dan dikonfirmasi oleh admin. Setelah peserta di-adopsi, mereka akan muncul di daftar absensi instruktur.

## Alur Kerja

### 1. Peserta Mendaftar dan Membayar
- Peserta mendaftar melalui form pendaftaran
- Peserta memilih paket dan melakukan pembayaran
- Admin memverifikasi dan mengonfirmasi pembayaran
- Status pembayaran berubah menjadi "Lunas"

### 2. Peserta Tersedia untuk Di-Adopsi
- Peserta yang sudah lunas akan muncul di menu **Instruktur → Adopsi Peserta → Peserta Tersedia**
- Sistem menampilkan peserta berdasarkan lokasi yang sama dengan instruktur
- Peserta yang belum di-adopsi oleh instruktur akan muncul di daftar

### 3. Instruktur Mengadopsi Peserta
- Instruktur login ke dashboard
- Buka menu **Adopsi Peserta → Peserta Tersedia**
- Klik tombol **Adopsi** pada peserta yang ingin ditambahkan
- Pilih jadwal/kelas yang akan diikuti peserta
- Konfirmasi adopsi

### 4. Peserta Muncul di Absensi
- Setelah di-adopsi, peserta akan otomatis muncul di daftar absensi
- Instruktur dapat melakukan absensi dan penilaian untuk peserta tersebut
- Peserta terdaftar di jadwal/kelas yang dipilih

## Fitur Menu

### Menu "Peserta Tersedia"
**URL:** `/instruktur/adopsi-peserta`

Menampilkan:
- Daftar peserta yang sudah lunas
- Filtered berdasarkan lokasi instruktur
- Hanya peserta yang belum di-adopsi oleh instruktur tersebut
- Informasi paket, periode aktif, dan lokasi

### Menu "Peserta Saya"
**URL:** `/instruktur/adopsi-peserta/peserta-saya`

Menampilkan:
- Daftar peserta yang sudah di-adopsi oleh instruktur
- Informasi jadwal kelas
- Status aktif peserta
- Periode bergabung

## Database Schema

### Tabel: `kelas_peserta`
Kolom yang ditambahkan:
- `instruktur_id` (INT) - ID instruktur yang mengadopsi peserta

Struktur lengkap:
```sql
- id (PK)
- transaksi_id (FK → transaksi)
- peserta_id (FK → peserta)
- jadwal_id (FK → jadwal)
- instruktur_id (FK → instruktur) [BARU]
- tanggal_bergabung
- tanggal_selesai
- status (aktif/selesai/tidak_aktif)
- created_at
- updated_at
```

## Migration

Jalankan migration untuk menambahkan kolom `instruktur_id`:

```bash
php spark migrate
```

Migration file: `2026-04-15-140000_AddInstrukturIdToKelasPeserta.php`

## Routes

```php
// Instruktur - Adopsi Peserta
$routes->group('instruktur/adopsi-peserta', [...], function($routes) {
    $routes->get('/', 'AdopsiPeserta::index');
    $routes->get('getData', 'AdopsiPeserta::getData');
    $routes->post('formAdopsi', 'AdopsiPeserta::formAdopsi');
    $routes->post('prosesAdopsi', 'AdopsiPeserta::prosesAdopsi');
    $routes->get('peserta-saya', 'AdopsiPeserta::pesertaSaya');
    $routes->get('getDataPesertaSaya', 'AdopsiPeserta::getDataPesertaSaya');
});
```

## Files Created

### Controllers
- `app/Controllers/Instruktur/AdopsiPeserta.php`

### Views
- `app/Views/instruktur/adopsi_peserta/index.php`
- `app/Views/instruktur/adopsi_peserta/form_adopsi.php`
- `app/Views/instruktur/adopsi_peserta/peserta_saya.php`

### Migrations
- `app/Database/Migrations/2026-04-15-140000_AddInstrukturIdToKelasPeserta.php`

### Updated Files
- `app/Views/instruktur/layout/menu.php` - Menambahkan menu Adopsi Peserta
- `app/Config/Routes.php` - Menambahkan routes untuk adopsi peserta

## Cara Penggunaan

### Untuk Instruktur

1. **Login sebagai Instruktur**
   - Gunakan username dan password instruktur
   
2. **Lihat Peserta Tersedia**
   - Klik menu **Adopsi Peserta → Peserta Tersedia**
   - Lihat daftar peserta yang sudah lunas di lokasi Anda
   
3. **Adopsi Peserta**
   - Klik tombol **Adopsi** pada peserta yang ingin ditambahkan
   - Pilih jadwal/kelas dari dropdown
   - Klik **Adopsi Peserta ke Kelas**
   
4. **Lihat Peserta yang Sudah Di-Adopsi**
   - Klik menu **Adopsi Peserta → Peserta Saya**
   - Lihat daftar peserta yang sudah Anda adopsi
   
5. **Melakukan Absensi**
   - Peserta yang sudah di-adopsi akan otomatis muncul di **Absensi Harian**
   - Pilih kelas/jadwal yang berisi peserta tersebut
   - Lakukan absensi seperti biasa

## Query Logic

### Peserta yang Tersedia untuk Di-Adopsi

```sql
SELECT peserta dengan kriteria:
- Status pembayaran = 'lunas'
- Lokasi pelatihan = lokasi instruktur
- Belum pernah di-adopsi oleh instruktur tersebut
  (transaksi_id NOT IN kelas_peserta dengan instruktur_id tertentu)
```

### Flow Adopsi

1. Instruktur memilih peserta
2. Sistem menampilkan form dengan daftar jadwal instruktur
3. Instruktur memilih jadwal
4. Sistem insert ke `kelas_peserta`:
   - transaksi_id
   - peserta_id
   - jadwal_id
   - instruktur_id ← ID instruktur yang login
   - tanggal_bergabung ← dari transaksi.tanggal_mulai
   - tanggal_selesai ← dari transaksi.tanggal_selesai
   - status = 'aktif'

## Keamanan

- Semua route dilindungi dengan filter `instruktur`
- Hanya instruktur yang login yang bisa mengakses
- Instruktur hanya bisa melihat peserta di lokasi yang sama
- Instruktur hanya bisa adopsi peserta yang belum pernah di-adopsi sebelumnya

## Troubleshooting

### Peserta tidak muncul di daftar
- Pastikan peserta sudah lunas (status_pembayaran = 'lunas')
- Pastikan lokasi peserta sama dengan lokasi instruktur
- Cek apakah peserta sudah di-adopsi sebelumnya

### Tidak ada jadwal untuk dipilih
- Pastikan instruktur sudah memiliki jadwal kelas
- Hubungi admin untuk membuat jadwal jika belum ada

### Peserta tidak muncul di absensi
- Pastikan adopsi berhasil (cek di menu Peserta Saya)
- Pastikan memilih jadwal yang benar saat melakukan absensi
- Cek status peserta masih 'aktif'

## Testing

1. **Test Adopsi Peserta:**
   ```
   - Login sebagai instruktur
   - Buka /instruktur/adopsi-peserta
   - Adopsi satu peserta
   - Verifikasi muncul di Peserta Saya
   ```

2. **Test Absensi:**
   ```
   - Setelah adopsi, buka menu Absensi
   - Pilih jadwal yang berisi peserta yang di-adopsi
   - Pastikan peserta muncul di daftar absensi
   ```

3. **Test Filter Lokasi:**
   ```
   - Pastikan hanya peserta dengan lokasi sama yang muncul
   - Test dengan instruktur dari lokasi berbeda
   ```
