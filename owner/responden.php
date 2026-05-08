<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != "owner"){
    header("location:../login.php"); exit();
}
include '../config/database.php';

// HAPUS DATA
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM answers WHERE id_respondent='$id'");
    mysqli_query($koneksi, "DELETE FROM respondents WHERE id_respondent='$id'");
    $_SESSION['alert'] = ['type'=>'success', 'title'=>'Terhapus', 'message'=>'Data responden berhasil dihapus.'];
    header("Location: responden.php"); exit();
}

// LOGIKA SORTING YANG DIPERBAIKI
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$order_sql = "ORDER BY created_at DESC"; // Default: Terbaru

// Variabel untuk link toggle dan icon
$link_tgl = 'date_asc'; 
$icon_tgl = 'fa-sort text-slate-300';

$link_nama = 'name_asc';
$icon_nama = 'fa-sort text-slate-300';

if($sort == 'date_asc'){
    $order_sql = "ORDER BY tanggal_kunjung ASC";
    $link_tgl = 'date_desc'; // Klik lagi jadi desc
    $icon_tgl = 'fa-sort-up text-orange-500';
}
elseif($sort == 'date_desc'){
    $order_sql = "ORDER BY tanggal_kunjung DESC";
    $link_tgl = 'date_asc'; // Klik lagi jadi asc
    $icon_tgl = 'fa-sort-down text-orange-500';
}
elseif($sort == 'name_asc'){
    $order_sql = "ORDER BY nama_pelanggan ASC";
    $link_nama = 'name_desc';
    $icon_nama = 'fa-sort-alpha-up text-orange-500';
}
elseif($sort == 'name_desc'){
    $order_sql = "ORDER BY nama_pelanggan DESC";
    $link_nama = 'name_asc';
    $icon_nama = 'fa-sort-alpha-down text-orange-500';
}

$data = query("SELECT * FROM respondents $order_sql");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Responden - Owner</title>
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
                <a href="index.php" class="flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition-all">
                    <i class="fas fa-home w-5 mr-3"></i> Beranda
                </a>
                <a href="analisis.php" class="flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition-all">
                    <i class="fas fa-chart-line w-5 mr-3"></i> Analisis CSI & IPA
                </a>
                <!-- Menu Aktif -->
                <a href="responden.php" class="flex items-center px-4 py-3 text-sm font-medium sidebar-active rounded-r-xl transition-all">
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
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">Data Responden</h2>
                    <p class="text-sm text-slate-500">Kelola data masukan pelanggan.</p>
                </div>
                <div class="flex gap-2 text-sm text-slate-500 bg-white px-4 py-2 rounded-lg border border-slate-200 shadow-sm">
                    <span class="font-bold">Total:</span> <span class="text-orange-600"><?= count($data); ?></span> Data
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-4 w-16">No</th>
                            
                            <!-- Header Tanggal (Clickable) -->
                            <th class="px-6 py-4 cursor-pointer hover:bg-slate-100 transition group" onclick="window.location='?sort=<?= $link_tgl; ?>'">
                                <div class="flex items-center gap-2">
                                    <span>Tanggal</span>
                                    <i class="fas <?= $icon_tgl; ?> text-xs transition-colors"></i>
                                </div>
                            </th>

                            <!-- Header Nama (Clickable) -->
                            <th class="px-6 py-4 cursor-pointer hover:bg-slate-100 transition group" onclick="window.location='?sort=<?= $link_nama; ?>'">
                                <div class="flex items-center gap-2">
                                    <span>Nama Pelanggan</span>
                                    <i class="fas <?= $icon_nama; ?> text-xs transition-colors"></i>
                                </div>
                            </th>

                            <th class="px-6 py-4">Saran</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php 
                        $no=1; 
                        if(empty($data)){ echo "<tr><td colspan='5' class='p-8 text-center text-slate-400'>Belum ada data.</td></tr>"; }
                        foreach($data as $r): 
                        ?>
                        <tr class="hover:bg-orange-50/30 transition">
                            <td class="px-6 py-4 text-slate-400 font-mono"><?= $no++ ?></td>
                            <td class="px-6 py-4"><span class="bg-slate-100 text-slate-600 px-3 py-1 rounded-full text-xs font-bold"><?= date('d M Y', strtotime($r['tanggal_kunjung'])) ?></span></td>
                            <td class="px-6 py-4 font-bold text-slate-700"><?= $r['nama_pelanggan'] ?></td>
                            <td class="px-6 py-4 text-slate-500 italic max-w-xs truncate"><?= $r['saran_masukan'] ?: '-' ?></td>
                            <td class="px-6 py-4 text-center">
                                <button onclick="hapus(<?= $r['id_respondent'] ?>)" class="w-8 h-8 rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition flex items-center justify-center mx-auto"><i class="fas fa-trash-alt text-xs"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script>
        function hapus(id){
            Swal.fire({
                title: 'Hapus Data?', text: "Data ini akan hilang permanen.", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#EF4444', cancelButtonColor: '#94A3B8', confirmButtonText: 'Ya, Hapus'
            }).then((r)=>{ if(r.isConfirmed) window.location="?hapus="+id; })
        }
        document.getElementById('logoutBtn').addEventListener('click', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Keluar?', text: "Akhiri sesi owner?", icon: 'question',
                showCancelButton: true, confirmButtonColor: '#F97316', cancelButtonColor: '#94A3B8', confirmButtonText: 'Ya', cancelButtonText: 'Batal'
            }).then((r) => { if(r.isConfirmed) window.location = "../logout.php"; })
        });
        <?php if(isset($_SESSION['alert'])): ?>
            Swal.fire({ icon: '<?= $_SESSION['alert']['type'] ?>', title: '<?= $_SESSION['alert']['title'] ?>', text: '<?= $_SESSION['alert']['message'] ?>', confirmButtonColor: '#F97316' });
            <?php unset($_SESSION['alert']); ?>
        <?php endif; ?>
    </script>
</body>
</html>