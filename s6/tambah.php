<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'koneksi.php';

// Pastikan hanya Admin yang bisa mengakses halaman ini
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') { 
    header("Location: index.php"); 
    exit; 
}

$pesan = '';

if (isset($_POST['simpan'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $tipe = $_POST['tipe']; // Hanya Asrama atau Outsider
    
    // Cek apakah NIM sudah ada di database agar tidak ganda
    $cek_nim = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim='$nim'");
    
    if (mysqli_num_rows($cek_nim) > 0) {
        $pesan = "NIM tersebut sudah terdaftar di sistem!";
    } else {
        // 1. Buat akun login di tabel users dengan password default 'unklab123'
        $query_user = "INSERT INTO users (username, password, role) VALUES ('$nim', 'unklab123', 'Mahasiswa')";
        
        if (mysqli_query($conn, $query_user)) {
            // Ambil ID dari user yang baru saja dibuat
            $user_id = mysqli_insert_id($conn);
            
            // 2. Masukkan data profil ke tabel mahasiswa
            $query_mhs = "INSERT INTO mahasiswa (nim, nama, tipe, user_id) VALUES ('$nim', '$nama', '$tipe', '$user_id')";
            
            if (mysqli_query($conn, $query_mhs)) {
                echo "<script>
                        alert('Mahasiswa berhasil ditambahkan! Password default: unklab123');
                        window.location.href='admin.php';
                      </script>";
                exit;
            } else {
                $pesan = "Gagal menyimpan data mahasiswa: " . mysqli_error($conn);
            }
        } else {
            $pesan = "Gagal membuat akun login: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen p-6">
    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md border">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Tambah Mahasiswa</h2>
            <p class="text-gray-500 text-sm mt-1">Masukkan data mahasiswa baru ke dalam sistem.</p>
        </div>

        <?php if ($pesan != ''): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?= $pesan ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1 text-gray-600">NIM</label>
                <input type="text" name="nim" required placeholder="Contoh: 10501234" class="w-full bg-gray-50 border border-gray-300 rounded-lg p-2.5 outline-none focus:border-blue-500">
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1 text-gray-600">Nama Lengkap</label>
                <input type="text" name="nama" required placeholder="Masukkan nama lengkap" class="w-full bg-gray-50 border border-gray-300 rounded-lg p-2.5 outline-none focus:border-blue-500">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium mb-1 text-gray-600">Tipe Tempat Tinggal</label>
                <select name="tipe" required class="w-full bg-gray-50 border border-gray-300 rounded-lg p-2.5 outline-none focus:border-blue-500">
                    <option value="" disabled selected>Pilih status tempat tinggal...</option>
                    <option value="Asrama">Asrama</option>
                    <option value="Outsider">Outsider</option>
                </select>
            </div>

            <div class="flex gap-4">
                <a href="admin.php" class="flex-1 text-center bg-gray-200 text-gray-800 font-semibold py-2.5 rounded-lg hover:bg-gray-300 transition block">Batal</a>
                <button type="submit" name="simpan" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition">Simpan Data</button>
            </div>
        </form>
    </div>
</body>
</html>