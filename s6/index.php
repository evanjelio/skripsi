<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'koneksi.php'; // koneksi.php sudah memiliki session_start()

// Jika user sudah login, arahkan langsung ke halamannya (jangan suruh login lagi)
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'Admin') header("Location: admin.php");
    else if ($_SESSION['role'] == 'Operator') header("Location: operator.php");
    else header("Location: mahasiswa.php");
    exit;
}

$error = '';

if (isset($_POST['login'])) {
    $role = $_POST['role'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek kecocokan data di database
    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password' AND role='$role'");
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        
        // Daftarkan ke Session
        $_SESSION['user_id'] = $data['id'];
        $_SESSION['role'] = $data['role'];
        $_SESSION['username'] = $data['username'];

        // Arahkan sesuai Role
        if ($role == 'Admin') {
            header("Location: admin.php");
        } else if ($role == 'Operator') {
            header("Location: operator.php");
        } else {
            header("Location: mahasiswa.php");
        }
        exit;
    } else {
        $error = "Username, password, atau role salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistem Identifikasi Dining</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 h-screen flex items-center justify-center p-6">
    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md border">
        
        <div class="flex justify-center mb-4">
            <div class="bg-blue-600 text-white p-4 rounded-full shadow-sm">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
            </div>
        </div>
        
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-1">Sistem Dining</h2>
        <p class="text-gray-500 text-center mb-6 text-sm">Silakan login untuk mengakses sistem</p>

        <?php if($error != ''): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm text-center font-medium">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1 text-gray-600">Masuk Sebagai</label>
                <select name="role" class="w-full bg-gray-50 border border-gray-300 rounded-lg p-2.5 outline-none focus:border-blue-500 transition cursor-pointer">
                    <option value="Admin">Admin</option>
                    <option value="Operator">Operator</option>
                    <option value="Mahasiswa" selected>Mahasiswa</option>
                </select>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1 text-gray-600">Username / NIM</label>
                <input type="text" name="username" placeholder="Masukkan username" required class="w-full bg-gray-50 border border-gray-300 rounded-lg p-2.5 outline-none focus:border-blue-500 transition">
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-medium mb-1 text-gray-600">Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required class="w-full bg-gray-50 border border-gray-300 rounded-lg p-2.5 outline-none focus:border-blue-500 transition">
            </div>
            
            <button type="submit" name="login" class="w-full bg-[#0a0f24] hover:bg-blue-900 text-white font-semibold py-2.5 rounded-lg transition shadow-sm">
                Login ke Sistem
            </button>
        </form>
    </div>
</body>
</html>