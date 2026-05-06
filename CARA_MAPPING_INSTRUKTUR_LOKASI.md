# 📍 Cara Mapping Instruktur Berdasarkan Lokasi

## Overview
Sistem otomatis menempatkan peserta ke kelas instruktur berdasarkan **lokasi pelatihan yang dipilih peserta** saat membeli paket.

---

## 🎯 Alur Lengkap Auto-Assign

### 1️⃣ Setup Instruktur dengan Lokasi
**Dilakukan oleh: Admin**

1. Login ke `/admin`
2. Menu **Instruktur** → Tambah/Edit Instruktur
3. Isi form dengan data instruktur:
   - Nama Lengkap
   - Email
   - No. Telepon
   - Spesialisasi (Fitness, Yoga, dll)
   - **Lokasi Pelatihan** ← **PENTING!** (contoh: PALEMBANG, JAKARTA, BANDUNG)
   - Username & Password (untuk login instruktur)
   - Status: **Aktif**

4. Pastikan instruktur punya **Jadwal Aktif**:
   - Menu **Jadwal** → Tambah Jadwal
   - Pilih Instruktur
   - Set Hari, Jam Mulai, Jam Selesai
   - Status: **Aktif**

**Contoh Data:**
```
Instruktur A:
- Nama: Ahmad Redho
- Lokasi Pelatihan: PALEMBANG
- Status: Aktif
- Jadwal: Senin 08:00-10:00 (Aktif)

Instruktur B:
- Nama: Budi Santoso  
- Lokasi Pelatihan: JAKARTA
- Status: Aktif
- Jadwal: Rabu 14:00-16:00 (Aktif)
```

---

### 2️⃣ Peserta Pilih Paket & Lokasi
**Dilakukan oleh: Peserta**

1. Login ke `/peserta`
2. Menu **Paket** → Pilih paket yang diinginkan
3. Klik **Pilih Paket**
4. Di form pemilihan:
   - **Pilih Lokasi Latihan** dari dropdown
     - Dropdown otomatis menampilkan lokasi dari instruktur yang aktif
     - Contoh: PALEMBANG, JAKARTA, BANDUNG
   - Upload Bukti Pembayaran
   - Klik **Submit & Notifikasi Admin**

**Screenshot Form:**
```
┌─────────────────────────────────────────┐
│ Form Pemilihan Paket                    │
├─────────────────────────────────────────┤
│ Paket: Premium (3 Bulan) - Rp 4.000.000│
│                                         │
│ Pilih Lokasi Latihan: *                │
│ [▼ -- Pilih Lokasi --              ]   │
│    - PALEMBANG                          │
│    - JAKARTA                            │
│    - BANDUNG                            │
│                                         │
│ Upload Bukti Pembayaran: *              │
│ [Choose File]                           │
│                                         │
│ [Batal] [Submit & Notifikasi Admin]    │
└─────────────────────────────────────────┘
```

5. Data tersimpan dengan status **Pending** (menunggu verifikasi admin)

**Data yang Tersimpan:**
```sql
INSERT INTO transaksi 
(peserta_id, paket_id, lokasi_pelatihan, kode_transaksi, total_bayar, status_pembayaran)
VALUES 
(1, 1, 'PALEMBANG', 'TRX20260122ABC', 4000000, 'pending');
```

---

### 3️⃣ Admin Verifikasi Pembayaran (AUTO-ASSIGN TERJADI!)
**Dilakukan oleh: Admin**

1. Login ke `/admin`
2. Menu **Pembayaran** → **Pending Verifikasi**
3. Tabel menampilkan transaksi pending dengan **kolom lokasi yang dipilih peserta**:

```
┌────┬──────────────┬────────────┬──────────┬────────────┬─────────┐
│ No │ Kode Trans   │ Peserta    │ Paket    │ Lokasi     │ Aksi    │
├────┼──────────────┼────────────┼──────────┼────────────┼─────────┤
│ 1  │ TRX2026...   │ Redho      │ Premium  │ PALEMBANG  │ [👁][✓][✗]│
└────┴──────────────┴────────────┴──────────┴────────────┴─────────┘
```

4. Klik **Lihat Bukti** (ikon mata) → Cek bukti transfer
5. Klik **Verifikasi** (ikon centang) → **AUTO-ASSIGN DIMULAI!**

**Proses Auto-Assign:**
```
1. Sistem ambil lokasi_pelatihan dari transaksi ("PALEMBANG")
2. Cari instruktur dengan:
   - lokasi_pelatihan = "PALEMBANG"
   - status = "aktif"
3. Ambil jadwal aktif instruktur tersebut
4. Insert ke tabel kelas_peserta:
   - peserta_id: dari transaksi
   - jadwal_id: dari jadwal instruktur
   - transaksi_id: ID transaksi
   - tanggal_bergabung: tanggal_mulai paket
   - tanggal_selesai: tanggal_selesai paket
   - status: aktif
5. Berhasil! Peserta masuk kelas.
```

6. Flash Message:
   - ✅ Sukses: "Pembayaran diverifikasi dan peserta telah ditambahkan ke kelas instruktur di lokasi PALEMBANG"
   - ⚠️ Warning: "Pembayaran diverifikasi tapi tidak ada instruktur di lokasi XXX. Silakan assign manual."

---

### 4️⃣ Instruktur Lihat Peserta Baru
**Dilakukan oleh: Instruktur**

