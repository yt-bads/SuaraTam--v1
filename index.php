<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - MTM Steak</title>
    <!-- Kita gunakan Tailwind CSS via CDN untuk tampilan modern tanpa ribet CSS manual -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">

    <div class="max-w-md w-full bg-white shadow-2xl rounded-2xl overflow-hidden">
        <!-- Hero Section -->
        <div class="bg-orange-600 p-8 text-center">
            <div class="bg-white w-20 h-20 mx-auto rounded-full flex items-center justify-center shadow-lg mb-4">
                <!-- <i class="fas fa-utensils text-3xl text-orange-600"></i> -->
                 <img src="assets/img/Logo MTM Steak.png" alt="Logo">
            </div>
            <h1 class="text-3xl font-bold text-white mb-1">MTM Steak</h1>
            <p class="text-orange-100 text-sm">Murah Tapi Mantap</p>
        </div>

        <!-- Content -->
        <div class="p-8 text-center">
            <h2 class="text-xl font-bold text-gray-800 mb-3">Halo, Pelanggan Setia!</h2>
            <p class="text-gray-500 text-sm mb-8 leading-relaxed">
                Terima kasih telah berkunjung. Pendapat Anda sangat berarti bagi kami untuk meningkatkan kualitas rasa dan pelayanan kedai ini.
            </p>

            <a href="pelanggan/kuesioner.php" class="block w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-4 rounded-xl shadow-lg transform transition hover:scale-105 duration-300">
                <i class="fas fa-edit mr-2"></i> Isi Survei Kepuasan
            </a>
            
            <div class="mt-6 flex justify-center gap-4 text-xs text-gray-400">
                <span><i class="fas fa-clock mr-1"></i> ± 3 Menit</span>
                <span><i class="fas fa-shield-alt mr-1"></i> Data Aman</span>
            </div>
        </div>

        <!-- Footer -->
        <div class="bg-gray-100 p-4 text-center">
            <a href="login.php" class="text-xs text-gray-400 hover:text-orange-500">Login Admin/Owner</a>
        </div>
    </div>

</body>
</html>