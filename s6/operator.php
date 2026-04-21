<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ATUR ZONA WAKTU
date_default_timezone_set('Asia/Makassar'); // WITA

require 'koneksi.php';

// Cek login
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'Operator' && $_SESSION['role'] != 'Admin')) { 
    header("Location: index.php"); 
    exit; 
}

$tanggal_hari_ini = date('Y-m-d');
$waktu_sekarang = date('Y-m-d H:i:s'); 

// Tangkap sesi saat ini
$sesi_aktif = isset($_POST['sesi_makan']) ? $_POST['sesi_makan'] : (isset($_POST['sesi_makan_hidden']) ? $_POST['sesi_makan_hidden'] : 'Pagi');

$scan_nama = "-";
$scan_nim = "-";
$scan_foto = "";
$status_bg = "bg-gray-100 text-gray-500";
$status_text = "Menunggu Scan...";

// === LOGIKA SCAN MANUAL ===
if (isset($_POST['scan_nim_manual'])) {
    $nim_scan = mysqli_real_escape_string($conn, $_POST['nim']);
    $sesi_aktif = mysqli_real_escape_string($conn, $_POST['sesi_makan_hidden']);
    prosesAbsen($conn, $nim_scan, $sesi_aktif, $tanggal_hari_ini, $waktu_sekarang);
}

// === LOGIKA PENGENALAN WAJAH (DARI KAMERA) ===
if (isset($_POST['scan_wajah'])) {
    $gambar_base64 = $_POST['foto_wajah']; 
    $sesi_aktif = mysqli_real_escape_string($conn, $_POST['sesi_makan_hidden_kamera']);
    
    // -------------------------------------------------------------------------
    // DI SINI TEMPAT INTEGRASI AI ANDA NANTI
    // -------------------------------------------------------------------------
    
    $status_bg = "bg-blue-100 text-blue-700 border border-blue-300";
    $status_text = "Sistem otomatis menangkap foto! Menunggu AI...";
}

// FUNGSI UNTUK MEMPROSES ABSENSI
function prosesAbsen($conn, $nim, $sesi, $tgl, $waktu) {
    global $scan_nama, $scan_nim, $scan_foto, $status_bg, $status_text;
    
    $cek_mhs = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim='$nim'");
    if (mysqli_num_rows($cek_mhs) > 0) {
        $mhs = mysqli_fetch_assoc($cek_mhs);
        $scan_nama = $mhs['nama'];
        $scan_nim = $mhs['nim'];
        $scan_foto = isset($mhs['foto1']) ? $mhs['foto1'] : '';

        $cek_hadir = mysqli_query($conn, "SELECT * FROM kehadiran WHERE nim='$nim' AND sesi_makan='$sesi' AND DATE(waktu_scan)='$tgl'");
        if (mysqli_num_rows($cek_hadir) > 0) {
            $status_bg = "bg-orange-100 text-orange-700 border border-orange-300";
            $status_text = "Telah di-Scan (Makan $sesi)";
        } else {
            $insert = mysqli_query($conn, "INSERT INTO kehadiran (nim, waktu_scan, sesi_makan) VALUES ('$nim', '$waktu', '$sesi')");
            if ($insert) {
                $status_bg = "bg-green-100 text-green-700 border border-green-300";
                $status_text = "Akses Diterima ($sesi)";
            }
        }
    } else {
        $scan_nim = $nim;
        $status_bg = "bg-red-100 text-red-700 border border-red-300";
        $status_text = "NIM Tidak Terdaftar!";
    }
}

// Ambil statistik
$query_asrama = mysqli_query($conn, "SELECT COUNT(*) as total FROM mahasiswa WHERE tipe='Asrama'");
$total_asrama = $query_asrama ? mysqli_fetch_assoc($query_asrama)['total'] : 0;

$query_outsider = mysqli_query($conn, "SELECT COUNT(*) as total FROM mahasiswa WHERE tipe='Outsider'");
$total_outsider = $query_outsider ? mysqli_fetch_assoc($query_outsider)['total'] : 0;

