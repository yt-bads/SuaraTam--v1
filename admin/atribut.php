<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != "admin"){
    header("location:../login.php"); exit();
}
include '../config/database.php';

// --- LOGIKA CRUD DENGAN SESSION ALERT ---

// 1. TAMBAH DATA
if(isset($_POST['tambah'])){
    $code = htmlspecialchars($_POST['code']);
    $dim = htmlspecialchars($_POST['dimension']);
    $text = htmlspecialchars($_POST['question_text']);

    // Cek Kode Unik
    $cek = mysqli_query($koneksi, "SELECT code FROM attributes WHERE code='$code'");
    if(mysqli_num_rows($cek) > 0){
        $_SESSION['alert'] = ['type'=>'error', 'title'=>'Gagal', 'message'=>'Kode atribut sudah ada!'];
    } else {
        $q = "INSERT INTO attributes VALUES ('$code', '$dim', '$text')";
        if(mysqli_query($koneksi, $q)){
            $_SESSION['alert'] = ['type'=>'success', 'title'=>'Berhasil', 'message'=>'Atribut baru ditambahkan.'];
        } else {
            $_SESSION['alert'] = ['type'=>'error', 'title'=>'Error', 'message'=>'Gagal menyimpan data.'];
        }
    }
    header("Location: atribut.php"); exit();
}

// 2. EDIT DATA
if(isset($_POST['edit'])){
    $code = htmlspecialchars($_POST['code']); // Kode jadi kunci (readonly)
    $dim = htmlspecialchars($_POST['dimension']);
    $text = htmlspecialchars($_POST['question_text']);

    $q = "UPDATE attributes SET dimension='$dim', question_text='$text' WHERE code='$code'";
    if(mysqli_query($koneksi, $q)){
        $_SESSION['alert'] = ['type'=>'success', 'title'=>'Berhasil', 'message'=>'Data atribut diperbarui.'];
    } else {
        $_SESSION['alert'] = ['type'=>'error', 'title'=>'Error', 'message'=>'Gagal update data.'];
    }
    header("Location: atribut.php"); exit();
}

// 3. HAPUS DATA (Via GET)
if(isset($_GET['hapus'])){
    $code = $_GET['hapus'];
    // Hapus answers terkait dulu (opsional jika foreign key cascade)
    mysqli_query($koneksi, "DELETE FROM answers WHERE attribute_code='$code'");
    
    if(mysqli_query($koneksi, "DELETE FROM attributes WHERE code='$code'")){
        $_SESSION['alert'] = ['type'=>'success', 'title'=>'Terhapus', 'message'=>'Atribut berhasil dihapus.'];
    } else {
        $_SESSION['alert'] = ['type'=>'error', 'title'=>'Gagal', 'message'=>'Gagal menghapus data.'];
    }
    header("Location: atribut.php"); exit();
}

