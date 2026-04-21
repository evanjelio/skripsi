<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Panggil file koneksi
require 'koneksi.php';

// Pastikan hanya Admin yang bisa mengakses halaman ini
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') { 
    header("Location: index.php"); 
    exit; 
}

// Cek apakah ada 'nim' di URL
if (!isset($_GET['nim']) || empty($_GET['nim'])) {
    die("<div style='padding: 20px; font-family: sans-serif;'><h2>Error:</h2><p>NIM tidak ditemukan. Silakan kembali ke <a href='admin.php'>halaman Admin</a>.</p></div>");
}

$nim = mysqli_real_escape_string($conn, $_GET['nim']);

// 1. QUERY MAHASISWA
$query_mhs = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim = '$nim'");
if (!$query_mhs) {
    die("Error Database Mahasiswa: " . mysqli_error($conn));
}

if (mysqli_num_rows($query_mhs) == 0) {
    die("<div style='padding: 20px; font-family: sans-serif;'><h2>Peringatan:</h2><p>Data mahasiswa dengan NIM $nim tidak ditemukan. <a href='admin.php'>Kembali</a></p></div>");
}

$mhs = mysqli_fetch_assoc($query_mhs);

// 2. QUERY RIWAYAT
$query_riwayat = mysqli_query($conn, "SELECT * FROM kehadiran WHERE nim = '$nim' ORDER BY waktu_scan DESC");
if (!$query_riwayat) {
    die("Error Database Kehadiran: " . mysqli_error($conn));
}

$total_makan = mysqli_num_rows($query_riwayat);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil - <?= htmlspecialchars($mhs['nama']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-8 font-sans">

    <div class="max-w-5xl mx-auto space-y-6">
        
        <a href="admin.php" class="inline-flex items-center gap-2 bg-white hover:bg-gray-100 text-gray-700 px-4 py-2 rounded-lg border shadow-sm font-semibold transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Dashboard
        </a>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
            
            <div class="bg-white p-6 rounded-xl border shadow-sm flex flex-col items-center h-fit">
                <div class="w-24 h-24 bg-blue-100 text-blue-500 rounded-full mb-4 flex items-center justify-center border-4 border-white shadow-sm">
                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                </div>
                
                <h2 class="text-xl font-bold text-gray-800 text-center"><?= htmlspecialchars($mhs['nama']) ?></h2>
                <p class="text-gray-500 font-mono mt-1"><?= htmlspecialchars($mhs['nim']) ?></p>

                <div class="w-full space-y-3 mt-6 border-t pt-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Tempat Tinggal</span>
                        <span class="font-semibold text-gray-800"><?= htmlspecialchars($mhs['tipe']) ?></span>
                    </div>
                    <div class="flex justify-between text-sm items-center">
                        <span class="text-gray-500">Total Scan</span>
                        <span class="font-bold bg-blue-100 text-blue-700 px-3 py-1 rounded-full"><?= $total_makan ?> kali</span>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl border shadow-sm md:col-span-2">
                <h3 class="font-bold text-gray-800 text-lg mb-4 border-b pb-2">Riwayat Kunjungan Dining</h3>

                <div class="overflow-x-auto rounded-lg border">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50 text-gray-600 text-sm">
                            <tr>
                                <th class="px-4 py-3 border-b">No</th>
                                <th class="px-4 py-3 border-b">Tanggal</th>
                                <th class="px-4 py-3 border-b">Waktu Scan</th>
                                <th class="px-4 py-3 border-b">Sesi Makan</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            <?php if ($total_makan > 0): ?>
                                <?php $no = 1; while($row = mysqli_fetch_assoc($query_riwayat)): ?>
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-4 py-3 text-gray-500"><?= $no++ ?></td>
                                        <td class="px-4 py-3 font-medium text-gray-800">
                                            <?= date('d M Y', strtotime($row['waktu_scan'])) ?>
                                        </td>
                                        <td class="px-4 py-3 text-gray-600 font-mono">
                                            <?= date('H:i:s', strtotime($row['waktu_scan'])) ?> WITA
                                        </td>
                                        <td class="px-4 py-3">
                                            <?php 
                                                // Cek apakah ada kolom sesi_makan di database
                                                $sesi = isset($row['sesi_makan']) ? $row['sesi_makan'] : 'Tidak diketahui';
                                                
                                                if ($sesi == 'Pagi') {
                                                    echo "<span class='bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold'>Pagi</span>";
                                                } elseif ($sesi == 'Siang') {
                                                    echo "<span class='bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs font-bold'>Siang</span>";
                                                } elseif ($sesi == 'Malam') {
                                                    echo "<span class='bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-xs font-bold'>Malam</span>";
                                                } else {
                                                    echo "<span class='bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs font-bold'>$sesi</span>";
                                                }
                                            ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-gray-500 italic">
                                        Mahasiswa ini belum pernah melakukan scan kehadiran.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

</body>
</html>