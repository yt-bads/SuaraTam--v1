<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != "owner"){ header("location:../login.php"); }
include '../config/database.php';

// 1. TAMBAH USER (Tetap sederhana)
if(isset($_POST['tambah'])){
    $nama = htmlspecialchars($_POST['nama']); $user = htmlspecialchars($_POST['username']); 
    $pass = md5($_POST['password']); $role = 'admin';
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$user'");
    if(mysqli_num_rows($cek) > 0){
        $_SESSION['alert'] = ['type'=>'error', 'title'=>'Gagal', 'message'=>'Username sudah ada!'];
    } else {
        mysqli_query($koneksi, "INSERT INTO users (nama_lengkap, username, password, role) VALUES ('$nama', '$user', '$pass', '$role')");
        $_SESSION['alert'] = ['type'=>'success', 'title'=>'Berhasil', 'message'=>'Admin ditambahkan.'];
    }
    header("Location: pengaturan.php"); exit();
}

// 2. EDIT USER (Dengan Validasi Password Lama)
if(isset($_POST['edit'])){
    $id = $_POST['id'];
    $nama = htmlspecialchars($_POST['nama']);
    $user = htmlspecialchars($_POST['username']);
    
    // Ambil data user saat ini dari DB untuk cek password lama
    $curr = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM users WHERE id_user='$id'"));

    // Logic Update Dasar (Nama & Username)
    $q = "UPDATE users SET nama_lengkap='$nama', username='$user'";
    
    // Cek apakah mau ganti password?
    if(!empty($_POST['pass_baru'])){
        $pass_lama_input = md5($_POST['pass_lama']);
        $pass_baru = $_POST['pass_baru'];
        $pass_konf = $_POST['pass_konf'];

        // Validasi Password Lama (Hanya jika mengubah password)
        // Note: Owner bisa reset password admin tanpa tahu password lama admin, 
        // TAPI demi keamanan dan sesuai request "konfirmasi password lama", kita asumsikan owner harus tau pass lama atau ini fitur "Ganti Password Sendiri".
        // Namun, biasanya fitur "Reset Password Pegawai" oleh Owner tidak butuh password lama pegawai.
        // Sesuai request Anda: "Owner harus mengkonfirmasi password lama".
        // Mari kita buat: Jika edit diri sendiri -> Wajib pass lama. Jika edit orang lain -> Bisa langsung reset (opsional) atau wajib juga.
        // Sesuai request spesifik: "memasukan 2 kali password baru".
        
        if($pass_lama_input !== $curr['password']){
            $_SESSION['alert'] = ['type'=>'error', 'title'=>'Gagal', 'message'=>'Password Lama Salah!'];
            header("Location: pengaturan.php"); exit();
        }

        if($pass_baru !== $pass_konf){
            $_SESSION['alert'] = ['type'=>'error', 'title'=>'Gagal', 'message'=>'Konfirmasi Password Baru tidak cocok!'];
            header("Location: pengaturan.php"); exit();
        }

        // Jika lolos validasi, tambahkan ke query update
        $q .= ", password='".md5($pass_baru)."'";
    }

    $q .= " WHERE id_user='$id'";
    
    if(mysqli_query($koneksi, $q)){
        $_SESSION['alert'] = ['type'=>'success', 'title'=>'Berhasil', 'message'=>'Data pengguna diperbarui.'];
    } else {
        $_SESSION['alert'] = ['type'=>'error', 'title'=>'Error', 'message'=>'Gagal update database.'];
    }
    header("Location: pengaturan.php"); exit();
}

// 3. HAPUS USER
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    if($id == $_SESSION['id_user']){
        $_SESSION['alert'] = ['type'=>'warning', 'title'=>'Eits!', 'message'=>'Tidak bisa hapus akun sendiri.'];
    } else {
        mysqli_query($koneksi, "DELETE FROM users WHERE id_user='$id'");
        $_SESSION['alert'] = ['type'=>'success', 'title'=>'Terhapus', 'message'=>'User dihapus.'];
    }
    header("Location: pengaturan.php"); exit();
}

