# Sistem Auto-Assign Instruktur Berdasarkan Lokasi

## Overview
Sistem ini memungkinkan peserta yang mendaftar akan secara otomatis dipasangkan dengan instruktur (coach) sesuai dengan lokasi yang dipilih. Setiap lokasi memiliki Head Coach dan Assistant Coach yang akan membimbing peserta.

## Data Instruktur per Lokasi

### PALEMBANG (4 Coach)
1. **Kevin Ariyanto S.IP** - Head Coach Palembang
   - Email: ariyantokevin11@gmail.com
   - Username: `head_coach_palembang`

2. **M. Harry Zalili** - Asisten Coach PLG 1
   - Email: dial69702@gmail.com
   - Username: `assisten_coach_plg_1`

3. **Nover Arlandika** - Asisten Coach PLG 2
   - Email: noverarlandika2019@gmail.com
   - Username: `assisten_coach_plg_2`

4. **Dedi Prabowo** - Asisten Coach PLG 3
   - Email: dediprabowoo21@gmail.com
   - Username: `assisten_coach_plg_3`

### BANGKA BELITUNG (2 Coach)
1. **RM Ainur Fahri S, Tr.K.K.K** - Head Coach Babel
   - Email: ainurfahri97@gmail.com
   - Username: `head_coach_babel`

2. **Heru Jatmiko** - Asisten Coach Babel 1
   - Email: herujatmiko979@gmail.com
   - Username: `assisten_coach_babel_1`

### JAMBI (2 Coach)
1. **M. Septiangga Yuriko S.Pd** - Head Coach Jambi
   - Email: septianangga428@gmail.com
   - Username: `head_coach_jambi`

2. **Sukma Putra Jaya** - Asisten Coach Jambi 1
   - Email: sukmaputrajaya02@gmail.com
   - Username: `assisten_coach_jambi_1`

### BENGKULU (1 Coach)
1. **Egi Patli Pranata S.Pd** - Head Coach Bengkulu
   - Email: egipatlipranata1@gmail.com
   - Username: `head_coach_bengkulu`

**Total: 9 Instruktur**

---

## Instalasi Database

### 1. Tambahkan Data Instruktur
```bash
mysql -u root -p nama_database < insert_instruktur_by_lokasi.sql
```

### 2. Update Struktur Database
```bash
mysql -u root -p nama_database < alter_add_lokasi_and_instruktur_relation.sql
```

Script ini akan:
- Menambahkan kolom `lokasi` ke tabel `pendaftaran` dan `peserta`
- Menambahkan kolom `instruktur_id` ke tabel `kelas_peserta`
- Membuat stored procedure `sp_assign_head_coach` untuk auto-assign
- Membuat function `fn_get_instruktur_by_lokasi`
- Membuat view `view_peserta_instruktur` untuk monitoring

---

## Alur Sistem

### 1. Pendaftaran Peserta
```
Peserta mengisi form pendaftaran
    ↓
Memilih LOKASI (Palembang/Jambi/Bengkulu/Bangka Belitung)
    ↓
Submit → Redirect ke WhatsApp Admin sesuai lokasi
    ↓
Data tersimpan dengan field 'lokasi'
```

### 2. Verifikasi Admin
```
Admin menerima data pendaftaran via WhatsApp
    ↓
Admin verifikasi data di sistem
    ↓
Status pendaftaran: DISETUJUI
    ↓
Peserta menerima email/notifikasi
```

### 3. Pembayaran & Aktivasi
```
Peserta melakukan pembayaran paket
    ↓
Admin konfirmasi pembayaran
    ↓
Sistem membuat akun PESERTA
    ↓
AUTO-ASSIGN: Peserta dipasangkan dengan Head Coach sesuai lokasi
    ↓
Data masuk ke tabel kelas_peserta dengan instruktur_id
```

### 4. Proses Pelatihan
```
Instruktur login ke sistem
    ↓
Melihat daftar peserta sesuai LOKASI mereka
    ↓
Membuat jadwal kelas
    ↓
Melakukan absensi peserta saat kelas berlangsung
    ↓
Input penilaian peserta
```

---

## Implementasi di Code

### A. Saat Membuat Peserta Baru (setelah pembayaran)

**File: `app/Controllers/Admin/PendaftaranAdmin.php` (atau sejenisnya)**

