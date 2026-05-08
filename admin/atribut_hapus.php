<?php
session_start();
if($_SESSION['status']!="login" || $_SESSION['role']!="admin"){ header("location:../login.php"); }
include '../config/database.php';

if(isset($_GET['code'])){
    $code = $_GET['code'];
    
    // Hapus data (Answers yang terkait akan terhapus jika di database diset ON DELETE CASCADE, 
    // jika tidak, sebaiknya hapus manual answers dulu atau biarkan error constraint muncul)
    // Sesuai SQL kita sebelumnya (ON DELETE CASCADE belum diset di attributes->answers,
    // mari kita hapus answers terkait dulu untuk amannya)
    
    $query1 = "DELETE FROM answers WHERE attribute_code='$code'";
    mysqli_query($koneksi, $query1);

    $query2 = "DELETE FROM attributes WHERE code='$code'";
    
    if(mysqli_query($koneksi, $query2)){
        echo "<script>alert('Atribut berhasil dihapus.'); window.location='atribut.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus! Masih ada data jawaban terkait.'); window.location='atribut.php';</script>";
    }
}
?>