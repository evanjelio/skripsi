<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'koneksi.php'; // koneksi.php sudah memuat session_start()

// Pastikan user sudah login
if (!isset($_SESSION['role'])) { 
    echo "<script>alert('Anda belum login!'); window.location.href='index.php';</script>";
    exit; 
}

$pesan = '';
$warna_pesan = '';

if (isset($_POST['ganti'])) {
    // Memastikan session username ada
    $username_aktif = isset($_SESSION['username']) ? $_SESSION['username'] : ''; 
    
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($username_aktif != '') {
        // Cek apakah password lama benar
        $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username_aktif' AND password='$password_lama'");
        
        if (mysqli_num_rows($cek) > 0) {
            if ($password_baru == $konfirmasi) {
                $update = mysqli_query($conn, "UPDATE users SET password='$password_baru' WHERE username='$username_aktif'");
                if ($update) {
                    $pesan = "Password berhasil diubah!";
                    $warna_pesan = "text-green-600 bg-green-100 border-green-400";
                } else {
                    $pesan = "Gagal mengubah password: " . mysqli_error($conn);
                    $warna_pesan = "text-red-600 bg-red-100 border-red-400";
                }
            } else {
                $pesan = "Password baru dan konfirmasi tidak cocok!";
                $warna_pesan = "text-red-600 bg-red-100 border-red-400";
            }
        } else {
            $pesan = "Password lama salah!";
            $warna_pesan = "text-red-600 bg-red-100 border-red-400";
        }
    } else {
        $pesan = "Gagal! Username Anda tidak terdeteksi oleh sistem.";
        $warna_pesan = "text-red-600 bg-red-100 border-red-400";
    }
}

// Menentukan link tombol 'Kembali' berdasarkan role
$link_kembali = ($_SESSION['role'] == 'Admin') ? 'admin.php' : 'operator.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ganti Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md border">
        <h2 class="text-2xl font-bold mb-2 text-gray-800">Ganti Password</h2>
        <p class="text-gray-500 mb-6 text-sm">Silakan perbarui password Anda secara berkala demi keamanan.</p>

        <?php if ($pesan != ''): ?>
            <div class="px-4 py-3 rounded border mb-4 <?= $warna_pesan ?>">
                <?= $pesan ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1 text-gray-600">Password Lama</label>
                <input type="password" name="password_lama" required class="w-full bg-gray-50 border border-gray-300 rounded-lg p-2.5 outline-none focus:border-blue-500">
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1 text-gray-600">Password Baru</label>
                <input type="password" name="password_baru" required class="w-full bg-gray-50 border border-gray-300 rounded-lg p-2.5 outline-none focus:border-blue-500">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium mb-1 text-gray-600">Konfirmasi Password Baru</label>
                <input type="password" name="konfirmasi" required class="w-full bg-gray-50 border border-gray-300 rounded-lg p-2.5 outline-none focus:border-blue-500">
            </div>

            <div class="flex gap-4">
                <a href="<?= $link_kembali ?>" class="flex-1 text-center bg-gray-200 text-gray-800 font-semibold py-2.5 rounded-lg hover:bg-gray-300 transition block">Kembali</a>
                <button type="submit" name="ganti" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition">Simpan</button>
            </div>
        </form>
    </div>
</body>
</html>