```php
use App\Models\PesertaModel;
use App\Models\InstrukturModel;
use App\Models\KelasPesertaModel;

public function aktivasiPeserta($pendaftaranId)
{
    $pendaftaranModel = new \App\Models\PendaftaranModel();
    $pesertaModel = new PesertaModel();
    $instrukturModel = new InstrukturModel();
    $kelasModel = new KelasPesertaModel();
    
    // Get data pendaftaran
    $pendaftaran = $pendaftaranModel->find($pendaftaranId);
    
    if (!$pendaftaran) {
        return redirect()->back()->with('error', 'Data pendaftaran tidak ditemukan');
    }
    
    // Generate username & password
    $username = strtolower(str_replace(' ', '', $pendaftaran['nama_lengkap'])) . rand(100, 999);
    $password = 'peserta123'; // atau generate random
    
    // Buat data peserta
    $dataPeserta = [
        'pendaftaran_id' => $pendaftaranId,
        'username' => $username,
        'password' => $password,
        'nama_lengkap' => $pendaftaran['nama_lengkap'],
        'email' => $pendaftaran['email'],
        'no_telepon' => $pendaftaran['no_telepon'],
        'tanggal_lahir' => $pendaftaran['tanggal_lahir'],
        'jenis_kelamin' => $pendaftaran['jenis_kelamin'],
        'alamat' => $pendaftaran['alamat'],
        'lokasi' => $pendaftaran['lokasi'], // PENTING!
        'foto' => $pendaftaran['foto'],
        'status' => 'aktif'
    ];
    
    // Insert peserta
    $pesertaId = $pesertaModel->insert($dataPeserta);
    
    if ($pesertaId) {
        // AUTO-ASSIGN INSTRUKTUR berdasarkan lokasi
        $instrukturId = $instrukturModel->getInstrukturIdByLokasi($pendaftaran['lokasi']);
        
        if ($instrukturId) {
            // Insert ke kelas_peserta dengan instruktur_id
            $dataKelas = [
                'transaksi_id' => $transaksiId, // dari transaksi pembayaran
                'peserta_id' => $pesertaId,
                'jadwal_id' => $jadwalId, // jadwal yang dipilih
                'instruktur_id' => $instrukturId, // AUTO-ASSIGNED!
                'tanggal_bergabung' => date('Y-m-d'),
                'status' => 'aktif'
            ];
            
            $kelasModel->insert($dataKelas);
        }
        
        // Kirim email ke peserta dengan username & password
        // ...
        
        return redirect()->back()->with('success', 'Peserta berhasil diaktivasi dan dipasangkan dengan instruktur');
    }
    
    return redirect()->back()->with('error', 'Gagal membuat akun peserta');
}
```

### B. Instruktur Melihat Peserta Sesuai Lokasi

**File: `app/Controllers/Instruktur/Dashboard.php`**

```php
public function index()
{
    $instrukturModel = new \App\Models\InstrukturModel();
    $kelasPesertaModel = new \App\Models\KelasPesertaModel();
    
    // Get instruktur yang login
    $instrukturId = session()->get('instruktur_id');
    $instruktur = $instrukturModel->find($instrukturId);
    $lokasiInstruktur = $instruktur['lokasi_pelatihan'];
    
    // Get semua peserta di lokasi yang sama
    $peserta = $kelasPesertaModel
        ->select('kelas_peserta.*, peserta.nama_lengkap, peserta.email, peserta.foto, peserta.lokasi')
        ->join('peserta', 'peserta.id = kelas_peserta.peserta_id')
        ->where('peserta.lokasi', $lokasiInstruktur)
        ->where('kelas_peserta.status', 'aktif')
        ->findAll();
    
    $data = [
        'title' => 'Dashboard Instruktur',
        'peserta' => $peserta,
        'lokasi' => $lokasiInstruktur
    ];
    
    return view('instruktur/dashboard', $data);
}
```

### C. Filter Peserta untuk Absensi

**File: `app/Controllers/Instruktur/Absensi.php`**

```php
public function pilihKelas()
{
    $jadwalModel = new \App\Models\JadwalModel();
    $instrukturId = session()->get('instruktur_id');
    $instruktur = $this->instrukturModel->find($instrukturId);
    
    // Hanya tampilkan jadwal di lokasi instruktur
    $jadwal = $jadwalModel
        ->where('lokasi', $instruktur['lokasi_pelatihan'])
        ->where('status', 'aktif')
        ->orderBy('tanggal', 'DESC')
        ->findAll();
    
    return view('instruktur/absensi/pilih_kelas', ['jadwal' => $jadwal]);
}

public function inputAbsensi($jadwalId)
{
    $kelasPesertaModel = new \App\Models\KelasPesertaModel();
    
    // Get peserta di jadwal ini
    $peserta = $kelasPesertaModel->getPesertaByJadwal($jadwalId);
    
    return view('instruktur/absensi/input', ['peserta' => $peserta]);
}
```

