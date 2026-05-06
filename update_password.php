<?php
// Script untuk update password peserta binarykidhostinger@gmail.com
$db = mysqli_connect('localhost', 'root', '', 'app_pendidikan_jasmani');

if (!$db) {
    die("✗ Koneksi database gagal: " . mysqli_connect_error() . "\n");
}

$hash = '$2y$10$JZ4FWR9XS9d4AjF7OEJqg.cLcTUI.WYY5goEmqBa5Nk9fyodD.JRy';
$email = 'binarykidhostinger@gmail.com';

$query = "UPDATE peserta SET password = '$hash' WHERE email = '$email'";
$result = mysqli_query($db, $query);

if ($result) {
    echo "✓ Password berhasil diupdate untuk $email\n";
    echo "  Password baru: 123456\n\n";
    
    // Ambil data peserta untuk verifikasi
    $verify = mysqli_query($db, "SELECT id, username, email, nama_lengkap FROM peserta WHERE email = '$email'");
    if ($row = mysqli_fetch_assoc($verify)) {
        echo "Data Peserta:\n";
        echo "  ID: {$row['id']}\n";
        echo "  Username: {$row['username']}\n";
        echo "  Nama: {$row['nama_lengkap']}\n";
        echo "  Email: {$row['email']}\n\n";
        echo "Login dengan:\n";
        echo "  Username/Email: {$row['username']} atau {$row['email']}\n";
        echo "  Password: 123456\n";
    }
} else {
    echo "✗ Gagal update password: " . mysqli_error($db) . "\n";
}

mysqli_close($db);

