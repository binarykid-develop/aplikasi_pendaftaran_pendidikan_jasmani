-- ================================================================
-- SQL SETUP UNTUK TESTING FITUR ABSENSI DAN PENILAIAN INSTRUKTUR
-- ================================================================
-- Jalankan script ini untuk membuat data dummy testing
-- ================================================================

-- 1. INSTRUKTUR (Sample Data)
INSERT INTO instruktur (nama_lengkap, email, no_telepon, spesialisasi, pengalaman, foto, status, created_at, updated_at) 
VALUES 
('Budi Santoso', 'budi@instruktur.com', '08123456789', 'Sepak Bola', '5 tahun sebagai pelatih sepak bola profesional', 'default.png', 'aktif', NOW(), NOW()),
('Siti Rahayu', 'siti@instruktur.com', '08234567890', 'Basket', '3 tahun melatih basket tingkat SMA', 'default.png', 'aktif', NOW(), NOW());

-- 2. JADWAL (Sample Data)
-- Pastikan instruktur_id sesuai dengan ID yang baru dibuat
INSERT INTO jadwal (hari, jam_mulai, jam_selesai, lokasi, keterangan, instruktur_id, status, created_at, updated_at) 
VALUES 
('Senin', '08:00:00', '10:00:00', 'Lapangan A', 'Kelas Sepak Bola Pemula', 1, 'aktif', NOW(), NOW()),
('Rabu', '13:00:00', '15:00:00', 'Hall Indoor', 'Kelas Basket Lanjutan', 1, 'aktif', NOW(), NOW()),
('Jumat', '09:00:00', '11:00:00', 'Lapangan B', 'Kelas Sepak Bola Menengah', 2, 'aktif', NOW(), NOW());

-- 3. KELAS PESERTA (Menghubungkan peserta dengan kelas)
-- Catatan: Pastikan transaksi_id, peserta_id, dan jadwal_id sudah ada
-- Sesuaikan ID sesuai data di database Anda

-- Contoh: Menambahkan 3 peserta ke kelas Senin (jadwal_id = 1)
INSERT INTO kelas_peserta (transaksi_id, peserta_id, jadwal_id, tanggal_bergabung, tanggal_selesai, status, created_at, updated_at) 
VALUES 
(1, 1, 1, '2026-01-01', '2026-04-01', 'aktif', NOW(), NOW()),
(2, 2, 1, '2026-01-01', '2026-04-01', 'aktif', NOW(), NOW()),
(3, 3, 1, '2026-01-01', '2026-04-01', 'aktif', NOW(), NOW());

-- Contoh: Menambahkan 2 peserta ke kelas Rabu (jadwal_id = 2)
INSERT INTO kelas_peserta (transaksi_id, peserta_id, jadwal_id, tanggal_bergabung, tanggal_selesai, status, created_at, updated_at) 
VALUES 
(4, 4, 2, '2026-01-01', '2026-04-01', 'aktif', NOW(), NOW()),
(5, 5, 2, '2026-01-01', '2026-04-01', 'aktif', NOW(), NOW());

-- ================================================================
-- SAMPLE DATA ABSENSI (Optional - untuk melihat contoh data)
-- ================================================================

-- Absensi untuk kelas_peserta_id = 1 (Peserta 1 di Kelas Senin)
INSERT INTO absensi (kelas_peserta_id, tanggal_absensi, waktu_absensi, status_kehadiran, keterangan, lampiran, dicatat_oleh, created_at, updated_at) 
VALUES 
(1, '2026-01-20', '08:15:00', 'hadir', 'Tepat waktu', NULL, 1, NOW(), NOW()),
(1, '2026-01-21', '08:10:00', 'hadir', 'Aktif berlatih', NULL, 1, NOW(), NOW());

-- Absensi untuk kelas_peserta_id = 2 (Peserta 2 di Kelas Senin)
INSERT INTO absensi (kelas_peserta_id, tanggal_absensi, waktu_absensi, status_kehadiran, keterangan, lampiran, dicatat_oleh, created_at, updated_at) 
VALUES 
(2, '2026-01-20', '08:20:00', 'hadir', NULL, NULL, 1, NOW(), NOW()),
(2, '2026-01-21', '08:25:00', 'izin', 'Ada keperluan keluarga', 'surat_izin.pdf', 1, NOW(), NOW());

-- ================================================================
-- SAMPLE DATA PENILAIAN (Optional - untuk melihat contoh data)
-- ================================================================

-- Penilaian Desember 2025 untuk kelas_peserta_id = 1
INSERT INTO penilaian (kelas_peserta_id, bulan, tahun, nilai_fisik, nilai_teknik, nilai_kedisiplinan, nilai_kerjasama, nilai_sikap, nilai_rata_rata, grade, catatan_instruktur, lampiran_modul, dinilai_oleh, status, created_at, updated_at) 
VALUES 
(1, 12, 2025, 85.00, 88.00, 90.00, 87.00, 89.00, 87.80, 'A', 'Peserta sangat aktif dan disiplin. Teknik sudah bagus.', 'modul_des_2025.pdf', 1, 'final', NOW(), NOW());