$query_hadir_sesi = mysqli_query($conn, "SELECT COUNT(*) as total FROM kehadiran WHERE sesi_makan='$sesi_aktif' AND DATE(waktu_scan)='$tanggal_hari_ini'");
$total_hadir_sesi = $query_hadir_sesi ? mysqli_fetch_assoc($query_hadir_sesi)['total'] : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operator - Sistem Identifikasi Dining</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen p-6 font-sans">

    <div class="max-w-6xl mx-auto space-y-6">
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="bg-blue-600 p-2 rounded-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-gray-800 leading-tight">Sistem Identifikasi Dining</h1>
                    <p class="text-sm text-gray-500">Mode Operator (Multi-Face Ready)</p>
                </div>
            </div>
            <div class="flex gap-3">
                <a href="ganti_password.php" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold transition">Ganti Password</a>
                <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">Logout</a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                    
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="font-bold text-gray-800 text-lg">Live Face Detection</h2>
                        
                        <div class="flex items-center gap-4">
                            <form method="POST" id="formSesi">
                                <select name="sesi_makan" onchange="document.getElementById('formSesi').submit()" class="text-sm font-bold bg-gray-50 border border-gray-200 text-blue-700 rounded-lg px-3 py-1 cursor-pointer">
                                    <option value="Pagi" <?= $sesi_aktif == 'Pagi' ? 'selected' : '' ?>>Sesi: Pagi</option>
                                    <option value="Siang" <?= $sesi_aktif == 'Siang' ? 'selected' : '' ?>>Sesi: Siang</option>
                                    <option value="Malam" <?= $sesi_aktif == 'Malam' ? 'selected' : '' ?>>Sesi: Malam</option>
                                </select>
                            </form>
                            <div class="flex items-center gap-2 px-3 py-1 rounded-full border border-gray-200 bg-gray-50" id="badge_status_kamera">
                                <span id="status_kamera_dot" class="w-2.5 h-2.5 bg-gray-500 rounded-full"></span>
                                <span id="status_kamera" class="text-sm text-gray-600 font-semibold">Kamera Nonaktif</span>
                            </div>
                        </div>
                    </div>

                    <div class="w-full aspect-video bg-[#0b1120] rounded-xl flex flex-col items-center justify-center text-gray-500 relative overflow-hidden mb-4 border border-gray-800 shadow-inner">
                        
                        <video id="webcam" autoplay playsinline class="w-full h-full object-cover hidden z-10 scale-x-[-1]"></video>
                        
                        <div id="placeholder_kamera" class="z-0 flex flex-col items-center">
                            <svg class="w-12 h-12 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <p class="text-sm">Klik 'Aktifkan Kamera' di bawah</p>
                        </div>
                        
                        <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px] pointer-events-none z-0"></div>
                    </div>

                    <canvas id="canvas" class="hidden"></canvas>

                    <form id="form_kamera" method="POST" class="hidden">
                        <input type="hidden" name="scan_wajah" value="1">
                        <input type="hidden" name="sesi_makan_hidden_kamera" value="<?= $sesi_aktif ?>">
                        <input type="hidden" name="foto_wajah" id="input_foto_wajah">
                    </form>

                    <div class="flex gap-4">
                        <button id="btn_kamera" onclick="toggleKamera()" type="button" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-4 rounded-lg w-1/3 transition flex flex-col items-center justify-center">
                            <span id="text_btn_kamera">Aktifkan Kamera</span>
                        </button>
                        
                        <form method="POST" id="form_scan_manual" class="flex gap-2 w-2/3">
                            <input type="hidden" name="sesi_makan_hidden" value="<?= $sesi_aktif ?>">
                            <input type="text" name="nim" id="input_nim" placeholder="Input NIM manual jika kamera bermasalah..." autocomplete="off" autofocus
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                            <button type="submit" name="scan_nim_manual" class="bg-[#0f172a] hover:bg-gray-800 text-white font-semibold px-8 py-2.5 rounded-lg transition">
                                Submit
                            </button>
                        </form>
                    </div>

                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col items-center text-center">
                    <h3 class="font-bold text-gray-800 w-full text-left mb-6 border-b pb-2">Hasil Scan Terakhir</h3>
                    <div class="w-24 h-24 bg-gray-200 rounded-full mb-4 flex items-center justify-center overflow-hidden border-4 border-white shadow">
                        <?php if(!empty($scan_foto) && file_exists('uploads/' . $scan_foto)): ?>
                            <img src="uploads/<?= $scan_foto ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <svg class="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                        <?php endif; ?>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800 mb-1"><?= $scan_nama ?></h2>
                    <p class="text-sm text-gray-500 mb-6">NIM: <?= $scan_nim ?></p>
                    <div class="w-full py-2.5 px-4 rounded-full text-sm font-bold <?= $status_bg ?> transition-colors duration-300">
                        <?= $status_text ?>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">Statistik Sistem</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center p-2 hover:bg-gray-50 rounded">
                            <span class="text-gray-600 text-sm">Hadir Sesi Ini (<?= $sesi_aktif ?>)</span>
                            <span class="bg-green-100 text-green-700 font-bold px-3 py-1 rounded-md text-sm"><?= $total_hadir_sesi ?></span>
                        </div>
                        <div class="flex justify-between items-center p-2 hover:bg-gray-50 rounded">
                            <span class="text-gray-600 text-sm">Asrama</span>
                            <span class="bg-blue-100 text-blue-700 font-bold px-3 py-1 rounded-md text-sm"><?= $total_asrama ?></span>
                        </div>
                        <div class="flex justify-between items-center p-2 hover:bg-gray-50 rounded">
                            <span class="text-gray-600 text-sm">Outsider</span>
                            <span class="bg-blue-100 text-blue-700 font-bold px-3 py-1 rounded-md text-sm"><?= $total_outsider ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const video = document.getElementById('webcam');
        const canvas = document.getElementById('canvas');
        const context = canvas.getContext('2d');
        let stream = null;
        let isCameraActive = false;

        // FUNGSI UNTUK TOMBOL ON/OFF KAMERA
        async function toggleKamera() {
            if (!isCameraActive) {
                // NYALAKAN KAMERA
                try {
                    stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } });
                    video.srcObject = stream;
                    video.classList.remove('hidden');
                    document.getElementById('placeholder_kamera').classList.add('hidden');
                    
                    // Update UI Status (Indikator Hijau)
                    document.getElementById('status_kamera').innerHTML = "Kamera Standby";
                    document.getElementById('status_kamera').classList.replace('text-gray-600', 'text-green-700');
                    document.getElementById('badge_status_kamera').classList.replace('bg-gray-50', 'bg-green-50');
                    document.getElementById('badge_status_kamera').classList.replace('border-gray-200', 'border-green-200');
                    document.getElementById('status_kamera_dot').classList.replace('bg-gray-500', 'bg-green-500');
                    document.getElementById('status_kamera_dot').classList.add('animate-pulse');
                    
                    // Ubah tombol jadi "Matikan Kamera" (Warna Merah)
                    const btn = document.getElementById('btn_kamera');
                    document.getElementById('text_btn_kamera').innerText = "Matikan Kamera";
                    btn.classList.replace('bg-blue-600', 'bg-red-600'); 
                    btn.classList.replace('hover:bg-blue-700', 'hover:bg-red-700');
                    
                    isCameraActive = true;
                } catch (err) {
                    alert("Gagal mengakses kamera. Pastikan ada izin kamera di browser Anda.");
                }
            } else {
                // MATIKAN KAMERA
                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                    stream = null;
                }
                video.classList.add('hidden');
                document.getElementById('placeholder_kamera').classList.remove('hidden');

                // Update UI Status (Indikator Abu-abu)
                document.getElementById('status_kamera').innerHTML = "Kamera Nonaktif";
                document.getElementById('status_kamera').classList.replace('text-green-700', 'text-gray-600');
                document.getElementById('badge_status_kamera').classList.replace('bg-green-50', 'bg-gray-50');
                document.getElementById('badge_status_kamera').classList.replace('border-green-200', 'border-gray-200');
                document.getElementById('status_kamera_dot').classList.replace('bg-green-500', 'bg-gray-500');
                document.getElementById('status_kamera_dot').classList.remove('animate-pulse');

                // Ubah tombol jadi "Aktifkan Kamera" (Warna Biru)
                const btn = document.getElementById('btn_kamera');
                document.getElementById('text_btn_kamera').innerText = "Aktifkan Kamera";
                btn.classList.replace('bg-red-600', 'bg-blue-600');
                btn.classList.replace('hover:bg-red-700', 'hover:bg-blue-700');

                isCameraActive = false;
            }
        }

        // ====================================================================
        // FUNGSI INI YANG AKAN DIPANGGIL OLEH SISTEM AI ANDA NANTINYA
        // ====================================================================
        function sistemAutoFoto() {
            if (!isCameraActive || !stream) {
                console.log("Kamera belum aktif, tidak bisa memotret!");
                return;
            }

            // Atur resolusi canvas
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            
            // Gambar dari video ke canvas
            context.translate(canvas.width, 0);
            context.scale(-1, 1);
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            
            // Konversi menjadi string Base64
            const imageData = canvas.toDataURL('image/jpeg', 0.8);
            
            // Matikan kamera sebentar agar proses submit lancar (opsional)
            stream.getTracks().forEach(track => track.stop());

            // Submit ke PHP
            document.getElementById('input_foto_wajah').value = imageData;
            document.getElementById('form_kamera').submit();
        }

    </script>
</body>
</html>