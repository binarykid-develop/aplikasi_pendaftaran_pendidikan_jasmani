-- ================================================================
-- UPDATE DATA INSTRUKTUR YANG SUDAH ADA DENGAN USERNAME & PASSWORD
-- ================================================================
-- INSTRUKSI:
-- 1. Lihat dulu data instruktur yang sudah ada
-- 2. Update setiap instruktur dengan username dan password
-- 3. Test login
-- ================================================================

-- STEP 1: Lihat data instruktur yang sudah ada
SELECT id, nama_lengkap, email, no_telepon, spesialisasi, status 
FROM instruktur 
ORDER BY id;

-- ================================================================
-- STEP 2: Update dengan username & password
-- Ganti ID, username, dan password sesuai dengan data Anda
-- ================================================================

-- Contoh: Update instruktur ID 1
-- Ganti 'username_instruktur1' dengan username yang diinginkan
-- Ganti 'password123' dengan password yang diinginkan
UPDATE instruktur 
SET username = 'instruktur1',
    password = 'password123'
WHERE id = 1;

-- Contoh: Update instruktur ID 2
UPDATE instruktur 
SET username = 'instruktur2',
    password = 'password123'
WHERE id = 2;

-- Contoh: Update instruktur ID 3
UPDATE instruktur 
SET username = 'instruktur3',
    password = 'password123'
WHERE id = 3;

-- ================================================================
-- ATAU: Update berdasarkan email (lebih mudah)
-- ================================================================

-- Update berdasarkan email
UPDATE instruktur 
SET username = 'budi',
    password = 'password123'
WHERE email = 'budi@email.com';

UPDATE instruktur 
SET username = 'siti',
    password = 'password123'
WHERE email = 'siti@email.com';

-- ================================================================
-- ATAU: Otomatis buat username dari nama (HATI-HATI!)
-- ================================================================

-- PERHATIAN: Ini akan membuat username otomatis dari email
-- Pastikan email unik!
UPDATE instruktur 
SET username = LOWER(SUBSTRING_INDEX(email, '@', 1)),
    password = 'password123'
WHERE username IS NULL;

-- ================================================================
-- STEP 3: Verifikasi hasil update
-- ================================================================

-- Cek instruktur yang sudah bisa login
SELECT id, nama_lengkap, email, username, status 
FROM instruktur 
WHERE username IS NOT NULL 
ORDER BY id;

-- Hitung berapa instruktur yang sudah punya username
SELECT 
    COUNT(*) as total_instruktur,
    SUM(CASE WHEN username IS NOT NULL THEN 1 ELSE 0 END) as sudah_ada_username,
    SUM(CASE WHEN username IS NULL THEN 1 ELSE 0 END) as belum_ada_username
FROM instruktur;

-- ================================================================
-- CONTOH UNTUK PRODUCTION: Gunakan Password Hash
-- ================================================================

-- Generate hash di terminal:
-- php -r "echo password_hash('password123', PASSWORD_BCRYPT) . PHP_EOL;"

-- Kemudian update dengan hash:
-- UPDATE instruktur 
-- SET password = '$2y$10$xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx'
-- WHERE id = 1;

-- ================================================================
-- TEST LOGIN
-- ================================================================
-- Setelah update, test login di: /login
-- 
-- Gunakan:
-- Username: (username yang sudah di-set, misal: instruktur1)
-- Password: password123
--
-- Jika berhasil, akan redirect ke: /instruktur/dashboard
-- ================================================================

-- ================================================================
-- TIPS: Membuat username yang bagus
-- ================================================================

-- Format 1: Nama depan (lowercase)
-- Contoh: Budi Santoso → budi

-- Format 2: Nama + angka
-- Contoh: Budi Santoso → budi01

-- Format 3: Dari email
-- Contoh: budi.santoso@email.com → budi.santoso

-- PENTING: Username harus UNIQUE!
-- ================================================================

-- ================================================================
-- JIKA ADA ERROR: Duplicate entry for 'username'
-- ================================================================
-- Artinya username sudah dipakai oleh instruktur lain
-- Solusi: Gunakan username yang berbeda

-- Cek username yang sudah dipakai:
SELECT username, COUNT(*) as jumlah
FROM instruktur 
WHERE username IS NOT NULL
GROUP BY username
HAVING jumlah > 1;

-- ================================================================
-- ROLLBACK (jika ada kesalahan)
-- ================================================================
-- Jika ingin reset username & password:
-- UPDATE instruktur SET username = NULL, password = NULL;
-- ================================================================
