-- ================================================================
-- UPDATE STRUKTUR DATABASE UNTUK SISTEM LOKASI & AUTO-ASSIGN INSTRUKTUR
-- ================================================================

-- 1. Tambahkan kolom lokasi ke tabel pendaftaran
ALTER TABLE `pendaftaran` 
ADD COLUMN `lokasi` VARCHAR(50) NULL DEFAULT NULL AFTER `alamat`;

-- 2. Tambahkan kolom lokasi ke tabel peserta
ALTER TABLE `peserta` 
ADD COLUMN `lokasi` VARCHAR(50) NULL DEFAULT NULL AFTER `alamat`;

-- 3. Tambahkan kolom instruktur_id ke tabel kelas_peserta untuk relasi dengan instruktur
ALTER TABLE `kelas_peserta` 
ADD COLUMN `instruktur_id` INT(11) NULL DEFAULT NULL AFTER `jadwal_id`,
ADD INDEX `idx_instruktur` (`instruktur_id`);

-- 4. Tambahkan foreign key untuk instruktur_id
-- ALTER TABLE `kelas_peserta` 
-- ADD CONSTRAINT `fk_kelas_instruktur` FOREIGN KEY (`instruktur_id`) REFERENCES `instruktur` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

-- 5. Buat index untuk optimasi query berdasarkan lokasi
CREATE INDEX idx_pendaftaran_lokasi ON pendaftaran(lokasi);
CREATE INDEX idx_peserta_lokasi ON peserta(lokasi);
CREATE INDEX idx_instruktur_lokasi ON instruktur(lokasi_pelatihan);

-- ================================================================
-- STORED PROCEDURE: Auto Assign Head Coach berdasarkan Lokasi
-- ================================================================
DELIMITER //

DROP PROCEDURE IF EXISTS sp_assign_head_coach//

CREATE PROCEDURE sp_assign_head_coach(
    IN p_peserta_id INT,
    IN p_lokasi VARCHAR(50),
    OUT p_instruktur_id INT
)
BEGIN
    -- Cari head coach (instruktur utama) berdasarkan lokasi
    -- Prioritas: username yang mengandung 'head_coach' dan status aktif
    SELECT id INTO p_instruktur_id
    FROM instruktur
    WHERE lokasi_pelatihan = p_lokasi
    AND status = 'aktif'
    AND (username LIKE '%head_coach%' OR spesialisasi LIKE '%Head Coach%')
    ORDER BY created_at ASC
    LIMIT 1;
    
    -- Jika tidak ada head coach, ambil instruktur pertama yang aktif di lokasi tersebut
    IF p_instruktur_id IS NULL THEN
        SELECT id INTO p_instruktur_id
        FROM instruktur
        WHERE lokasi_pelatihan = p_lokasi
        AND status = 'aktif'
        ORDER BY created_at ASC
        LIMIT 1;
    END IF;
END//

DELIMITER ;

-- ================================================================
-- FUNCTION: Get Instruktur by Lokasi
-- ================================================================
DELIMITER //

DROP FUNCTION IF EXISTS fn_get_instruktur_by_lokasi//

CREATE FUNCTION fn_get_instruktur_by_lokasi(p_lokasi VARCHAR(50))
RETURNS INT
DETERMINISTIC
BEGIN
    DECLARE v_instruktur_id INT;
    
    SELECT id INTO v_instruktur_id
    FROM instruktur
    WHERE lokasi_pelatihan = p_lokasi
    AND status = 'aktif'
    AND (username LIKE '%head_coach%' OR spesialisasi LIKE '%Head Coach%')
    ORDER BY created_at ASC
    LIMIT 1;
    
    IF v_instruktur_id IS NULL THEN
        SELECT id INTO v_instruktur_id
        FROM instruktur
        WHERE lokasi_pelatihan = p_lokasi
        AND status = 'aktif'
        ORDER BY created_at ASC
        LIMIT 1;
    END IF;
    
    RETURN v_instruktur_id;
END//

DELIMITER ;

-- ================================================================
-- VIEW: Untuk melihat peserta dengan instruktur mereka
-- ================================================================
CREATE OR REPLACE VIEW view_peserta_instruktur AS
SELECT 
    p.id as peserta_id,
    p.nama_lengkap as peserta_nama,
    p.email as peserta_email,
    p.lokasi as peserta_lokasi,
    i.id as instruktur_id,
    i.nama_lengkap as instruktur_nama,
    i.username as instruktur_username,
    i.lokasi_pelatihan as instruktur_lokasi,
    kp.jadwal_id,
    kp.tanggal_bergabung,
    kp.status as status_kelas
FROM peserta p
LEFT JOIN kelas_peserta kp ON p.id = kp.peserta_id
LEFT JOIN instruktur i ON kp.instruktur_id = i.id
WHERE p.status = 'aktif';

-- ================================================================
-- VERIFIKASI
-- ================================================================
SELECT 'Update struktur database berhasil!' as message;

-- Cek kolom yang ditambahkan
SHOW COLUMNS FROM pendaftaran LIKE 'lokasi';
SHOW COLUMNS FROM peserta LIKE 'lokasi';
SHOW COLUMNS FROM kelas_peserta LIKE 'instruktur_id';

-- Cek stored procedure dan function
SHOW PROCEDURE STATUS WHERE Db = DATABASE() AND Name = 'sp_assign_head_coach';
SHOW FUNCTION STATUS WHERE Db = DATABASE() AND Name = 'fn_get_instruktur_by_lokasi';
