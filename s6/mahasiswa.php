<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'koneksi.php';

// Cek login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Mahasiswa') { 
    header("Location: index.php"); 
    exit; 
}

$user_id = $_SESSION['user_id'];
$pesan_upload = "";

// Ambil data profil
$query = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE user_id='$user_id'");
$mhs = mysqli_fetch_assoc($query);
$nim_mhs = $mhs['nim'];

// --- LOGIKA UPLOAD & HAPUS FOTO (Tetap Sama Seperti Sebelumnya) ---
if (isset($_POST['upload_foto_kamera'])) {
    $slot = $_POST['slot_foto'];
    $base64_string = $_POST['image_base64'];
    if (!empty($base64_string)) {
        $image_parts = explode(";base64,", $base64_string);
        $image_base64 = base64_decode($image_parts[1]);
        $nama_file_baru = $nim_mhs . '_' . $slot . '_' . time() . '.png';
        if (file_put_contents('uploads/' . $nama_file_baru, $image_base64)) {
            if (!empty($mhs[$slot]) && file_exists('uploads/' . $mhs[$slot])) unlink('uploads/' . $mhs[$slot]);
            mysqli_query($conn, "UPDATE mahasiswa SET $slot='$nama_file_baru' WHERE nim='$nim_mhs'");
            $pesan_upload = "<div class='bg-green-100 text-green-700 p-3 rounded mb-4'>Foto berhasil disimpan!</div>";
            $mhs[$slot] = $nama_file_baru;
        }
    }
}

if(isset($_POST['hapus_foto'])){
    $slot = $_POST['slot_foto'];
    if (!empty($mhs[$slot]) && file_exists('uploads/' . $mhs[$slot])) unlink('uploads/' . $mhs[$slot]);
    mysqli_query($conn, "UPDATE mahasiswa SET $slot=NULL WHERE nim='$nim_mhs'");
    $mhs[$slot] = NULL;
}

// --- LOGIKA RIWAYAT (AMBIL SEMUA UNTUK 1 SEMESTER) ---
// Kita ambil semua riwayat mahasiswa ini urut dari yang terbaru
$query_semua_hadir = mysqli_query($conn, "SELECT * FROM kehadiran WHERE nim='$nim_mhs' ORDER BY waktu_scan DESC");
$total_riwayat = mysqli_num_rows($query_semua_hadir);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Animasi rotasi panah */
        .rotate-180 { transform: rotate(180deg); }
        .transition-transform { transition: transform 0.3s ease; }
    </style>
