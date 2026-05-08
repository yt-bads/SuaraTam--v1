<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != "owner"){ header("location:../login.php"); }
include '../config/database.php';

// Logic Hitung (Sama)
$data = query("SELECT a.code, a.question_text, AVG(ans.skor_kinerja) as k, AVG(ans.skor_harapan) as h FROM attributes a LEFT JOIN answers ans ON a.code = ans.attribute_code GROUP BY a.code ORDER BY a.code ASC");
$t_mis = 0; foreach($data as $d) $t_mis += $d['h'];
$t_ws = 0; $res = [];
foreach($data as $r){
    $wf = ($t_mis>0) ? ($r['h']/$t_mis)*100 : 0;
    $ws = $wf * $r['k'];
    $t_ws += $ws;
    $res[] = ['code'=>$r['code'], 'text'=>$r['question_text'], 'k'=>$r['k'], 'h'=>$r['h'], 'ws'=>$ws];
}
$csi = $t_ws/5;
$jml_res = count(query("SELECT * FROM respondents"));
$tgl = date('d F Y');

// Logic Export Word
$is_export = isset($_GET['export']) && $_GET['export'] == 'word';
if($is_export){
    header("Content-type: application/vnd.ms-word");
    header("Content-Disposition: attachment;Filename=Laporan_CSI_MTM.doc");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Laporan CSI - MTM Steak</title>
    <?php if(!$is_export): ?>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <style>
            body { font-family: 'Poppins', sans-serif; }
            @media print { .no-print { display: none; } body { background: white; } .shadow-lg { box-shadow: none; } }
            .sidebar-active { background: linear-gradient(90deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%); border-left: 4px solid #F97316; }
        </style>
    <?php else: ?>
        <style>
            body{font-family:'Times New Roman',serif;} table{width:100%;border-collapse:collapse;border:1px solid #000;margin-top:10px} th,td{border:1px solid #000;padding:5px} th{background:#f0f0f0} .text-center{text-align:center} .font-bold{font-weight:bold} .uppercase{text-transform:uppercase}
        </style>
    <?php endif; ?>
</head>
<body class="<?= !$is_export ? 'bg-slate-50 text-slate-800' : '' ?>">

    <?php if(!$is_export): ?>
    <div class="flex min-h-screen no-print">
        <!-- SIDEBAR (Sama) -->
        <aside class="w-64 bg-slate-900 text-white fixed h-full shadow-2xl z-50 hidden md:block">
            <div class="p-8 flex items-center gap-2">
                <!-- <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-orange-500/30">
                    <i class="fas fa-chart-pie text-white"></i>
                </div> -->
                <img src="../assets/img/Logo MTM Steak.png" alt="logo" style="width: 3.4rem;">
                <div>
                    <h1 class="text-xl font-bold tracking-wide">SuaraTamū</h1>
                    <p class="text-[10px] text-slate-400 uppercase tracking-wider">Owner Panel</p>
                </div>
            </div>
            
            <nav class="mt-6 space-y-2 px-4">
                <a href="index.php" class="flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition-all"><i class="fas fa-home w-5 mr-3"></i> Beranda</a>
                <a href="analisis.php" class="flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition-all"><i class="fas fa-chart-line w-5 mr-3"></i> Analisis CSI & IPA</a>
                <a href="responden.php" class="flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition-all"><i class="fas fa-users w-5 mr-3"></i> Data Responden</a>
                <a href="laporan.php" class="flex items-center px-4 py-3 text-sm font-medium sidebar-active rounded-r-xl transition-all"><i class="fas fa-print w-5 mr-3"></i> Laporan</a>
                <a href="pengaturan.php" class="flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition-all"><i class="fas fa-cog w-5 mr-3"></i> Pengaturan</a>
                <div class="pt-8 mt-8 border-t border-slate-800">
                    <p class="px-4 text-[10px] uppercase text-slate-500 font-bold mb-2">Akun</p>
                    <a href="#" id="logoutBtn" class="flex items-center px-4 py-3 text-sm font-medium text-red-400 hover:text-red-300 hover:bg-slate-800 rounded-xl transition-all"><i class="fas fa-sign-out-alt w-5 mr-3"></i> Logout</a>
                </div>
            </nav>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 md:ml-64 p-8">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">Cetak Laporan</h2>
                    <p class="text-sm text-slate-500">Unduh laporan dalam format PDF atau Word.</p>
                </div>
                <div class="flex gap-3">
                    <a href="laporan.php?export=word" class="bg-green-600 text-white px-5 py-2.5 rounded-xl font-bold hover:bg-green-700 shadow-lg shadow-green-200 flex items-center gap-2 transform transition hover:scale-105">
                        <i class="fas fa-file-word"></i> Export Word
                    </a>
                    <button onclick="window.print()" class="bg-blue-600 text-white px-5 py-2.5 rounded-xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 flex items-center gap-2 transform transition hover:scale-105">
                        <i class="fas fa-print"></i> Cetak PDF
                    </button>
                </div>
            </div>

            <!-- PREVIEW KERTAS -->
            <div class="max-w-4xl mx-auto bg-white p-12 shadow-2xl border border-slate-100 rounded-sm">
    <?php endif; ?>

        <!-- KONTEN LAPORAN (Sama untuk Web & Word) -->
        <div style="text-align:center; border-bottom:3px double #000; padding-bottom:10px; margin-bottom:30px;">
            <h1 style="font-size:24pt; font-weight:bold; margin:0;">MTM STEAK</h1>
            <p style="margin:5px 0;">Jl. KH Abdul Fatah Hasan No.11, Kota Serang, Banten</p>
            <p style="margin:0; font-weight:bold;">Laporan Analisis Kepuasan Pelanggan (Metode CSI)</p>
        </div>

        <div style="display:flex; justify-content:space-between; margin-bottom:20px;">
            <div>
                <p><strong>Periode:</strong> Semua Data</p>
                <p><strong>Total Responden:</strong> <?= $jml_res ?> Orang</p>
            </div>
            <div style="text-align:right;">
                <p><strong>Tanggal:</strong> <?= $tgl ?></p>
                <p><strong>Pencetak:</strong> Owner</p>
            </div>
        </div>

        <div style="border:2px solid #000; padding:15px; margin-bottom:30px; background:#f9f9f9;">
            <h3 style="margin:0 0 10px 0;">Hasil Akhir Customer Satisfaction Index (CSI)</h3>
            <p style="font-size:20pt; font-weight:bold; margin:0;"><?= number_format($csi, 2) ?>%</p>
            <p style="margin:5px 0 0 0;">Predikat: <strong>
                <?php 
                if ($csi >= 81) echo "SANGAT PUAS";
                elseif ($csi >= 66) echo "PUAS";
                elseif ($csi >= 51) echo "CUKUP PUAS";
                elseif ($csi >= 35) echo "KURANG PUAS";
                else echo "TIDAK PUAS";
                ?>
            </strong></p>
        </div>

        <h3 style="margin-bottom:10px;">Rincian Atribut</h3>
        <table class="<?= !$is_export ? 'w-full text-sm border-collapse border border-slate-300' : '' ?>">
            <thead>
                <tr style="background:#f0f0f0;">
                    <th>Kode</th>
                    <th>Indikator</th>
                    <th>Kinerja (X)</th>
                    <th>Harapan (Y)</th>
                    <th>Skor (WS)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($res as $r): ?>
                <tr>
                    <td class="text-center"><b><?= $r['code'] ?></b></td>
                    <td><?= $r['text'] ?></td>
                    <td class="text-center"><?= number_format($r['k'], 2) ?></td>
                    <td class="text-center"><?= number_format($r['h'], 2) ?></td>
                    <td class="text-center"><?= number_format($r['ws'], 3) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="margin-top:50px; text-align:right;">
            <div style="display:inline-block; text-align:center; width:200px;">
                <p style="margin-bottom:80px;">Mengetahui,<br>Pemilik MTM Steak</p>
                <p style="border-top:1px solid #000; font-weight:bold;">Bapak Lana</p>
            </div>
        </div>

    <?php if(!$is_export): ?>
            </div>
        </main>
    </div>
    
    <script>
        document.getElementById('logoutBtn').addEventListener('click', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Keluar?', text: "Akhiri sesi owner?", icon: 'question',
                showCancelButton: true, confirmButtonColor: '#F97316', cancelButtonColor: '#94A3B8', confirmButtonText: 'Ya', cancelButtonText: 'Batal'
            }).then((r) => { if(r.isConfirmed) window.location = "../logout.php"; })
        });
    </script>
    </body>
    </html>
    <?php endif; ?>