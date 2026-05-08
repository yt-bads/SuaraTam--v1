<?php 
// Mengaktifkan session php
session_start();
 
// Menghubungkan dengan koneksi
include 'config/database.php';
 
// Menangkap data yang dikirim dari form
$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = md5($_POST['password']); 
 
// Menyeleksi data user dengan username dan password yang sesuai
$data = mysqli_query($koneksi,"SELECT * FROM users WHERE username='$username' AND password='$password'");
 
// Menghitung jumlah data yang ditemukan
$cek = mysqli_num_rows($data);
 
if($cek > 0){
    $row = mysqli_fetch_assoc($data);

    // Menyimpan data user dalam session
    $_SESSION['id_user'] = $row['id_user'];
    $_SESSION['username'] = $username;
    $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
    $_SESSION['status'] = "login";
    $_SESSION['role'] = $row['role'];

    // Set Alert Selamat Datang (Opsional, akan muncul di dashboard nanti)
    $_SESSION['alert'] = [
        'type' => 'success',
        'title' => 'Login Berhasil!',
        'message' => 'Selamat datang kembali, ' . $row['nama_lengkap']
    ];

    // Cek Level User
    if($row['role'] == "admin"){
        header("location:admin/index.php");
    }else if($row['role'] == "owner"){
        header("location:owner/index.php");
    }else{
        // Role tidak dikenal
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Akses Ditolak',
            'message' => 'Role pengguna tidak dikenali.'
        ];
        header("location:login.php");
    }
}else{
    // Jika login gagal -> Set Session Alert Error
    $_SESSION['alert'] = [
        'type' => 'error',
        'title' => 'Login Gagal',
        'message' => 'Username atau Password salah!'
    ];
    header("location:login.php");
}
?>