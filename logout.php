<?php 
session_start();

// Menghapus semua session
session_destroy();

// Mulai sesi baru HANYA untuk menyimpan pesan logout
session_start();
$_SESSION['alert'] = [
    'type' => 'success',
    'title' => 'Berhasil Keluar',
    'message' => 'Anda telah logout dari sistem.'
];

// Mengalihkan halaman
header("location:login.php");
?>