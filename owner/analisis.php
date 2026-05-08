<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != "owner"){
    header("location:../login.php"); exit();
}
include '../config/database.php';

// --- LOGIKA HITUNG CSI & IPA ---
$query_stats = "SELECT a.code, a.question_text, AVG(ans.skor_kinerja) as avg_kinerja, AVG(ans.skor_harapan) as avg_harapan 
                FROM attributes a LEFT JOIN answers ans ON a.code = ans.attribute_code 
                GROUP BY a.code ORDER BY a.code ASC";
$data_analisis = query($query_stats);

$total_mis = 0; $tabel_hasil = []; $data_ipa = [];
foreach ($data_analisis as $d) { $total_mis += $d['avg_harapan']; }

$total_ws = 0;
foreach ($data_analisis as $row) {
    $mss = $row['avg_kinerja'] ?: 0; $mis = $row['avg_harapan'] ?: 0;
    $wf = ($total_mis > 0) ? ($mis / $total_mis) * 100 : 0;
    $ws = $wf * $mss;
    $total_ws += $ws;

    $data_ipa[] = [
        'label' => $row['code'], 'x' => number_format($mss, 2), 'y' => number_format($mis, 2), 'text' => $row['question_text']
    ];
    $tabel_hasil[] = ['code'=>$row['code'], 'mss'=>$mss, 'mis'=>$mis, 'wf'=>$wf, 'ws'=>$ws];
}

$nilai_csi = $total_ws / 5;
$csi_persen = number_format($nilai_csi, 2);

if ($nilai_csi >= 81) { $predikat = "Sangat Puas"; $warna = "text-emerald-600 bg-emerald-100"; }
elseif ($nilai_csi >= 66) { $predikat = "Puas"; $warna = "text-blue-600 bg-blue-100"; }
elseif ($nilai_csi >= 51) { $predikat = "Cukup Puas"; $warna = "text-yellow-600 bg-yellow-100"; }
elseif ($nilai_csi >= 35) { $predikat = "Kurang Puas"; $warna = "text-orange-600 bg-orange-100"; }
else { $predikat = "Tidak Puas"; $warna = "text-red-600 bg-red-100"; }

$jml = count($data_analisis);
$rata_x = ($jml > 0) ? array_sum(array_column($tabel_hasil, 'mss')) / $jml : 0;
$rata_y = ($jml > 0) ? array_sum(array_column($tabel_hasil, 'mis')) / $jml : 0;

