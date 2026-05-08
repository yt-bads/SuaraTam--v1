<?php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // 1. Ambil Data Pelanggan
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $tgl = $_POST['tanggal'];
    $saran = mysqli_real_escape_string($koneksi, $_POST['saran']);

    // 2. Simpan ke Tabel Respondents
    $query_resp = "INSERT INTO respondents (nama_pelanggan, tanggal_kunjung, saran_masukan) VALUES ('$nama', '$tgl', '$saran')";
    
    if (mysqli_query($koneksi, $query_resp)) {
        // Ambil ID Respondent yang baru saja dibuat
        $id_respondent = mysqli_insert_id($koneksi);

        // 3. Simpan Jawaban (Looping Atribut)
        $atribut = query("SELECT code FROM attributes");
        
        foreach ($atribut as $row) {
            $code = $row['code'];
            
            // Ambil input dari radio button
            // name di form tadi adalah kinerja_T1, harapan_T1, dst.
            $kinerja = $_POST['kinerja_' . $code];
            $harapan = $_POST['harapan_' . $code];

            $query_ans = "INSERT INTO answers (id_respondent, attribute_code, skor_kinerja, skor_harapan) 
                          VALUES ('$id_respondent', '$code', '$kinerja', '$harapan')";
            
            mysqli_query($koneksi, $query_ans);
        }

        // Redirect ke halaman selesai
        header("Location: selesai.php");
        exit();

    } else {
        echo "Error: " . $query_resp . "<br>" . mysqli_error($koneksi);
    }

} else {
    // Jika mencoba akses langsung tanpa submit form
    header("Location: kuesioner.php");
}
?>