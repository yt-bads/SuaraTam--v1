<?php
session_start();
// Cek Login & Role
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != "admin"){
    // Set alert session untuk login page
    $_SESSION['alert'] = ['type' => 'error', 'title' => 'Akses Ditolak', 'message' => 'Silakan login sebagai Admin.'];
    header("location:../login.php");
    exit();
}

include '../config/database.php';

// Statistik Data
$tgl_ini = date('Y-m-d');
$responden_hari_ini = count(query("SELECT * FROM respondents WHERE tanggal_kunjung = '$tgl_ini'"));
$total_responden = count(query("SELECT * FROM respondents"));
$total_atribut = count(query("SELECT * FROM attributes"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SuaraTamū</title>
    
    <!-- Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { font-family: 'Poppins', sans-serif; }
        .sidebar-active { 
            background: linear-gradient(90deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%); 
            border-left: 4px solid #f97316; 
            color: #f97316;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <div class="flex min-h-screen">
        
        <!-- SIDEBAR MODERN -->
        <aside class="w-64 bg-slate-900 text-white fixed h-full shadow-2xl z-50 hidden md:block">
            <div class="p-8 flex items-center gap-2">
                <!-- <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-orange-500/30"><i class="fas fa-utensils text-white"></i></div> -->
                <img src="../assets/img/Logo MTM Steak.png" alt="logo" style="width: 3.4rem;">
                <div><h1 class="text-xl font-bold tracking-wide">SuaraTamū</h1><p class="text-[10px] text-slate-400 uppercase tracking-wider">Admin Panel</p></div>
            </div>
            
            <nav class="mt-6 space-y-2 px-4">
                <a href="index.php" class="flex items-center px-4 py-3 text-sm font-medium sidebar-active rounded-r-xl transition-all">
                    <i class="fas fa-th-large w-5 mr-3"></i> Dashboard
                </a>
                <a href="atribut.php" class="flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition-all">
                    <i class="fas fa-list-ul w-5 mr-3"></i> Kelola Atribut
                </a>
                
                <div class="pt-8 mt-8 border-t border-slate-800">
                    <p class="px-4 text-[10px] uppercase text-slate-500 font-bold mb-2">Akun</p>
                    <!-- Tombol Logout dengan ID -->
                    <a href="#" id="logoutBtn" class="flex items-center px-4 py-3 text-sm font-medium text-red-400 hover:text-red-300 hover:bg-slate-800 rounded-xl transition-all">
                        <i class="fas fa-sign-out-alt w-5 mr-3"></i> Logout
                    </a>
                </div>
            </nav>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 md:ml-64 p-8">
            <!-- Header Mobile -->
            <div class="md:hidden flex justify-between items-center mb-8">
                <h1 class="text-xl font-bold text-slate-800">SuaraTamū</h1>
                <button class="text-slate-600"><i class="fas fa-bars fa-lg"></i></button>
            </div>

            <!-- Welcome Header -->
            <header class="flex justify-between items-end mb-10">
                <div>
                    <h2 class="text-3xl font-bold text-slate-800">Halo, <?= $_SESSION['nama_lengkap'] ?? 'Admin'; ?>! 👋</h2>
                    <p class="text-slate-500 mt-1">Selamat datang kembali di panel administrasi.</p>
                </div>
                <div class="hidden md:block text-right">
                    <p class="text-sm font-medium text-slate-500"><?= date('l, d F Y'); ?></p>
                </div>
            </header>

            <!-- STATS CARDS GRID -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                
                <!-- Card 1: Responden Hari Ini -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-xl transition-all duration-300 group relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-orange-50 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-4">
                            <div class="p-3 bg-orange-100 rounded-xl text-orange-600">
                                <i class="fas fa-user-clock text-xl"></i>
                            </div>
                            <span class="bg-green-100 text-green-700 text-[10px] font-bold px-2 py-1 rounded-full flex items-center gap-1">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span> Live
                            </span>
                        </div>
                        <h3 class="text-3xl font-bold text-slate-800 mb-1"><?= $responden_hari_ini; ?></h3>
                        <p class="text-sm text-slate-500">Responden Hari Ini</p>
                    </div>
                </div>

                <!-- Card 2: Total Responden -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-xl transition-all duration-300 group relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-blue-50 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-4">
                            <div class="p-3 bg-blue-100 rounded-xl text-blue-600">
                                <i class="fas fa-database text-xl"></i>
                            </div>
                        </div>
                        <h3 class="text-3xl font-bold text-slate-800 mb-1"><?= $total_responden; ?></h3>
                        <p class="text-sm text-slate-500">Total Data Masuk</p>
                    </div>
                </div>

                <!-- Card 3: Atribut -->
                <a href="atribut.php" class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-xl transition-all duration-300 group relative overflow-hidden block">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-purple-50 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-4">
                            <div class="p-3 bg-purple-100 rounded-xl text-purple-600">
                                <i class="fas fa-list-check text-xl"></i>
                            </div>
                            <i class="fas fa-arrow-right text-slate-300 group-hover:text-purple-500 transition-colors"></i>
                        </div>
                        <h3 class="text-3xl font-bold text-slate-800 mb-1"><?= $total_atribut; ?></h3>
                        <p class="text-sm text-slate-500">Atribut Kuesioner</p>
                    </div>
                </a>
            </div>

            <!-- Quick Action / Info -->
            <div class="bg-gradient-to-r from-slate-800 to-slate-900 rounded-3xl p-8 text-white shadow-2xl relative overflow-hidden">
                <i class="fas fa-rocket absolute -right-6 -bottom-6 text-9xl text-white opacity-5 rotate-12"></i>
                <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-6">
                    <div>
                        <h4 class="text-xl font-bold mb-2">Kelola Kuesioner dengan Mudah 🚀</h4>
                        <p class="text-slate-400 text-sm max-w-md">Anda dapat menambah, mengubah, atau menghapus pertanyaan kuesioner kapan saja melalui menu Kelola Atribut.</p>
                    </div>
                    <a href="atribut.php" class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-6 rounded-xl shadow-lg shadow-orange-500/30 transition-transform transform hover:scale-105 flex items-center gap-2">
                        <span>Mulai Kelola</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

        </main>
    </div>

    <!-- SCRIPT SWEETALERT LOGOUT & SESSION -->
    <script>
        // Konfirmasi Logout
        document.getElementById('logoutBtn').addEventListener('click', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Keluar',
                text: "Anda yakin ingin mengakhiri sesi admin?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#f97316', // Orange
                cancelButtonColor: '#94a3b8', // Slate
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = "../logout.php";
                }
            })
        });

        // Menampilkan Session Alert (Login Berhasil, dll)
        <?php if(isset($_SESSION['alert'])): ?>
            Swal.fire({
                title: '<?= $_SESSION['alert']['title']; ?>',
                text: '<?= $_SESSION['alert']['message']; ?>',
                icon: '<?= $_SESSION['alert']['type']; ?>',
                confirmButtonColor: '#f97316',
                confirmButtonText: 'Oke'
            });
            <?php unset($_SESSION['alert']); ?>
        <?php endif; ?>
    </script>

</body>
</html>