</head>
<body class="bg-gray-50 p-8 min-h-screen">
    <div class="max-w-6xl mx-auto">
        
        <div class="flex justify-between items-center mb-8 border-b pb-4">
            <div>
                <h1 class="text-3xl font-bold text-purple-600">Dashboard Mahasiswa</h1>
                <p class="text-gray-500 mt-1">Selamat datang, <b><?= htmlspecialchars($mhs['nama']) ?></b></p>
            </div>
            <div class="flex gap-3">
                <a href="ganti_password.php" class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded font-medium transition">Ganti Password</a>
                <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded font-medium transition">Logout</a>
            </div>
        </div>

        <?= $pesan_upload ?>

        <div class="grid grid-cols-3 gap-6">
            
            <div class="col-span-1 space-y-6">
                <div class="bg-white border rounded-xl p-6 flex flex-col items-center text-center shadow-sm">
                    <h3 class="w-full text-left font-bold mb-6 text-gray-800 border-b pb-2">Profil Saya</h3>
                    <div class="w-24 h-24 bg-purple-100 rounded-full mb-4 overflow-hidden border-4 border-purple-200">
                        <?php if(!empty($mhs['foto1'])): ?>
                            <img src="uploads/<?= $mhs['foto1'] ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center text-3xl font-bold text-purple-600"><?= strtoupper(substr($mhs['nama'], 0, 2)) ?></div>
                        <?php endif; ?>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800"><?= $mhs['nama'] ?></h2>
                    <p class="text-gray-500 mb-4 text-sm font-medium">NIM: <?= $mhs['nim'] ?></p>
                    <span class="bg-blue-100 text-blue-800 px-4 py-1 rounded-full text-sm font-semibold block w-full"><?= $mhs['tipe'] ?></span>
                </div>

                <div class="bg-white border rounded-xl p-6 shadow-sm">
                    <h3 class="font-bold mb-4 text-gray-800 border-b pb-2">Panduan Pose</h3>
                    <img src="uploads/image_1.png" class="w-full rounded border">
                </div>
            </div>

            <div class="col-span-2 space-y-6">
                
                <div class="bg-white border rounded-xl p-6 shadow-sm">
                    <h3 class="font-bold mb-4 text-gray-800 border-b pb-2">Perekaman Wajah (Live Camera)</h3>
                    <div class="grid grid-cols-3 gap-4">
                        <?php 
                        $slots = ['foto1' => 'Depan', 'foto2' => 'Kiri', 'foto3' => 'Kanan'];
                        foreach($slots as $slot_key => $slot_name): 
                        ?>
                            <div class="border rounded-lg p-3 bg-gray-50 text-center flex flex-col justify-between">
                                <span class="text-xs font-bold uppercase text-gray-400 mb-2"><?= $slot_name ?></span>
                                <?php if(!empty($mhs[$slot_key])): ?>
                                    <img src="uploads/<?= $mhs[$slot_key] ?>" class="w-full h-24 object-cover rounded mb-2 border">
                                    <form method="POST"><input type="hidden" name="slot_foto" value="<?= $slot_key ?>">
                                        <button type="submit" name="hapus_foto" class="text-xs text-red-500 font-bold hover:underline">Hapus</button>
                                    </form>
                                <?php else: ?>
                                    <div id="preview-box-<?= $slot_key ?>" class="w-full h-24 border-2 border-dashed rounded mb-2 flex items-center justify-center bg-white overflow-hidden">
                                        <img id="preview-<?= $slot_key ?>" class="hidden w-full h-full object-cover">
                                        <span class="text-[10px] text-gray-400">Kosong</span>
                                    </div>
                                    <button type="button" onclick="openCamera('<?= $slot_key ?>')" class="bg-blue-50 text-blue-600 text-xs py-1 rounded font-bold mb-1">Kamera</button>
                                    <form method="POST">
                                        <input type="hidden" name="slot_foto" value="<?= $slot_key ?>">
                                        <input type="hidden" name="image_base64" id="base64-<?= $slot_key ?>">
                                        <button type="submit" name="upload_foto_kamera" class="w-full bg-gray-800 text-white text-[10px] py-1 rounded">Simpan</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="bg-white border rounded-xl p-6 shadow-sm">
                    <div class="flex justify-between items-center mb-4 border-b pb-2">
                        <h3 class="font-bold text-gray-800">Riwayat Masuk Dining (Semester Ini)</h3>
                        <span class="text-xs bg-gray-100 px-2 py-1 rounded text-gray-500 font-bold"><?= $total_riwayat ?> Total</span>
                    </div>

                    <?php if($total_riwayat > 0): ?>
                        <div class="space-y-2">
                            <?php 
                            $count = 0;
                            while($hadir = mysqli_fetch_assoc($query_semua_hadir)): 
                                $count++;
                                // Jika sudah lebih dari 5, kita masukkan ke div hidden
                                if($count == 6): echo '<div id="extra-history" class="hidden space-y-2 mt-2 border-t pt-2">'; endif;
                            ?>
                                <div class="flex justify-between items-center p-3 <?= $count <= 5 ? 'bg-green-50' : 'bg-gray-50' ?> rounded-lg border border-gray-100">
                                    <div class="flex items-center gap-3">
                                        <div class="w-2 h-2 <?= $count <= 5 ? 'bg-green-500' : 'bg-gray-400' ?> rounded-full"></div>
                                        <span class="text-sm font-semibold text-gray-700">Akses Diterima</span>
                                    </div>
                                    <span class="text-xs text-gray-500 font-mono">
                                        <?= date('d M Y | H:i:s', strtotime($hadir['waktu_scan'])) ?>
                                    </span>
                                </div>
                            <?php endwhile; ?>
                            
                            <?php if($total_riwayat > 5): ?>
                                </div> <button type="button" onclick="toggleHistory()" class="w-full mt-4 flex flex-col items-center group">
                                    <span id="text-toggle" class="text-[10px] font-bold text-gray-400 group-hover:text-purple-600 transition">LIHAT SEMUA RIWAYAT</span>
                                    <svg id="arrow-icon" class="w-6 h-6 text-gray-300 group-hover:text-purple-600 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="p-8 text-center text-gray-400 text-sm italic">Belum ada riwayat kunjungan.</div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>

    <div id="camera-modal" class="hidden fixed inset-0 bg-black/80 backdrop-blur flex items-center justify-center z-50">
        <div class="bg-white p-4 rounded-xl max-w-sm w-full">
            <video id="camera-stream" autoplay playsinline class="w-full rounded-lg bg-black scale-x-[-1]"></video>
            <canvas id="camera-canvas" class="hidden"></canvas>
            <div class="flex gap-2 mt-4">
                <button onclick="closeCamera()" class="flex-1 py-2 bg-gray-100 rounded-lg font-bold">Batal</button>
                <button onclick="takeSnapshot()" class="flex-1 py-2 bg-blue-600 text-white rounded-lg font-bold">Jepret</button>
            </div>
        </div>
    </div>

    <script>
        // JS RIWAYAT
        function toggleHistory() {
            const extra = document.getElementById('extra-history');
            const arrow = document.getElementById('arrow-icon');
            const text = document.getElementById('text-toggle');

            if (extra.classList.contains('hidden')) {
                extra.classList.remove('hidden');
                arrow.classList.add('rotate-180');
                text.innerText = "SEMBUNYIKAN";
            } else {
                extra.classList.add('hidden');
                arrow.classList.remove('rotate-180');
                text.innerText = "LIHAT SEMUA RIWAYAT";
            }
        }

        // JS KAMERA (Tetap sama)
        let video = document.getElementById('camera-stream');
        let canvas = document.getElementById('camera-canvas');
        let stream = null; let activeSlot = null;

        function openCamera(slotId) {
            activeSlot = slotId;
            document.getElementById('camera-modal').classList.remove('hidden');
            navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } })
                .then(s => { stream = s; video.srcObject = stream; });
        }

        function takeSnapshot() {
            canvas.width = video.videoWidth; canvas.height = video.videoHeight;
            let ctx = canvas.getContext('2d');
            ctx.translate(canvas.width, 0); ctx.scale(-1, 1);
            ctx.drawImage(video, 0, 0);
            let data = canvas.toDataURL('image/png');
            document.getElementById('base64-' + activeSlot).value = data;
            document.getElementById('preview-' + activeSlot).src = data;
            document.getElementById('preview-' + activeSlot).classList.remove('hidden');
            closeCamera();
        }

        function closeCamera() {
            if(stream) stream.getTracks().forEach(t => t.stop());
            document.getElementById('camera-modal').classList.add('hidden');
        }
    </script>
</body>
</html>