---

## Query Berguna

### 1. Lihat Peserta per Lokasi
```sql
SELECT lokasi, COUNT(*) as jumlah_peserta
FROM peserta
WHERE status = 'aktif'
GROUP BY lokasi;
```

### 2. Lihat Instruktur per Lokasi
```sql
SELECT lokasi_pelatihan, COUNT(*) as jumlah_instruktur
FROM instruktur
WHERE status = 'aktif'
GROUP BY lokasi_pelatihan;
```

### 3. Lihat Relasi Peserta-Instruktur
```sql
SELECT * FROM view_peserta_instruktur
WHERE status_kelas = 'aktif'
ORDER BY peserta_lokasi, peserta_nama;
```

### 4. Peserta yang Belum Terassign Instruktur
```sql
SELECT p.id, p.nama_lengkap, p.lokasi
FROM peserta p
LEFT JOIN kelas_peserta kp ON p.id = kp.peserta_id
WHERE p.status = 'aktif'
AND kp.instruktur_id IS NULL;
```

---

## Credential Login

### Instruktur
- **Username**: Sesuai data di atas (contoh: `head_coach_palembang`)
- **Password**: `123456` (default, wajib diganti setelah login pertama)

### Peserta
- **Username**: Akan digenerate saat aktivasi (contoh: `johndoe123`)
- **Password**: Akan dikirim via email setelah aktivasi

---

## Checklist Implementasi

- [x] Buat SQL script insert instruktur
- [x] Buat SQL script alter table untuk lokasi
- [x] Update Model (PendaftaranModel, PesertaModel, KelasPesertaModel, InstrukturModel)
- [x] Tambah method getInstrukturByLokasi & getHeadCoachByLokasi
- [ ] Update Controller Admin untuk aktivasi peserta dengan auto-assign
- [ ] Update Controller Instruktur untuk filter by lokasi
- [ ] Update View Dashboard Instruktur untuk tampilkan peserta sesuai lokasi
- [ ] Update View Absensi untuk filter peserta by lokasi
- [ ] Testing flow pendaftaran → aktivasi → auto-assign

---

## Testing

### 1. Insert Data Instruktur
```bash
mysql -u root -p nama_database < insert_instruktur_by_lokasi.sql
```

### 2. Verifikasi Data
```sql
SELECT nama_lengkap, username, lokasi_pelatihan, status FROM instruktur;
```

### 3. Test Auto-Assign
```sql
-- Test function
SELECT fn_get_instruktur_by_lokasi('palembang');
SELECT fn_get_instruktur_by_lokasi('jambi');
SELECT fn_get_instruktur_by_lokasi('bengkulu');
SELECT fn_get_instruktur_by_lokasi('bangka_belitung');
```

---

## Troubleshooting

### Problem: Instruktur tidak bisa melihat peserta
**Solution**: Pastikan field `lokasi` di tabel `peserta` sudah terisi dengan benar

### Problem: Auto-assign tidak berfungsi
**Solution**: Cek apakah ada instruktur aktif di lokasi yang dipilih:
```sql
SELECT * FROM instruktur WHERE lokasi_pelatihan = 'palembang' AND status = 'aktif';
```

### Problem: Peserta masuk ke instruktur yang salah
**Solution**: Update manual instruktur_id di kelas_peserta:
```sql
UPDATE kelas_peserta SET instruktur_id = [ID_INSTRUKTUR_BENAR] WHERE peserta_id = [ID_PESERTA];
```

---

## Next Steps

1. **Implementasi UI Admin**: Halaman untuk manage assignment instruktur-peserta
2. **Dashboard Instruktur**: Tampilkan statistik peserta per lokasi
3. **Notifikasi**: Kirim notifikasi ke instruktur saat ada peserta baru di lokasi mereka
4. **Laporan**: Generate laporan per lokasi (jumlah peserta, kehadiran, nilai)
5. **Multi-Instruktur**: Izinkan peserta di-assign ke multiple instruktur (team teaching)