-- Penilaian Januari 2026 untuk kelas_peserta_id = 1 (Draft)
INSERT INTO penilaian (kelas_peserta_id, bulan, tahun, nilai_fisik, nilai_teknik, nilai_kedisiplinan, nilai_kerjasama, nilai_sikap, nilai_rata_rata, grade, catatan_instruktur, lampiran_modul, dinilai_oleh, status, created_at, updated_at) 
VALUES 
(1, 1, 2026, 82.00, 85.00, 88.00, 84.00, 86.00, 85.00, 'A', 'Perkembangan baik, pertahankan.', NULL, 1, 'draft', NOW(), NOW());

-- ================================================================
-- QUERY UNTUK CEK DATA
-- ================================================================

-- Cek jadwal beserta instruktur
SELECT j.*, i.nama_lengkap as nama_instruktur 
FROM jadwal j 
JOIN instruktur i ON i.id = j.instruktur_id
WHERE j.status = 'aktif';

-- Cek peserta di setiap kelas
SELECT 
    j.hari,
    j.jam_mulai,
    j.lokasi,
    i.nama_lengkap as instruktur,
    p.nama_lengkap as peserta,
    kp.tanggal_bergabung
FROM kelas_peserta kp
JOIN jadwal j ON j.id = kp.jadwal_id
JOIN instruktur i ON i.id = j.instruktur_id
JOIN peserta p ON p.id = kp.peserta_id
WHERE kp.status = 'aktif'
ORDER BY j.hari, p.nama_lengkap;

-- Cek absensi hari ini
SELECT 
    p.nama_lengkap,
    j.hari,
    a.tanggal_absensi,
    a.status_kehadiran,
    a.keterangan
FROM absensi a
JOIN kelas_peserta kp ON kp.id = a.kelas_peserta_id
JOIN peserta p ON p.id = kp.peserta_id
JOIN jadwal j ON j.id = kp.jadwal_id
WHERE DATE(a.tanggal_absensi) = CURDATE()
ORDER BY a.waktu_absensi;

-- Cek penilaian bulan ini
SELECT 
    p.nama_lengkap,
    pn.bulan,
    pn.tahun,
    pn.nilai_rata_rata,
    pn.grade,
    pn.status
FROM penilaian pn
JOIN kelas_peserta kp ON kp.id = pn.kelas_peserta_id
JOIN peserta p ON p.id = kp.peserta_id
WHERE pn.bulan = MONTH(CURDATE()) 
  AND pn.tahun = YEAR(CURDATE())
ORDER BY pn.nilai_rata_rata DESC;

-- ================================================================
-- SETUP LOGIN INSTRUKTUR (Jika menggunakan tabel users yang sama)
-- ================================================================

-- Opsi 1: Tambahkan kolom role ke tabel users (jika belum ada)
-- ALTER TABLE users ADD COLUMN role VARCHAR(20) DEFAULT 'admin';
-- ALTER TABLE users ADD COLUMN instruktur_id INT NULL;

-- Opsi 2: Insert user untuk instruktur (sesuaikan dengan sistem Anda)
-- INSERT INTO users (username, password, email, role, instruktur_id, created_at, updated_at)
-- VALUES ('budi', MD5('password123'), 'budi@instruktur.com', 'instruktur', 1, NOW(), NOW());

-- ================================================================
-- CLEANUP (Jika ingin hapus semua data testing)
-- ================================================================
-- HATI-HATI: Ini akan menghapus SEMUA data di tabel-tabel berikut!
-- 
-- DELETE FROM penilaian;
-- DELETE FROM absensi;
-- DELETE FROM kelas_peserta;
-- DELETE FROM jadwal;
-- DELETE FROM instruktur WHERE id > 0; -- sesuaikan dengan ID yang ingin dihapus
-- 
-- -- Reset auto increment (optional)
-- ALTER TABLE penilaian AUTO_INCREMENT = 1;
-- ALTER TABLE absensi AUTO_INCREMENT = 1;
-- ALTER TABLE kelas_peserta AUTO_INCREMENT = 1;
-- ALTER TABLE jadwal AUTO_INCREMENT = 1;
-- ALTER TABLE instruktur AUTO_INCREMENT = 1;

-- ================================================================
-- NOTES:
-- ================================================================
-- 1. Sesuaikan ID (transaksi_id, peserta_id, jadwal_id, instruktur_id) 
--    dengan data yang sudah ada di database Anda
-- 2. Pastikan migration sudah dijalankan: php spark migrate
-- 3. Untuk login instruktur, sesuaikan dengan sistem autentikasi Anda
-- 4. Data dummy ini hanya untuk testing, sesuaikan dengan kebutuhan
-- ================================================================
