<?php
require_once '../config/database.php';

// Ambil data atribut dari database
$atribut = query("SELECT * FROM attributes");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Kuesioner - MTM Steak</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Animasi halus saat tombol dipilih */
        .scale-active:active { transform: scale(0.95); }
    </style>
</head>
<body class="bg-gray-100 font-sans text-gray-800">

    <div class="max-w-2xl mx-auto bg-white min-h-screen shadow-2xl relative">
        
        <!-- HEADER -->
        <div class="sticky top-0 z-30 bg-white/90 backdrop-blur-md border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="../index.php" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 hover:bg-orange-100 text-gray-600 hover:text-orange-600 transition">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h1 class="font-bold text-lg leading-none">Kuesioner</h1>
                    <p class="text-xs text-gray-500 mt-1">MTM Steak</p>
                </div>
            </div>
            <div class="text-right">
                <span class="block text-xl font-bold text-orange-600"><?= count($atribut); ?></span>
                <span class="text-[10px] uppercase font-bold text-gray-400">Pertanyaan</span>
            </div>
        </div>

        <!-- Tambahkan ID form dan onsubmit untuk validasi JS -->
        <form id="formKuesioner" action="proses_simpan.php" method="POST" class="p-6 pb-24" onsubmit="return validasiSpam()">
            
            <!-- 1. DATA DIRI (DIPERBAIKI: WAJIB DIISI) -->
            <div class="mb-8">
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Pelanggan <span class="text-red-500">*</span></label>
                <!-- Tambahkan required dan minlength -->
                <input type="text" name="nama_pelanggan" required minlength="3" class="w-full p-4 border border-gray-300 rounded-xl bg-gray-50 focus:bg-white focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition outline-none" placeholder="Masukkan nama lengkap Anda...">
                <p class="text-xs text-gray-400 mt-1 italic">* Wajib diisi (Minimal 3 huruf) untuk validasi data.</p>
                <input type="hidden" name="tanggal" value="<?= date('Y-m-d'); ?>">
            </div>

            <!-- 2. PANDUAN PENGISIAN (SKALA LIKERT) -->
            <div class="mb-8 bg-blue-50 rounded-xl p-5 border border-blue-100 shadow-sm relative overflow-hidden">
                <i class="fas fa-info-circle absolute -right-4 -top-4 text-9xl text-blue-100 opacity-50"></i>
                
                <h3 class="font-bold text-blue-800 mb-3 relative z-10"><i class="fas fa-book-reader mr-2"></i>Panduan Penilaian</h3>
                <p class="text-sm text-blue-700 mb-4 relative z-10 leading-relaxed">
                    Silakan menilai setiap pernyataan dua kali: 
                    <br>1. pertama (sebelah kiri), seberapa 
                    baik MTM Steak memenuhi aspek tersebut?
                    <br>2. kedua (sebelah kanan), seberapa 
                    penting aspek tersebut bagi Anda? 
                    <br>
                    <br>Jawaban Anda bersifat anonim dan akan membantu 
                    peningkatan layanan.
                </p>
                
                <div class="grid grid-cols-5 gap-1 md:gap-2 text-center relative z-10">
                    <div class="flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center font-bold mb-1 border border-red-200">1</div>
                        <span class="text-[9px] font-bold text-gray-600 uppercase">Sangat<br>Buruk</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold mb-1 border border-orange-200">2</div>
                        <span class="text-[9px] font-bold text-gray-600 uppercase">Buruk</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center font-bold mb-1 border border-yellow-200">3</div>
                        <span class="text-[9px] font-bold text-gray-600 uppercase">Biasa Saja</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center font-bold mb-1 border border-green-200">4</div>
                        <span class="text-[9px] font-bold text-gray-600 uppercase">Bagus</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full bg-green-600 text-white flex items-center justify-center font-bold mb-1 shadow-md">5</div>
                        <span class="text-[9px] font-bold text-gray-600 uppercase">Sangat<br>Bagus</span>
                    </div>
                </div>
            </div>

            <!-- 3. LOOP PERTANYAAN -->
            <div class="space-y-10">
                <?php foreach ($atribut as $index => $row) : ?>
                <div class="relative">
                    <?php if($index > 0): ?><div class="absolute -top-6 left-1/2 -translate-x-1/2 w-px h-6 bg-gray-200"></div><?php endif; ?>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-5 border-b border-gray-50 bg-gray-50/50">
                            <span class="text-[10px] font-extrabold tracking-widest text-gray-400 uppercase mb-1 block"><?= $row['dimension']; ?> (<?= $row['code']; ?>)</span>
                            <p class="font-bold text-gray-800 text-lg leading-snug"><?= $row['question_text']; ?></p>
                        </div>

                        <div class="p-5 grid gap-6 md:grid-cols-2">
                            
                            <!-- BAGIAN A: KINERJA -->
                            <div>
                                <div class="flex items-center gap-2 mb-3">
                                    <div class="bg-orange-100 p-1.5 rounded-lg text-orange-600"><i class="fas fa-eye text-xs"></i></div>
                                    <p class="text-xs font-bold text-gray-500 uppercase">Kenyataan (Kinerja)</p>
                                </div>
                                <div class="flex justify-between gap-1">
                                    <?php 
                                    $colors = [
                                        1 => 'peer-checked:bg-red-500 peer-checked:border-red-500 peer-checked:text-white hover:border-red-300',
                                        2 => 'peer-checked:bg-orange-500 peer-checked:border-orange-500 peer-checked:text-white hover:border-orange-300',
                                        3 => 'peer-checked:bg-yellow-400 peer-checked:border-yellow-400 peer-checked:text-white hover:border-yellow-300',
                                        4 => 'peer-checked:bg-green-400 peer-checked:border-green-400 peer-checked:text-white hover:border-green-300',
                                        5 => 'peer-checked:bg-green-600 peer-checked:border-green-600 peer-checked:text-white hover:border-green-500',
                                    ];
                                    for($i=1; $i<=5; $i++): ?>
                                    <label class="cursor-pointer w-full group scale-active">
                                        <input type="radio" name="kinerja_<?= $row['code']; ?>" value="<?= $i; ?>" required class="peer sr-only kinerja-input">
                                        <div class="h-10 md:h-12 w-full rounded-lg border-2 border-gray-100 bg-white flex items-center justify-center text-sm font-bold text-gray-400 transition-all duration-200 <?= $colors[$i] ?> shadow-sm">
                                            <?= $i; ?>
                                        </div>
                                    </label>
                                    <?php endfor; ?>
                                </div>
                                <div class="flex justify-between mt-1 px-1">
                                    <span class="text-[9px] text-gray-400">Sgt Buruk</span>
                                    <span class="text-[9px] text-gray-400">Sgt Bagus</span>
                                </div>
                            </div>

                            <!-- BAGIAN B: HARAPAN -->
                            <div>
                                <div class="flex items-center gap-2 mb-3">
                                    <div class="bg-blue-100 p-1.5 rounded-lg text-blue-600"><i class="fas fa-heart text-xs"></i></div>
                                    <p class="text-xs font-bold text-gray-500 uppercase">Kepentingan (Seberapa penting?)</p>
                                </div>
                                <div class="flex justify-between gap-1">
                                    <?php for($i=1; $i<=5; $i++): ?>
                                    <label class="cursor-pointer w-full group scale-active">
                                        <input type="radio" name="harapan_<?= $row['code']; ?>" value="<?= $i; ?>" required class="peer sr-only harapan-input">
                                        <div class="h-10 md:h-12 w-full rounded-lg border-2 border-gray-100 bg-white flex items-center justify-center text-sm font-bold text-gray-400 transition-all duration-200 peer-checked:bg-blue-600 peer-checked:border-blue-600 peer-checked:text-white hover:border-blue-200 shadow-sm">
                                            <?= $i; ?>
                                        </div>
                                    </label>
                                    <?php endfor; ?>
                                </div>
                                <div class="flex justify-between mt-1 px-1">
                                    <span class="text-[9px] text-gray-400">Tdk Penting</span>
                                    <span class="text-[9px] text-gray-400">Sgt Penting</span>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- 4. KRITIK & SARAN -->
            <div class="mt-10 mb-6">
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Kritik & Saran <span class="font-normal text-gray-400">(Opsional)</span></label>
                    <textarea name="saran" rows="3" class="w-full p-4 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent bg-gray-50 resize-none transition" placeholder="Tulis masukan Anda untuk MTM Steak..."></textarea>
                </div>
            </div>

            <!-- TOMBOL SUBMIT -->
            <div class="fixed bottom-0 left-0 right-0 p-4 bg-white/80 backdrop-blur border-t border-gray-200 max-w-2xl mx-auto z-40">
                <button type="submit" class="w-full bg-gradient-to-r from-orange-600 to-orange-500 hover:from-orange-700 hover:to-orange-600 text-white font-bold py-4 rounded-xl shadow-lg shadow-orange-200 transform transition active:scale-95 flex items-center justify-center gap-2">
                    <span>Kirim Penilaian</span>
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>

        </form>
    </div>

    <!-- SCRIPT VALIDASI SPAM -->
    <script>
    function validasiSpam() {
        // Ambil semua input yang terpilih
        const kinerjaInputs = document.querySelectorAll('input.kinerja-input:checked');
        const harapanInputs = document.querySelectorAll('input.harapan-input:checked');
        
        if (kinerjaInputs.length === 0 || harapanInputs.length === 0) return true; // Biarkan HTML5 required handle empty

        // Fungsi cek array identik
        const isAllSame = (nodeList) => {
            const firstVal = nodeList[0].value;
            for (let i = 1; i < nodeList.length; i++) {
                if (nodeList[i].value !== firstVal) return false;
            }
            return true;
        };

        // Cek pola straight-lining (jawaban sama semua)
        const spamKinerja = isAllSame(kinerjaInputs);
        const spamHarapan = isAllSame(harapanInputs);

        if (spamKinerja || spamHarapan) {
            alert('⚠️ Peringatan Validasi Data:\n\nSistem mendeteksi Anda memberikan nilai yang SAMA PERSIS untuk semua pertanyaan.\n\nDemi akurasi penelitian MTM Steak, mohon berikan penilaian yang lebih spesifik dan objektif sesuai kondisi nyata per poin pertanyaan.');
            return false; // Batalkan submit
        }

        return true; // Lanjut submit
    }
    </script>

</body>
</html>