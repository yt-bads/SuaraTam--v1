<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != "owner"){
    header("location:../login.php"); exit();
}
include '../config/database.php';

// --- LOGIKA RINGKASAN DATA ---
// 1. Data Responden
$total_responden = count(query("SELECT * FROM respondents"));
$tgl_ini = date('Y-m-d');
$responden_hari_ini = count(query("SELECT * FROM respondents WHERE tanggal_kunjung = '$tgl_ini'"));
$ada_spam = ($responden_hari_ini > 100); 

// 2. Hitung Sekilas CSI
$data_analisis = query("SELECT AVG(ans.skor_kinerja) as avg_k, AVG(ans.skor_harapan) as avg_h FROM attributes a LEFT JOIN answers ans ON a.code = ans.attribute_code GROUP BY a.code");
$total_mis = 0; $total_ws = 0;
foreach($data_analisis as $d) $total_mis += $d['avg_h'];
foreach($data_analisis as $row) {
    $mss = $row['avg_k'] ?: 0; $mis = $row['avg_h'] ?: 0;
    $wf = ($total_mis > 0) ? ($mis / $total_mis) * 100 : 0;
    $total_ws += ($wf * $mss);
}
$csi_value = $total_ws / 5;
$csi_final = number_format($csi_value, 2);

// Warna Predikat
if($csi_value >= 81) { $predikat="Sangat Puas"; $bg_csi="bg-green-100 text-green-700"; }
elseif($csi_value >= 66) { $predikat="Puas"; $bg_csi="bg-emerald-100 text-emerald-700"; }
else { $predikat="Perlu Perbaikan"; $bg_csi="bg-yellow-100 text-yellow-700"; }

