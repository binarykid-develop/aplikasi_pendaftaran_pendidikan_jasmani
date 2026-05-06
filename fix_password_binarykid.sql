-- Reset password untuk peserta binarykidhostinger@gmail.com
-- Password default: 123456

UPDATE peserta 
SET password = '$2y$10$JZ4FWR9XS9d4AjF7OEJqg.cLcTUI.WYY5goEmqBa5Nk9fyodD.JRy' 
WHERE email = 'binarykidhostinger@gmail.com';

-- Verifikasi update
SELECT id, username, email, nama_lengkap, status, 
       CASE 
           WHEN password = '$2y$10$JZ4FWR9XS9d4AjF7OEJqg.cLcTUI.WYY5goEmqBa5Nk9fyodD.JRy' 
           THEN 'Password berhasil diupdate (123456)' 
           ELSE 'Password belum terupdate' 
       END as status_password
FROM peserta 
WHERE email = 'binarykidhostinger@gmail.com';
