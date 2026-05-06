<?php
// Script untuk reset password peserta
// Jalankan dengan: php reset_password_peserta.php

// Password baru yang akan di-hash
$newPassword = '123456';

// Generate hash
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

echo "Password baru: 123456\n";
echo "Hash: $hashedPassword\n\n";

// Verifikasi hash
if (password_verify('123456', $hashedPassword)) {
    echo "✓ Verifikasi berhasil - password 123456 cocok dengan hash\n\n";
} else {
    echo "✗ Verifikasi gagal\n\n";
}

echo "SQL Query untuk update:\n";
echo "UPDATE peserta SET password = '$hashedPassword' WHERE email = 'binarykidhostinger@gmail.com';\n";
