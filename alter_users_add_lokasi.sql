-- Pilih database (sesuaikan dengan nama database Anda)
-- Uncomment dan ganti nama database sesuai dengan database Anda
-- USE nama_database_anda;

-- Tambahkan kolom lokasi ke tabel users
ALTER TABLE `users` 
ADD COLUMN `lokasi` VARCHAR(50) NULL DEFAULT NULL AFTER `level`;

-- Update data yang sudah ada (jika perlu)
-- Contoh: UPDATE users SET lokasi = 'palembang' WHERE level = 'admin_cabang' AND id = 1;

-- Update level yang ada menjadi format baru
-- Jika ada admin lama, bisa diubah menjadi admin_pusat
UPDATE `users` SET `level` = 'admin_pusat' WHERE `level` = 'admin';

-- Buat index untuk lokasi untuk optimasi query
CREATE INDEX idx_lokasi ON users(lokasi);
CREATE INDEX idx_level_lokasi ON users(level, lokasi);