$kuadran_1 = [];
foreach ($data_ipa as $p) { if ($p['x'] < $rata_x && $p['y'] > $rata_y) { $kuadran_1[] = $p; } }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Analisis - Owner</title>
    <!-- Load Font & Libs -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- ChartJS -->
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@2.1.0"></script> <!-- Plugin Annotation -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style> 
        body { font-family: 'Poppins', sans-serif; } 
        .sidebar-active { background: linear-gradient(90deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%); border-left: 4px solid #F97316; color: #F97316; } 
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
                <a href="index.php" class="flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition-all"><i class="fas fa-home w-5 mr-3"></i> Beranda</a>
                <!-- Aktif -->
                <a href="analisis.php" class="flex items-center px-4 py-3 text-sm font-medium sidebar-active rounded-r-xl transition-all"><i class="fas fa-chart-line w-5 mr-3"></i> Analisis CSI & IPA</a>
                <a href="responden.php" class="flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition-all"><i class="fas fa-users w-5 mr-3"></i> Data Responden</a>
                <a href="laporan.php" class="flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition-all"><i class="fas fa-print w-5 mr-3"></i> Laporan</a>
                <a href="pengaturan.php" class="flex items-center px-4 py-3 text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl transition-all"><i class="fas fa-cog w-5 mr-3"></i> Pengaturan</a>
                <div class="pt-8 mt-8 border-t border-slate-800">
                    <p class="px-4 text-[10px] uppercase text-slate-500 font-bold mb-2">Akun</p>
                    <a href="#" id="logoutBtn" class="flex items-center px-4 py-3 text-sm font-medium text-red-400 hover:text-red-300 hover:bg-slate-800 rounded-xl transition-all"><i class="fas fa-sign-out-alt w-5 mr-3"></i> Logout</a>
                </div>
            </nav>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 md:ml-64 p-8">
            <h2 class="text-3xl font-bold text-slate-800 mb-8">Detail Analisis</h2>
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                <!-- CSI Widget -->
                <div class="bg-white p-8 rounded-3xl shadow-lg border border-slate-100 flex flex-col items-center justify-center relative overflow-hidden">
                    <div class="absolute top-0 w-full h-2 bg-gradient-to-r from-blue-400 to-blue-600"></div>
                    <h3 class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-4">Skor Kepuasan (CSI)</h3>
                    <div class="relative w-48 h-48 flex items-center justify-center">
                        <svg class="w-full h-full transform -rotate-90">
                            <circle cx="96" cy="96" r="88" stroke="#f1f5f9" stroke-width="16" fill="transparent" />
                            <circle cx="96" cy="96" r="88" stroke="#3b82f6" stroke-width="16" fill="transparent" stroke-dasharray="552" stroke-dashoffset="<?= 552 - (552 * $nilai_csi / 100) ?>" stroke-linecap="round" />
                        </svg>
                        <div class="absolute text-center">
                            <span class="text-5xl font-bold text-slate-800"><?= $csi_persen ?></span>
                            <span class="text-lg text-slate-400">%</span>
                        </div>
                    </div>
                    <span class="<?= $warna ?> px-6 py-2 rounded-full font-bold text-sm mt-6 shadow-sm"><?= $predikat ?></span>
                </div>

                <!-- IPA Recommendation -->
                <div class="lg:col-span-2 bg-white p-8 rounded-3xl shadow-lg border border-slate-100 relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-red-400 to-red-600"></div>
                    <div class="flex items-center gap-4 mb-6">
                        <div class="bg-red-100 p-3 rounded-2xl text-red-600"><i class="fas fa-exclamation-triangle text-xl"></i></div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-800">Prioritas Perbaikan (Kuadran I)</h3>
                            <p class="text-sm text-slate-500">Atribut ini dianggap <span class="font-bold">PENTING</span> tapi kinerjanya <span class="font-bold">RENDAH</span>.</p>
                        </div>
                    </div>
                    
                    <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100 h-64 overflow-y-auto">
                        <?php if (empty($kuadran_1)): ?>
                            <div class="h-full flex flex-col items-center justify-center text-center">
                                <div class="bg-green-100 p-4 rounded-full text-green-600 mb-3"><i class="fas fa-check text-2xl"></i></div>
                                <p class="text-slate-600 font-bold">Kinerja Sangat Baik!</p>
                                <p class="text-slate-400 text-sm">Tidak ada atribut kritis saat ini.</p>
                            </div>
                        <?php else: ?>
                            <ul class="space-y-3">
                                <?php foreach ($kuadran_1 as $item): ?>
                                    <li class="flex items-center gap-3 bg-white p-3 rounded-xl border border-slate-100 shadow-sm">
                                        <span class="bg-red-100 text-red-700 font-mono font-bold px-2 py-1 rounded text-xs"><?= $item['label'] ?></span>
                                        <span class="text-slate-700 font-medium text-sm"><?= $item['text'] ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- IPA Chart -->
            <div class="bg-white p-6 rounded-3xl shadow-lg border border-slate-100 mb-8">
                <h3 class="text-lg font-bold text-slate-800 mb-4">Diagram Kartesius (IPA)</h3>
                <!-- Container chart diperkecil tingginya -->
                <div class="relative w-full h-[400px]"> <!-- Ubah h-[500px] jadi h-[400px] -->
                    <canvas id="ipaChart"></canvas>
                </div>
            </div>

            <!-- SECTION 3: TABEL RINCIAN -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200"><h3 class="font-bold text-gray-700">Rincian Perhitungan Statistik</h3></div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 text-gray-600 uppercase font-bold">
                            <tr>
                                <th class="px-6 py-3 text-left">Kode</th>
                                <th class="px-6 py-3 text-center">Rata-rata Kinerja (MSS)</th>
                                <th class="px-6 py-3 text-center">Rata-rata Harapan (MIS)</th>
                                <th class="px-6 py-3 text-center">Bobot (WF %)</th>
                                <th class="px-6 py-3 text-center">Skor (WS)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($tabel_hasil as $row): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-bold"><?= $row['code'] ?></td>
                                <td class="px-6 py-4 text-center"><?= number_format($row['mss'], 2) ?></td>
                                <td class="px-6 py-4 text-center"><?= number_format($row['mis'], 2) ?></td>
                                <td class="px-6 py-4 text-center"><?= number_format($row['wf'], 2) ?>%</td>
                                <td class="px-6 py-4 text-center font-bold text-blue-600"><?= number_format($row['ws'], 3) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <!-- Scripts: Logout & Chart -->
    <script>
        // Logout Confirmation
        document.getElementById('logoutBtn').addEventListener('click', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Keluar?', text: "Anda yakin ingin mengakhiri sesi?", icon: 'question',
                showCancelButton: true, confirmButtonColor: '#F97316', cancelButtonColor: '#94A3B8', confirmButtonText: 'Ya', cancelButtonText: 'Batal'
            }).then((r) => { if(r.isConfirmed) window.location = "../logout.php"; })
        });

        // Chart.js (Scatter Plot)
        const ctx = document.getElementById('ipaChart').getContext('2d');
        const dataPoints = <?php echo json_encode($data_ipa); ?>;
        const meanX = <?= number_format($rata_x, 2) ?>;
        const meanY = <?= number_format($rata_y, 2) ?>;
        
        const pointColors = dataPoints.map(pt => {
            if (pt.x < meanX && pt.y > meanY) return '#EF4444'; // Merah (K1)
            if (pt.x >= meanX && pt.y > meanY) return '#EAB308'; // Kuning (K2)
            if (pt.x < meanX && pt.y <= meanY) return '#3B82F6'; // Biru (K3)
            return '#94A3B8'; // Abu (K4)
        });

        new Chart(ctx, {
            type: 'scatter',
            data: { datasets: [{ label: 'Atribut', data: dataPoints, backgroundColor: pointColors, pointRadius: 10, hoverRadius: 12 }] },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { 
                        backgroundColor: 'rgba(15, 23, 42, 0.9)', padding: 12, cornerRadius: 8,
                        callbacks: { label: function(c) { let p = c.raw; return p.label + ': ' + p.text; } } 
                    },
                    annotation: {
                        annotations: {
                            lineX: { type: 'line', xMin: meanX, xMax: meanX, borderColor: '#94a3b8', borderWidth: 2, borderDash: [6, 6] },
                            lineY: { type: 'line', yMin: meanY, yMax: meanY, borderColor: '#94a3b8', borderWidth: 2, borderDash: [6, 6] }
                        }
                    }
                },
                scales: {
                    x: { title: {display:true, text:'Kinerja', color:'#64748b'}, grid: {color:'#f1f5f9'}, min:1, max:5 },
                    y: { title: {display:true, text:'Kepentingan', color:'#64748b'}, grid: {color:'#f1f5f9'}, min:1, max:5 }
                }
            }
        });
    </script>
</body>
</html>