<?php
session_start();
if($_SESSION['status']!="login" || $_SESSION['role']!="admin"){ header("location:../login.php"); }
include '../config/database.php';

if(!isset($_GET['code'])){ header("Location: atribut.php"); }
$code_id = $_GET['code'];
$data = query("SELECT * FROM attributes WHERE code = '$code_id'")[0];

if(isset($_POST['update'])){
    $dimension = htmlspecialchars($_POST['dimension']);
    $question_text = htmlspecialchars($_POST['question_text']);
    $query = "UPDATE attributes SET dimension='$dimension', question_text='$question_text' WHERE code='$code_id'";
    mysqli_query($koneksi, $query);
    echo "<script>alert('Berhasil mengupdate atribut!'); window.location='atribut.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Atribut - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal">
    
    <div class="flex flex-col md:flex-row min-h-screen">
        
        <!-- SIDEBAR (KONSISTEN) -->
        <div class="bg-gray-900 shadow-xl w-full md:w-64 flex-shrink-0">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-white">SuaraTamū</h1>
                <p class="text-xs text-gray-400 mt-1">ADMIN PANEL</p>
            </div>
            <nav class="text-white text-sm font-bold">
                <a href="index.php" class="block py-3 px-6 hover:bg-gray-800 border-l-4 border-transparent hover:border-orange-500 transition">
                    <i class="fas fa-home mr-3"></i> Beranda
                </a>
                <a href="atribut.php" class="block py-3 px-6 bg-gray-800 border-l-4 border-orange-500">
                    <i class="fas fa-list-alt mr-3"></i> Kelola Atribut
                </a>
                <a href="../logout.php" class="block py-3 px-6 text-red-400 mt-8 hover:bg-gray-800">
                    <i class="fas fa-sign-out-alt mr-3"></i> Logout
                </a>
            </nav>
        </div>

        <!-- MAIN CONTENT -->
        <div class="flex-1 p-10 overflow-y-auto">
            
            <div class="max-w-2xl mx-auto">
                <div class="flex items-center mb-6">
                    <a href="atribut.php" class="bg-gray-200 hover:bg-gray-300 text-gray-600 rounded-full w-10 h-10 flex items-center justify-center mr-4 transition">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Edit Atribut</h2>
                        <p class="text-sm text-gray-500">Ubah data pertanyaan kuesioner.</p>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-200">
                    <form method="POST">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Kode Atribut</label>
                                <input type="text" value="<?= $data['code']; ?>" disabled class="w-full px-4 py-2 border rounded-lg bg-gray-100 text-gray-500 cursor-not-allowed">
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Dimensi</label>
                                <div class="relative">
                                    <select name="dimension" class="w-full px-4 py-2 border rounded-lg appearance-none focus:outline-none focus:ring-2 focus:ring-green-500 bg-white" required>
                                        <option value="<?= $data['dimension']; ?>" selected><?= $data['dimension']; ?> (Saat ini)</option>
                                        <option value="Tangible">Tangible</option>
                                        <option value="Reliability">Reliability</option>
                                        <option value="Responsiveness">Responsiveness</option>
                                        <option value="Assurance">Assurance</option>
                                        <option value="Empathy">Empathy</option>
                                        <option value="Harga & Porsi">Harga & Porsi</option>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                        <i class="fas fa-chevron-down text-xs"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-8">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Pertanyaan</label>
                            <textarea name="question_text" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 h-32" required><?= $data['question_text']; ?></textarea>
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <a href="atribut.php" class="text-gray-500 hover:text-gray-800 text-sm font-bold">Batal</a>
                            <button type="submit" name="update" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg transform transition hover:scale-105">
                                <i class="fas fa-check mr-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</body>
</html>