<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'koneksi.php';

// Pastikan hanya Admin yang bisa mengakses
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') { 
    header("Location: index.php"); 
    exit; 
}

// Cek apakah ada ID yang dikirim dari tombol Hapus
if (isset($_GET['id']) && isset($_GET['user_id'])) {
    $id_mahasiswa = $_GET['id'];
    $user_id = $_GET['user_id'];

    // 1. Hapus data profil di tabel mahasiswa
    $query_mhs = "DELETE FROM mahasiswa WHERE id='$id_mahasiswa'";
    $hapus_mhs = mysqli_query($conn, $query_mhs);

    if ($hapus_mhs) {
        // 2. Jika profil berhasil dihapus, hapus juga akun login di tabel users
        $query_user = "DELETE FROM users WHERE id='$user_id'";
        $hapus_user = mysqli_query($conn, $query_user);
        
        if ($hapus_user) {
            // Munculkan pesan sukses dan kembalikan ke halaman admin
            echo "<script>
                    alert('Data mahasiswa beserta akun loginnya berhasil dihapus!');
                    window.location.href='admin.php';
                  </script>";
        } else {
            echo "Gagal menghapus akun user: " . mysqli_error($conn);
        }
    } else {
        echo "Gagal menghapus data profil mahasiswa: " . mysqli_error($conn);
    }
} else {
    // Jika tidak ada ID yang dikirim, kembalikan ke halaman admin
    header("Location: admin.php");
    exit;
}
?>