1. Login ke `/instruktur` (username & password sudah di-set admin)
2. Dashboard menampilkan:
   - Total Peserta Aktif (termasuk peserta baru yang baru auto-assign)
   - Daftar kelas
3. Menu **Absensi** → Pilih kelas → Peserta baru muncul di daftar
4. Menu **Penilaian** → Bisa langsung nilai peserta tersebut

---

## 🔍 Troubleshooting

### ❌ Auto-Assign Gagal
**Masalah:** "Tidak ada instruktur di lokasi XXX"

**Penyebab:**
- Tidak ada instruktur dengan `lokasi_pelatihan` yang sama
- Instruktur ada tapi `status = nonaktif`
- Instruktur aktif tapi tidak punya jadwal aktif

**Solusi:**
1. Cek tabel instruktur:
   ```sql
   SELECT id, nama_lengkap, lokasi_pelatihan, status 
   FROM instruktur 
   WHERE lokasi_pelatihan = 'XXX';
   ```
2. Pastikan minimal 1 instruktur dengan:
   - `lokasi_pelatihan` sesuai
   - `status = 'aktif'`
   - Punya jadwal aktif
3. Jika tidak ada, assign manual atau tambah instruktur baru

### ⚠️ Dropdown Lokasi Kosong
**Masalah:** Dropdown "Pilih Lokasi" tidak ada pilihan

**Penyebab:**
- Semua instruktur `status = nonaktif`
- Field `lokasi_pelatihan` kosong di semua instruktur

**Solusi:**
1. Edit minimal 1 instruktur
2. Set `lokasi_pelatihan` (contoh: PALEMBANG)
3. Set `status = aktif`
4. Refresh halaman peserta

### 🔄 Manual Assign
Jika auto-assign gagal, admin bisa manual assign:

```sql
-- Ambil jadwal instruktur yang diinginkan
SELECT id, hari, jam_mulai, instruktur_id 
FROM jadwal 
WHERE instruktur_id = X AND status = 'aktif';

-- Insert manual ke kelas_peserta
INSERT INTO kelas_peserta 
(transaksi_id, peserta_id, jadwal_id, tanggal_bergabung, tanggal_selesai, status)
VALUES 
(123, 456, 789, '2026-01-22', '2026-04-22', 'aktif');
```

---

## 📊 Monitoring

### Cek Log Auto-Assign
```bash
tail -f writable/logs/log-$(date +%Y-%m-%d).log | grep "auto-assign"
```

**Log Sukses:**
```
INFO - Peserta 1 berhasil auto-assign ke kelas dengan lokasi PALEMBANG
```

**Log Gagal:**
```
WARNING - Gagal auto-assign peserta 1 - tidak ada instruktur aktif dengan lokasi JAKARTA
```

### Query Monitoring
```sql
-- Cek peserta di kelas per lokasi
SELECT 
    i.lokasi_pelatihan,
    COUNT(kp.id) as jumlah_peserta
FROM kelas_peserta kp
JOIN jadwal j ON j.id = kp.jadwal_id
JOIN instruktur i ON i.id = j.instruktur_id
WHERE kp.status = 'aktif'
GROUP BY i.lokasi_pelatihan;

-- Cek transaksi pending dengan lokasi
SELECT 
    kode_transaksi,
    peserta_id,
    lokasi_pelatihan,
    status_pembayaran
FROM transaksi
WHERE status_pembayaran = 'pending'
ORDER BY created_at DESC;
```

---

## 📝 Best Practices

1. **Setup Instruktur Terlebih Dahulu**
   - Pastikan semua lokasi punya minimal 1 instruktur aktif
   - Gunakan format uppercase untuk konsistensi (PALEMBANG, bukan Palembang)

2. **Validasi Sebelum Verifikasi**
   - Cek kolom "Lokasi Dipilih" di tabel pending
   - Pastikan ada instruktur untuk lokasi tersebut

3. **Informasikan ke Instruktur**
   - Setelah verifikasi, beri tahu instruktur ada peserta baru
   - Instruktur cek dashboard untuk lihat peserta baru

4. **Monitor Dashboard Instruktur**
   - Dashboard menampilkan total peserta aktif
   - Update real-time setelah auto-assign

---

## 🎓 FAQ

**Q: Bisa 1 peserta masuk ke beberapa lokasi?**  
A: Tidak. 1 transaksi = 1 lokasi. Jika ingin pindah lokasi, beli paket baru.

**Q: Bisa ubah lokasi setelah verifikasi?**  
A: Tidak otomatis. Admin harus manual update `kelas_peserta.jadwal_id` ke instruktur lokasi lain.

**Q: Bagaimana jika lokasi penuh?**  
A: Saat ini tidak ada limit. Semua peserta di lokasi yang sama masuk ke instruktur tersebut.

**Q: Bisa 1 lokasi punya banyak instruktur?**  
A: Ya, tapi sistem auto-assign hanya pilih instruktur pertama yang ketemu. Untuk distribute, perlu custom logic.

---

## 🚀 Next Steps

Setelah setup:
1. ✅ Test alur lengkap: Setup instruktur → Peserta beli → Admin verifikasi
2. ✅ Cek log untuk konfirmasi auto-assign berhasil
3. ✅ Instruktur login dan verifikasi peserta muncul di kelasnya
4. ✅ Monitor dashboard instruktur untuk status paket peserta