// AMBIL DATA
$atribut = query("SELECT * FROM attributes ORDER BY code ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kelola Atribut - Admin</title>
    <!-- Fonts & Libs -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .sidebar-active { 
            background: linear-gradient(90deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%); 
            border-left: 4px solid #f97316; color: #f97316;
        }
        /* Modal Transition */
        .modal { transition: opacity 0.25s ease; }
        body.modal-active { overflow-x: hidden; overflow-y: visible !important; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <div class="flex min-h-screen">
        
        <!-- SIDEBAR -->
        <aside class="w-64 bg-slate-900 text-white fixed h-full shadow-2xl z-50 hidden md:block">
            <div class="p-8 flex items-center gap-2">
                <!-- <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-orange-500/30"><i class="fas fa-utensils text-white"></i></div> -->
                 <img src="../assets/img/Logo MTM Steak.png" alt="logo" style="width: 3.4rem;">
                <div><h1 class="text-xl font-bold tracking-wide">SuaraTamū</h1><p class="text-[10px] text-slate-400 uppercase tracking-wider">Admin Panel</p></div>
            </div>
            <nav class="mt-6 space-y-2 px-4">
                <a href="index.php" class="flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition-all"><i class="fas fa-th-large w-5 mr-3"></i> Dashboard</a>
                <a href="atribut.php" class="flex items-center px-4 py-3 text-sm font-medium sidebar-active rounded-r-xl transition-all"><i class="fas fa-list-ul w-5 mr-3"></i> Kelola Atribut</a>
                <div class="pt-8 mt-8 border-t border-slate-800">
                    <p class="px-4 text-[10px] uppercase text-slate-500 font-bold mb-2">Akun</p>
                    <a href="#" id="logoutBtn" class="flex items-center px-4 py-3 text-sm font-medium text-red-400 hover:text-red-300 hover:bg-slate-800 rounded-xl transition-all"><i class="fas fa-sign-out-alt w-5 mr-3"></i> Logout</a>
                </div>
            </nav>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 md:ml-64 p-8">
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">Daftar Atribut</h2>
                    <p class="text-sm text-slate-500">Kelola pertanyaan indikator kuesioner.</p>
                </div>
                <!-- Tombol Tambah (Trigger Modal) -->
                <button onclick="openModal('modal-tambah')" class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-6 rounded-xl shadow-lg shadow-orange-500/30 flex items-center gap-2 transform transition hover:scale-105">
                    <i class="fas fa-plus"></i> Tambah Atribut
                </button>
            </div>

            <!-- TABLE CARD -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs border-b border-slate-100">
                            <tr>
                                <th class="px-6 py-4">Kode</th>
                                <th class="px-6 py-4">Dimensi</th>
                                <th class="px-6 py-4">Pertanyaan</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach($atribut as $row): ?>
                            <tr class="hover:bg-orange-50/50 transition duration-150">
                                <td class="px-6 py-4 font-mono font-bold text-slate-700"><?= $row['code']; ?></td>
                                <td class="px-6 py-4">
                                    <span class="bg-slate-100 text-slate-600 px-3 py-1 rounded-full text-xs font-bold border border-slate-200">
                                        <?= $row['dimension']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-medium text-slate-700 max-w-md"><?= $row['question_text']; ?></td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <!-- Tombol Edit -->
                                        <button onclick="openEditModal('<?= $row['code']?>', '<?= $row['dimension']?>', '<?= htmlspecialchars($row['question_text'], ENT_QUOTES)?>')" 
                                            class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition flex items-center justify-center" title="Edit">
                                            <i class="fas fa-pen text-xs"></i>
                                        </button>
                                        <!-- Tombol Hapus -->
                                        <button onclick="hapusAtribut('<?= $row['code']; ?>')" 
                                            class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition flex items-center justify-center" title="Hapus">
                                            <i class="fas fa-trash-alt text-xs"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <!-- MODAL TAMBAH DATA -->
    <div id="modal-tambah" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50 px-4">
        <div class="modal-overlay absolute w-full h-full bg-slate-900 opacity-50 backdrop-blur-sm"></div>
        <div class="modal-container bg-white w-full max-w-lg mx-auto rounded-2xl shadow-2xl z-50 overflow-y-auto transform transition-all scale-95 p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-slate-800">Tambah Atribut Baru</h3>
                <button onclick="closeModal('modal-tambah')" class="text-slate-400 hover:text-red-500"><i class="fas fa-times fa-lg"></i></button>
            </div>
            <form method="POST">
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kode</label>
                        <input type="text" name="code" required maxlength="5" class="w-full p-3 rounded-xl border border-slate-200 bg-slate-50 outline-none focus:ring-2 focus:ring-orange-500" placeholder="T4">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Dimensi</label>
                        <select name="dimension" required class="w-full p-3 rounded-xl border border-slate-200 bg-slate-50 outline-none focus:ring-2 focus:ring-orange-500">
                            <option value="">-- Pilih --</option>
                            <option value="Tangible">Tangible</option>
                            <option value="Reliability">Reliability</option>
                            <option value="Responsiveness">Responsiveness</option>
                            <option value="Assurance">Assurance</option>
                            <option value="Empathy">Empathy</option>
                            <option value="Harga & Porsi">Harga & Porsi</option>
                        </select>
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Pertanyaan</label>
                    <textarea name="question_text" required rows="3" class="w-full p-3 rounded-xl border border-slate-200 bg-slate-50 outline-none focus:ring-2 focus:ring-orange-500" placeholder="Tuliskan pertanyaan..."></textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeModal('modal-tambah')" class="px-5 py-2.5 rounded-xl text-sm font-bold text-slate-500 hover:bg-slate-100">Batal</button>
                    <button type="submit" name="tambah" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-orange-500 hover:bg-orange-600 shadow-lg shadow-orange-200">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT DATA -->
    <div id="modal-edit" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50 px-4">
        <div class="modal-overlay absolute w-full h-full bg-slate-900 opacity-50 backdrop-blur-sm"></div>
        <div class="modal-container bg-white w-full max-w-lg mx-auto rounded-2xl shadow-2xl z-50 overflow-y-auto transform transition-all scale-95 p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-slate-800">Edit Atribut</h3>
                <button onclick="closeModal('modal-edit')" class="text-slate-400 hover:text-red-500"><i class="fas fa-times fa-lg"></i></button>
            </div>
            <form method="POST">
                <input type="hidden" name="code" id="edit-code-hidden">
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kode</label>
                        <input type="text" id="edit-code-display" disabled class="w-full p-3 rounded-xl border border-slate-200 bg-slate-100 text-slate-500 cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Dimensi</label>
                        <select name="dimension" id="edit-dim" required class="w-full p-3 rounded-xl border border-slate-200 bg-slate-50 outline-none focus:ring-2 focus:ring-orange-500">
                            <option value="Tangible">Tangible</option>
                            <option value="Reliability">Reliability</option>
                            <option value="Responsiveness">Responsiveness</option>
                            <option value="Assurance">Assurance</option>
                            <option value="Empathy">Empathy</option>
                            <option value="Harga & Porsi">Harga & Porsi</option>
                        </select>
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Pertanyaan</label>
                    <textarea name="question_text" id="edit-text" required rows="3" class="w-full p-3 rounded-xl border border-slate-200 bg-slate-50 outline-none focus:ring-2 focus:ring-orange-500"></textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeModal('modal-edit')" class="px-5 py-2.5 rounded-xl text-sm font-bold text-slate-500 hover:bg-slate-100">Batal</button>
                    <button type="submit" name="edit" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-200">Update</button>
                </div>
            </form>
        </div>
    </div>

    <!-- SCRIPTS INTERAKTIF -->
    <script>
        // Fungsi Modal
        function openModal(modalID) {
            const modal = document.getElementById(modalID);
            modal.classList.remove('opacity-0', 'pointer-events-none');
            document.body.classList.add('modal-active');
            setTimeout(() => { modal.querySelector('.modal-container').classList.replace('scale-95', 'scale-100'); }, 10);
        }
        function closeModal(modalID) {
            const modal = document.getElementById(modalID);
            modal.querySelector('.modal-container').classList.replace('scale-100', 'scale-95');
            setTimeout(() => {
                modal.classList.add('opacity-0', 'pointer-events-none');
                document.body.classList.remove('modal-active');
            }, 300);
        }

        // Isi Data Modal Edit
        function openEditModal(code, dim, text) {
            document.getElementById('edit-code-hidden').value = code;
            document.getElementById('edit-code-display').value = code;
            document.getElementById('edit-dim').value = dim;
            document.getElementById('edit-text').value = text;
            openModal('modal-edit');
        }

        // SweetAlert Hapus
        function hapusAtribut(code) {
            Swal.fire({
                title: 'Hapus Atribut?',
                text: "Data jawaban terkait atribut ini juga akan terhapus.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                cancelButtonColor: '#94A3B8',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = "atribut.php?hapus=" + code;
                }
            })
        }

        // SweetAlert Logout Confirmation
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

        // SweetAlert Session (PHP)
        <?php if(isset($_SESSION['alert'])): ?>
            Swal.fire({
                title: '<?= $_SESSION['alert']['title']; ?>',
                text: '<?= $_SESSION['alert']['message']; ?>',
                icon: '<?= $_SESSION['alert']['type']; ?>',
                confirmButtonColor: '#f97316'
            });
            <?php unset($_SESSION['alert']); ?>
        <?php endif; ?>
    </script>

</body>
</html>