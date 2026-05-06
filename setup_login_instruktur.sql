-- ================================================================
-- SQL UNTUK MEMBUAT AKUN LOGIN INSTRUKTUR
-- ================================================================
-- Jalankan script ini setelah migration dijalankan
-- ================================================================

-- CARA 1: Update instruktur yang sudah ada dengan username dan password
-- Ganti ID dan data sesuai instruktur yang ingin diberi akses login

-- Update instruktur dengan ID 1 (sesuaikan dengan data Anda)
UPDATE instruktur 
SET username = 'budi',
    password = 'password123'  -- Untuk production, gunakan password yang di-hash
WHERE id = 1;

-- Update instruktur dengan ID 2
UPDATE instruktur 
SET username = 'siti',
    password = 'password123'
WHERE id = 2;

-- ================================================================
-- CARA 2: Insert instruktur baru langsung dengan username & password
-- ================================================================

INSERT INTO instruktur (
    nama_lengkap, 
    email, 
    username, 
    password, 
    no_telepon, 
    spesialisasi, 
    pengalaman, 
    foto, 
    status, 
    created_at, 
    updated_at
) VALUES 
(
    'Budi Santoso', 
    'budi@instruktur.com', 
    'budi', 
    'password123',  -- Password plain text (untuk production gunakan hash)
    '08123456789', 
    'Sepak Bola', 
    '5 tahun sebagai pelatih sepak bola profesional', 
    'default.png', 
    'aktif', 
    NOW(), 
    NOW()
),
(
    'Siti Rahayu', 
    'siti@instruktur.com', 
    'siti', 
    'password123', 
    '08234567890', 
    'Basket', 
    '3 tahun melatih basket tingkat SMA', 
    'default.png', 
    'aktif', 
    NOW(), 
    NOW()
);

-- ================================================================
-- CARA 3: Menggunakan password yang di-hash (RECOMMENDED untuk production)
-- ================================================================

-- Generate password hash menggunakan PHP:
-- php -r "echo password_hash('password123', PASSWORD_BCRYPT);"
-- Contoh hasil: $2y$10$abcdefghijklmnopqrstuvwxyz1234567890

-- Kemudian update:
UPDATE instruktur 
SET password = '$2y$10$abcdefghijklmnopqrstuvwxyz1234567890'  -- Ganti dengan hash yang sebenarnya
WHERE username = 'budi';

-- ================================================================
-- VERIFIKASI DATA
-- ================================================================

-- Cek instruktur yang bisa login
SELECT id, nama_lengkap, email, username, status 
FROM instruktur 
WHERE username IS NOT NULL AND password IS NOT NULL;

-- ================================================================
-- TESTING LOGIN
-- ================================================================
-- Setelah data dibuat, test login di: http://localhost/aplikasi/login
-- 
-- Kredensial:
-- Username: budi
-- Password: password123
--
-- Setelah login berhasil, akan redirect ke: /instruktur/dashboard
-- ================================================================

-- ================================================================
-- NOTES PENTING:
-- ================================================================
-- 1. Migration 2026-01-21-000004_AddLoginFieldsToInstruktur.php 
--    sudah menambahkan kolom: username, password, pengalaman
--
-- 2. Login controller sudah diupdate untuk handle login instruktur
--    Urutan pengecekan: Admin → Peserta → Instruktur
--
-- 3. Filter 'instruktur' sudah diterapkan di semua route /instruktur/*
--
-- 4. Session yang di-set saat login instruktur:
--    - instruktur_id
--    - instruktur_username
--    - nama_instruktur
--    - instruktur_email
--    - foto_profil
--    - instruktur_logged_in = true
--
-- 5. Untuk production, SELALU gunakan password yang di-hash!
--    Jangan simpan password plain text!
-- ================================================================
