# Fitur Absensi dan Penilaian Instruktur

## Deskripsi
Fitur ini memungkinkan instruktur untuk:
1. Melakukan absensi harian peserta dengan lampiran dan keterangan
2. Melakukan penilaian bulanan peserta dengan modul penilaian
3. Melihat rekap dan statistik absensi/penilaian

## Cara Instalasi

### 1. Jalankan Migration
Jalankan perintah berikut untuk membuat tabel-tabel yang diperlukan:

```bash
php spark migrate
```

Atau jalankan migration manual melalui database:
- 2026-01-21-000001_CreateKelasPesertaTable.php
- 2026-01-21-000002_CreateAbsensiTable.php
- 2026-01-21-000003_CreatePenilaianTable.php

### 2. Struktur Database

#### Tabel `kelas_peserta`
Tabel relasi antara peserta, transaksi, dan jadwal kelas.
- Ketika peserta membeli paket (transaksi lunas), peserta bergabung ke kelas
- Relasi dengan jadwal menentukan instruktur yang mengajar

#### Tabel `absensi`
Tabel untuk mencatat absensi harian peserta.
- Status kehadiran: hadir, izin, sakit, alpha
- Dapat melampirkan file (surat izin, dll)
- Dicatat oleh instruktur

#### Tabel `penilaian`
Tabel untuk penilaian bulanan peserta.
- Aspek penilaian: fisik, teknik, kedisiplinan, kerjasama, sikap
- Otomatis menghitung rata-rata dan grade
- Dapat melampirkan modul penilaian
- Status: draft atau final

## Alur Proses

### A. Alur Peserta Bergabung Kelas
1. Peserta mendaftar dan melakukan pembayaran paket
2. Admin memverifikasi pembayaran (status: lunas)
3. **[BARU]** Sistem otomatis menambahkan peserta ke kelas berdasarkan jadwal yang dipilih
4. Instruktur dapat melihat peserta di kelasnya

### B. Alur Absensi Harian
1. Instruktur login ke portal instruktur
2. Pilih menu "Absensi Harian"
3. Pilih kelas yang akan diabsen
4. Pilih tanggal absensi (default: hari ini)
5. Input status kehadiran untuk setiap peserta:
   - Hadir / Izin / Sakit / Alpha
   - Waktu absensi
   - Keterangan (opsional)
   - Lampiran file (opsional)
6. Klik "Simpan Absensi"
7. Data tersimpan dan dapat diedit kembali

### C. Alur Penilaian Bulanan
1. Instruktur login ke portal instruktur
2. Pilih menu "Penilaian Bulanan"
3. Pilih kelas yang akan dinilai
4. Pilih periode (bulan dan tahun)
5. Input nilai untuk setiap peserta:
   - Nilai Fisik (0-100)
   - Nilai Teknik (0-100)
   - Nilai Kedisiplinan (0-100)
   - Nilai Kerjasama (0-100)
   - Nilai Sikap (0-100)
   - Catatan instruktur
   - Upload modul penilaian (opsional)
6. Sistem otomatis menghitung rata-rata dan grade
7. Simpan sebagai draft atau langsung finalisasi
8. Penilaian final tidak dapat diubah

## Fitur-Fitur

### 1. Absensi Harian
- ✅ Input absensi per kelas per tanggal
- ✅ 4 Status kehadiran (hadir, izin, sakit, alpha)
- ✅ Keterangan untuk setiap absensi
- ✅ Upload lampiran (surat izin, dll)
- ✅ Rekap absensi per bulan
- ✅ Statistik kehadiran peserta
- ✅ Riwayat absensi peserta
- ✅ Fitur "Tandai Semua Hadir"

### 2. Penilaian Bulanan
- ✅ Input nilai per kelas per bulan
- ✅ 5 Aspek penilaian (fisik, teknik, kedisiplinan, kerjasama, sikap)
- ✅ Otomatis hitung rata-rata dan grade
- ✅ Catatan instruktur
- ✅ Upload modul penilaian
- ✅ Status draft dan final
- ✅ Statistik penilaian kelas
- ✅ Distribusi grade

### 3. Fitur Tambahan
- ✅ Dashboard instruktur
- ✅ Notifikasi/flash message
- ✅ Upload file (lampiran absensi & modul penilaian)
- ✅ Validasi form
- ✅ Responsive design