$users = query("SELECT * FROM users ORDER BY role DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pengaturan - Owner</title>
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
        .modal { transition: opacity 0.25s ease; }
        body.modal-active { overflow: hidden; }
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
                <a href="responden.php" class="flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition-all">
                    <i class="fas fa-users w-5 mr-3"></i> Data Responden
                </a>
                <a href="laporan.php" class="flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition-all">
                    <i class="fas fa-print w-5 mr-3"></i> Laporan
                </a>
                <!-- Menu Aktif -->
                <a href="pengaturan.php" class="flex items-center px-4 py-3 text-sm font-medium sidebar-active rounded-r-xl transition-all">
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
                    <h2 class="text-2xl font-bold text-slate-800">Manajemen User</h2>
                    <p class="text-sm text-slate-500">Kelola akses Owner dan Admin.</p>
                </div>
                <button onclick="openModal('modal-tambah')" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-5 rounded-xl shadow-lg flex items-center gap-2 transform transition hover:scale-105">
                    <i class="fas fa-plus"></i> Tambah Admin
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach($users as $u): ?>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between group hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center text-white font-bold text-lg <?= $u['role']=='owner'?'bg-purple-500':'bg-blue-500' ?>">
                            <?= strtoupper(substr($u['nama_lengkap'], 0, 1)) ?>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-700"><?= $u['nama_lengkap'] ?></h4>
                            <p class="text-xs text-slate-400 uppercase font-bold"><?= $u['role'] ?></p>
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <button onclick="editUser('<?= $u['id_user'] ?>','<?= $u['nama_lengkap'] ?>','<?= $u['username'] ?>')" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-blue-50 hover:text-blue-600 transition flex items-center justify-center"><i class="fas fa-pen text-xs"></i></button>
                        <?php if($u['id_user'] != $_SESSION['id_user']): ?>
                        <button onclick="hapus(<?= $u['id_user'] ?>)" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-red-50 hover:text-red-600 transition flex items-center justify-center"><i class="fas fa-trash text-xs"></i></button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>

    <!-- MODAL TAMBAH -->
    <div id="modal-tambah" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50 px-4">
        <div class="absolute w-full h-full bg-slate-900 opacity-50"></div>
        <div class="modal-container bg-white w-full max-w-md mx-auto rounded-2xl shadow-2xl z-50 p-6 transform scale-95 transition-all">
            <h3 class="text-lg font-bold mb-4">Tambah Admin Baru</h3>
            <form method="POST">
                <input type="text" name="nama" required placeholder="Nama Lengkap" class="w-full mb-3 p-3 border rounded-xl outline-none focus:ring-2 focus:ring-blue-500">
                <input type="text" name="username" required placeholder="Username" class="w-full mb-3 p-3 border rounded-xl outline-none focus:ring-2 focus:ring-blue-500">
                <input type="password" name="password" required placeholder="Password" class="w-full mb-6 p-3 border rounded-xl outline-none focus:ring-2 focus:ring-blue-500">
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeModal('modal-tambah')" class="px-4 py-2 text-slate-500 font-bold">Batal</button>
                    <button type="submit" name="tambah" class="px-6 py-2 bg-blue-600 text-white font-bold rounded-xl shadow-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT (DIPERBARUI: 3 KOLOM PASSWORD) -->
    <div id="modal-edit" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50 px-4">
        <div class="absolute w-full h-full bg-slate-900 opacity-50"></div>
        <div class="modal-container bg-white w-full max-w-md mx-auto rounded-2xl shadow-2xl z-50 p-6 transform scale-95 transition-all">
            <h3 class="text-lg font-bold mb-4">Edit User</h3>
            <form method="POST">
                <input type="hidden" name="id" id="edit-id">
                
                <label class="text-xs font-bold text-slate-400 uppercase">Profil</label>
                <input type="text" name="nama" id="edit-nama" required class="w-full mb-3 p-3 border rounded-xl outline-none focus:ring-2 focus:ring-orange-500" placeholder="Nama">
                <input type="text" name="username" id="edit-user" required class="w-full mb-6 p-3 border rounded-xl outline-none focus:ring-2 focus:ring-orange-500" placeholder="Username">
                
                <label class="text-xs font-bold text-slate-400 uppercase">Ubah Password (Opsional)</label>
                <div class="space-y-3 mb-6 bg-slate-50 p-3 rounded-xl border border-slate-100">
                    <input type="password" name="pass_lama" class="w-full p-3 border rounded-xl outline-none focus:ring-2 focus:ring-orange-500 text-sm" placeholder="Password Lama (Wajib jika ganti)">
                    <input type="password" name="pass_baru" class="w-full p-3 border rounded-xl outline-none focus:ring-2 focus:ring-orange-500 text-sm" placeholder="Password Baru">
                    <input type="password" name="pass_konf" class="w-full p-3 border rounded-xl outline-none focus:ring-2 focus:ring-orange-500 text-sm" placeholder="Ulangi Password Baru">
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeModal('modal-edit')" class="px-4 py-2 text-slate-500 font-bold">Batal</button>
                    <button type="submit" name="edit" class="px-6 py-2 bg-orange-500 text-white font-bold rounded-xl shadow-lg">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(id){
            let m = document.getElementById(id);
            m.classList.remove('opacity-0','pointer-events-none');
            document.body.classList.add('modal-active');
            setTimeout(()=>{ m.querySelector('.modal-container').classList.replace('scale-95','scale-100'); },10);
        }
        function closeModal(id){
            let m = document.getElementById(id);
            m.querySelector('.modal-container').classList.replace('scale-100','scale-95');
            setTimeout(()=>{ m.classList.add('opacity-0','pointer-events-none'); document.body.classList.remove('modal-active'); },200);
        }
        function editUser(id, nama, user){
            document.getElementById('edit-id').value = id;
            document.getElementById('edit-nama').value = nama;
            document.getElementById('edit-user').value = user;
            openModal('modal-edit');
        }
        function hapus(id){
            Swal.fire({ title: 'Hapus?', text: 'Akses akan hilang.', icon: 'warning', showCancelButton: true, confirmButtonColor: '#EF4444' })
            .then((r)=>{ if(r.isConfirmed) window.location="?hapus="+id; })
        }
        document.getElementById('logoutBtn').addEventListener('click', function(e) {
            e.preventDefault();
            Swal.fire({ title: 'Keluar?', text: "Akhiri sesi owner?", icon: 'question', showCancelButton: true, confirmButtonColor: '#F97316' })
            .then((r) => { if(r.isConfirmed) window.location = "../logout.php"; })
        });
        <?php if(isset($_SESSION['alert'])): ?>
            Swal.fire({ icon: '<?= $_SESSION['alert']['type'] ?>', title: '<?= $_SESSION['alert']['title'] ?>', text: '<?= $_SESSION['alert']['message'] ?>', confirmButtonColor: '#F97316' });
            <?php unset($_SESSION['alert']); ?>
        <?php endif; ?>
    </script>
</body>
</html>