// 3. Waktu Laporan
$tanggal_sekarang = date('d');
$bulan_sekarang = date('F Y');
$is_waktunya_laporan = ($tanggal_sekarang >= 20 && $tanggal_sekarang <= 28);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Beranda Owner - SuaraTamū</title>
    <!-- Font Poppins & Tailwind -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { font-family: 'Poppins', sans-serif; }
        .sidebar-active { 
            background: linear-gradient(90deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%); 
            border-left: 4px solid #F97316; 
            color: #F97316;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <div class="flex min-h-screen">
        
        <!-- SIDEBAR -->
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
                <a href="index.php" class="flex items-center px-4 py-3 text-sm font-medium sidebar-active rounded-r-xl transition-all">
                    <i class="fas fa-home w-5 mr-3"></i> Beranda
                </a>
                <a href="analisis.php" class="flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition-all">
                    <i class="fas fa-chart-line w-5 mr-3"></i> Analisis CSI & IPA
                </a>
                <a href="responden.php" class="flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition-all">
                    <i class="fas fa-users w-5 mr-3"></i> Data Responden
                </a>
                <a href="laporan.php" class="flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition-all">
                    <i class="fas fa-print w-5 mr-3"></i> Laporan
                </a>
                <a href="pengaturan.php" class="flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition-all">
                    <i class="fas fa-cog w-5 mr-3"></i> Pengaturan
                </a>
                
                <div class="pt-8 mt-8 border-t border-slate-800">
                    <p class="px-4 text-[10px] uppercase text-slate-500 font-bold mb-2">Akun</p>
                    <a href="#" id="logoutBtn" class="flex items-center px-4 py-3 text-sm font-medium text-red-400 hover:text-red-300 hover:bg-slate-800 rounded-xl transition-all">
                        <i class="fas fa-sign-out-alt w-5 mr-3"></i> Logout
                    </a>
                </div>
            </nav>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 md:ml-64 p-8">
            
            <!-- Header -->
            <header class="flex justify-between items-end mb-10">
                <div>
                    <h2 class="text-3xl font-bold text-slate-800">Selamat Datang, Owner! 👋</h2>
                    <p class="text-slate-500 mt-1">Ringkasan performa MTM Steak hari ini.</p>
                </div>
                <div class="hidden md:block text-right">
                    <p class="text-sm font-medium text-slate-500"><?= date('l, d F Y'); ?></p>
                </div>
            </header>

            <!-- CARD GRID -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <!-- Card 1: CSI -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-xl transition-all duration-300 group">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-3 bg-blue-100 rounded-xl text-blue-600">
                            <i class="fas fa-chart-pie text-xl"></i>
                        </div>
                        <span class="<?= $bg_csi; ?> px-3 py-1 rounded-full text-xs font-bold uppercase"><?= $predikat; ?></span>
                    </div>
                    <p class="text-xs text-slate-400 font-bold uppercase">Customer Satisfaction Index</p>
                    <h3 class="text-4xl font-bold text-slate-800 mt-1 mb-4"><?= $csi_final; ?>%</h3>
                    <a href="analisis.php" class="text-sm font-bold text-blue-600 hover:text-blue-800 flex items-center gap-2">
                        Lihat Detail Grafik <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Card 2: Responden -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-xl transition-all duration-300 group">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-3 bg-orange-100 rounded-xl text-orange-600">
                            <i class="fas fa-users text-xl"></i>
                        </div>
                        <?php if($ada_spam): ?>
                            <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-xs font-bold animate-pulse">⚠️ Cek Spam</span>
                        <?php else: ?>
                            <span class="bg-slate-100 text-slate-500 px-3 py-1 rounded-full text-xs font-bold">Normal</span>
                        <?php endif; ?>
                    </div>
                    <div class="flex justify-between items-end mb-4">
                        <div>
                            <p class="text-xs text-slate-400 font-bold uppercase">Total Responden</p>
                            <h3 class="text-4xl font-bold text-slate-800 mt-1"><?= $total_responden; ?></h3>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-slate-400">Hari Ini</p>
                            <span class="text-lg font-bold text-orange-600">+<?= $responden_hari_ini; ?></span>
                        </div>
                    </div>
                    <a href="responden.php" class="text-sm font-bold text-orange-600 hover:text-orange-800 flex items-center gap-2">
                        Kelola Data <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Card 3: Laporan -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-xl transition-all duration-300 group">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-3 bg-purple-100 rounded-xl text-purple-600">
                            <i class="fas fa-file-invoice text-xl"></i>
                        </div>
                        <?php if($is_waktunya_laporan): ?>
                            <span class="bg-purple-100 text-purple-600 px-3 py-1 rounded-full text-xs font-bold animate-pulse">Waktunya Cetak!</span>
                        <?php endif; ?>
                    </div>
                    <p class="text-xs text-slate-400 font-bold uppercase">Laporan Bulanan</p>
                    <h3 class="text-xl font-bold text-slate-800 mt-1 mb-1"><?= $bulan_sekarang; ?></h3>
                    <p class="text-xs text-slate-400 mb-6">Jadwal Cetak: Tgl 20-28</p>
                    <a href="laporan.php" class="text-sm font-bold text-purple-600 hover:text-purple-800 flex items-center gap-2">
                        Halaman Laporan <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

            </div>
        </main>
    </div>

    <!-- SCRIPT LOGOUT & ALERT -->
    <script>
        // Logout Confirmation
        document.getElementById('logoutBtn').addEventListener('click', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Keluar',
                text: "Anda yakin ingin mengakhiri sesi ini?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#F97316', // Orange
                cancelButtonColor: '#94A3B8', // Slate
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = "../logout.php";
                }
            })
        });

        // Welcome Alert (Session)
        <?php if(isset($_SESSION['alert'])): ?>
            Swal.fire({
                title: '<?= $_SESSION['alert']['title']; ?>',
                text: '<?= $_SESSION['alert']['message']; ?>',
                icon: '<?= $_SESSION['alert']['type']; ?>',
                confirmButtonColor: '#F97316'
            });
            <?php unset($_SESSION['alert']); ?>
        <?php endif; ?>
    </script>
</body>
</html>