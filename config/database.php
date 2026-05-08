<?php
// Atur zona waktu Indonesia Barat
date_default_timezone_set('Asia/Jakarta');

$server = "localhost";
$username = "root";
$password = "";
$database = "db_suaratamu";

$koneksi = mysqli_connect($server, $username, $password, $database);

if (mysqli_connect_errno()) {
    echo "Koneksi database gagal: " . mysqli_connect_error();
    exit();
}

// Fungsi Bantuan untuk mempersingkat Query SELECT
function query($query) {
    global $koneksi;
    $result = mysqli_query($koneksi, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi URL Dasar (Opsional, agar link tidak putus)
function base_url($path = '') {
    // Sesuaikan dengan nama folder di htdocs kamu
    $root = "http://localhost/suaratamu"; 
    return $root . "/" . $path;
}
?>