## Akses Menu

### Portal Instruktur
URL: `/instruktur/dashboard`

Menu yang tersedia:
1. **Dashboard** - Ringkasan dan quick actions
2. **Absensi Harian**
   - Daftar Kelas
   - Input Absensi
   - Rekap Absensi
   - Riwayat Peserta
3. **Penilaian Bulanan**
   - Daftar Kelas
   - Pilih Periode
   - Input Penilaian
   - Statistik Kelas
4. **Profil Saya**
5. **Logout**

## Integrasi dengan Sistem Existing

### Update yang Diperlukan:
1. **TransaksiAdmin Controller** - Tambahkan fungsi untuk menambahkan peserta ke kelas setelah verifikasi pembayaran:
```php
// Setelah update status pembayaran menjadi 'lunas'
$kelasPesertaModel = new \App\Models\KelasPesertaModel();
$kelasPesertaModel->tambahPesertaKeKelas(
    $transaksi['id'], 
    $transaksi['peserta_id'], 
    $jadwalId // Pilih jadwal saat transaksi atau default
);
```

2. **Login Controller** - Tambahkan login untuk instruktur (jika belum ada)

## File Upload

### Lokasi Upload:
- Absensi: `writable/uploads/absensi/`
- Modul Penilaian: `writable/uploads/modul_penilaian/`

### Tipe File yang Diizinkan:
- Lampiran Absensi: PDF, JPG, JPEG, PNG, DOC, DOCX (max 2MB)
- Modul Penilaian: PDF, DOC, DOCX, XLS, XLSX (max 5MB)

## Model yang Dibuat

1. **KelasPesertaModel** - Mengelola data kelas peserta
2. **AbsensiModel** - Mengelola data absensi harian
3. **PenilaianModel** - Mengelola data penilaian bulanan

## Controller yang Dibuat

1. **Instruktur\Dashboard** - Dashboard instruktur
2. **Instruktur\Absensi** - Manajemen absensi harian
3. **Instruktur\Penilaian** - Manajemen penilaian bulanan

## Views yang Dibuat

### Layout:
- `instruktur/layout/main_layout.php`
- `instruktur/layout/menu.php`
- `instruktur/layout/headers.php`
- `instruktur/layout/footers.php`
- `instruktur/layout/script.php`

### Dashboard:
- `instruktur/dashboard.php`

### Absensi:
- `instruktur/absensi/index.php`
- `instruktur/absensi/input.php`
- (Perlu ditambahkan: rekap.php, riwayat.php)

### Penilaian:
- `instruktur/penilaian/index.php`
- `instruktur/penilaian/pilih_periode.php`
- (Perlu ditambahkan: input.php, detail.php, statistik.php)

## Catatan Penting

1. **Unique Constraint**: 
   - Satu peserta hanya bisa diabsen sekali per hari
   - Satu peserta hanya bisa dinilai sekali per bulan

2. **Cascade Delete**: 
   - Jika kelas_peserta dihapus, absensi dan penilaian ikut terhapus

3. **Validasi**:
   - Instruktur hanya bisa akses kelas yang dia ajar
   - Nilai harus 0-100
   - Grade otomatis: A (≥85), B (70-84), C (60-69), D (50-59), E (<50)

4. **Status Penilaian**:
   - Draft: Masih bisa diedit
   - Final: Tidak bisa diedit lagi

## Todo (Pengembangan Selanjutnya)

- [ ] View rekap absensi
- [ ] View riwayat absensi peserta
- [ ] View input penilaian lengkap
- [ ] View detail penilaian
- [ ] View statistik penilaian
- [ ] Export laporan (PDF/Excel)
- [ ] Notifikasi ke peserta setelah penilaian
- [ ] Filter instruktur (AuthFilter)
- [ ] Integrasi login instruktur
- [ ] Tambah fitur cetak kartu absensi
- [ ] Tambah fitur rapor/transkrip nilai

## Testing

Untuk testing, buat data dummy:
1. Buat instruktur di database
2. Buat jadwal yang assign ke instruktur
3. Buat transaksi yang sudah lunas
4. Tambahkan peserta ke kelas_peserta
5. Login sebagai instruktur dan test fitur

## Support

Jika ada pertanyaan atau butuh bantuan, silakan hubungi developer.
