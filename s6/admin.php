<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'koneksi.php';

// Pastikan hanya Admin yang bisa mengakses halaman ini
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') { 
    header("Location: index.php"); 
    exit; 
}

// MENGAMBIL DATA MAHASISWA + RIWAYAT TERAKHIR SCAN (Buku Tamu)
$query_mhs = "SELECT m.*, MAX(k.waktu_scan) as kunjungan_terakhir 
              FROM mahasiswa m 
              LEFT JOIN kehadiran k ON m.nim = k.nim 
              GROUP BY m.id 
              ORDER BY m.nim ASC";
$mahasiswa = mysqli_query($conn, $query_mhs);

$total = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM mahasiswa"));
$asrama = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM mahasiswa WHERE tipe='Asrama'"));
$outsider = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM mahasiswa WHERE tipe='Outsider'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-8">
    <div class="max-w-7xl mx-auto">
        
        <div class="flex justify-between items-center mb-8 border-b pb-4">
            <div>
                <h1 class="text-3xl font-bold text-blue-600">Dashboard Admin</h1>
                <p class="text-gray-500">Sistem Identifikasi Dining</p>
            </div>
            
            <div class="flex gap-3">
                <a href="ganti_password.php" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded font-medium transition">Ganti Password</a>
                <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded font-medium transition">Logout</a>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl border shadow-sm">
                <p class="text-gray-500 font-semibold mb-2">Total Mahasiswa</p>
                <h2 class="text-3xl font-bold"><?= $total ?></h2>
            </div>
            <div class="bg-white p-6 rounded-xl border shadow-sm">
                <p class="text-gray-500 font-semibold mb-2">Asrama</p>
                <h2 class="text-3xl font-bold text-blue-600"><?= $asrama ?></h2>
            </div>
            <div class="bg-white p-6 rounded-xl border shadow-sm">
                <p class="text-gray-500 font-semibold mb-2">Outsiders</p>
                <h2 class="text-3xl font-bold text-green-600"><?= $outsider ?></h2>
            </div>
        </div>

        <div class="bg-white rounded-xl border p-6 shadow-sm">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-xl font-bold">Data Mahasiswa & Riwayat Dining</h3>
                    <p class="text-gray-500 text-sm">Daftar mahasiswa beserta waktu kunjungan terakhir</p>
                </div>
                <a href="tambah.php" class="bg-[#0a0f24] hover:bg-blue-900 text-white px-4 py-2 rounded inline-block transition">Tambah Mahasiswa</a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-50">
                            <th class="py-3 px-4">NIM</th>
                            <th class="py-3 px-4">Nama</th>
                            <th class="py-3 px-4">Tempat Tinggal</th>
                            <th class="py-3 px-4">Terakhir Hadir</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($mahasiswa)): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3 px-4 font-medium text-gray-700"><?= htmlspecialchars($row['nim']) ?></td>
                            
                            <td class="py-3 px-4">
                                <a href="detail_mahasiswa.php?nim=<?= urlencode($row['nim']); ?>" class="text-blue-600 hover:text-blue-800 hover:underline font-semibold transition-colors duration-200">
                                    <?= htmlspecialchars($row['nama']) ?>
                                </a>
                            </td>
                            
                            <td class="py-3 px-4">
                                <?php 
                                if($row['tipe'] == 'Asrama') {
                                    echo "<span class='bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-semibold'>Asrama</span>";
                                } else {
                                    echo "<span class='bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold'>Outsider</span>";
                                }
                                ?>
                            </td>
                            <td class="py-3 px-4">
                                <?php 
                                if($row['kunjungan_terakhir']) {
                                    echo date('d M Y, H:i', strtotime($row['kunjungan_terakhir']));
                                } else {
                                    echo "<span class='text-gray-400 italic text-sm'>Belum pernah</span>";
                                }
                                ?>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <a href="hapus.php?id=<?= $row['id'] ?>&user_id=<?= $row['user_id'] ?>" class="text-red-600 hover:underline font-medium" onclick="return confirm('Yakin ingin menghapus data <?= htmlspecialchars($row['nama']) ?>?');">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
        </div>
    </div>
</body>
</html>