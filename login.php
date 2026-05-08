<?php 
session_start();
// Jika sudah login, langsung arahkan ke dashboard masing-masing
if(isset($_SESSION['status']) && $_SESSION['status'] == "login"){
    if($_SESSION['role'] == "admin"){
        header("location:admin/index.php");
    } else if($_SESSION['role'] == "owner"){
        header("location:owner/index.php");
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SuaraTamū</title>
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
        /* Animasi Background */
        .bg-pattern {
            background-color: #f8fafc;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ea580c' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="bg-pattern min-h-screen flex items-center justify-center p-4">

    <div class="max-w-4xl w-full bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row">
        
        <!-- Bagian Kiri: Ilustrasi / Branding -->
        <div class="md:w-1/2 bg-gradient-to-br from-orange-500 to-orange-700 p-10 text-white flex flex-col justify-center relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-full opacity-20">
                <i class="fas fa-utensils absolute -top-10 -left-10 text-9xl transform rotate-45"></i>
                <i class="fas fa-chart-pie absolute bottom-10 right-10 text-8xl"></i>
            </div>
            
            <div class="relative z-10">
                <h2 class="text-4xl font-bold mb-4">SuaraTamū</h2>
                <p class="text-orange-100 text-lg mb-8">Sistem Informasi Pengukuran Kepuasan Pelanggan (E-CRM)</p>
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center backdrop-blur-sm">
                            <i class="fas fa-check"></i>
                        </div>
                        <span>Metode CSI & IPA Terintegrasi</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center backdrop-blur-sm">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <span>Analisis Real-time</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bagian Kanan: Form Login -->
        <div class="md:w-1/2 p-10 md:p-14">
            <div class="text-center md:text-left mb-10">
                <h3 class="text-2xl font-bold text-slate-800">Selamat Datang Kembali!</h3>
                <p class="text-slate-500 text-sm mt-2">Silakan masuk untuk mengelola sistem.</p>
            </div>

            <form action="cek_login.php" method="POST" class="space-y-6">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2 ml-1">Username</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <i class="fas fa-user"></i>
                        </span>
                        <input type="text" name="username" required class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all" placeholder="Masukkan username">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2 ml-1">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" name="password" required class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all" placeholder="••••••••">
                    </div>
                </div>

                <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-3 rounded-xl shadow-lg shadow-orange-200 transform transition hover:scale-[1.02] active:scale-95 duration-200">
                    Masuk Sekarang
                </button>
            </form>

            <div class="mt-8 text-center">
                <a href="index.php" class="text-sm text-slate-400 hover:text-orange-600 font-medium transition-colors">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Halaman Utama
                </a>
            </div>
        </div>
    </div>

    <!-- SCRIPT SWEETALERT (Menangkap Session) -->
    <script>
        <?php if(isset($_SESSION['alert'])): ?>
            Swal.fire({
                title: '<?= $_SESSION['alert']['title']; ?>',
                text: '<?= $_SESSION['alert']['message']; ?>',
                icon: '<?= $_SESSION['alert']['type']; ?>',
                confirmButtonColor: '#ea580c', // Warna Orange
                confirmButtonText: 'Oke'
            });
            <?php unset($_SESSION['alert']); ?> 
        <?php endif; ?>
    </script>

</body>
</html>