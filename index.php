<?php
session_start();
require_once 'config/koneksi.php';

if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['nama'] = $row['nama_lengkap'];
            
            // Menggunakan penanda sukses untuk memicu animasi JS sebelum redirect
            $login_success = true;
        }
    }
    if (!isset($login_success)) {
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Warehouse System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #38bdf8;
            --secondary: #818cf8;
            --bg: #0f172a;
            --card-bg: rgba(30, 41, 59, 0.7);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            background-image: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8)), 
                              url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        /* Loading Overlay (Hidden by Default) */
        #loading-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: var(--bg);
            z-index: 9999;
            display: none; /* Muncul saat login sukses */
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .loader-icon { font-size: 50px; margin-bottom: 20px; animation: pulse 1.5s infinite; }
        
        .progress-wrapper {
            width: 250px; height: 5px;
            background: #1e293b;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-bar {
            width: 0%; height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            box-shadow: 0 0 15px rgba(56, 189, 248, 0.5);
        }

        .login-box {
            background: var(--card-bg);
            backdrop-filter: blur(12px);
            padding: 40px;
            border-radius: 20px;
            width: 100%;
            max-width: 400px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: slideIn 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        h2 { color: white; text-align: center; font-size: 2rem; font-weight: 800; margin-bottom: 10px; letter-spacing: 2px; }
        .subtitle { color: #94a3b8; text-align: center; font-size: 14px; margin-bottom: 30px; }

        input {
            width: 100%; padding: 14px 16px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid #334155;
            border-radius: 12px; color: white;
            margin-bottom: 20px; transition: 0.3s;
        }

        input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.1); }

        .btn-login {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none; border-radius: 12px;
            color: #0f172a; font-weight: 700; cursor: pointer;
            transition: 0.3s;
        }

        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(56, 189, 248, 0.4); }

        .separator { display: flex; align-items: center; margin: 25px 0; color: #64748b; font-size: 13px; }
        .separator::before, .separator::after { content: ''; flex: 1; border-bottom: 1px solid #334155; }
        .separator::before { margin-right: 15px; } .separator::after { margin-left: 15px; }

        .btn-register {
            display: flex; align-items: center; justify-content: center;
            width: 100%; padding: 14px; color: var(--primary);
            text-decoration: none; font-weight: 700; font-size: 14px;
            border-radius: 12px; border: 1px solid rgba(56, 189, 248, 0.2);
            background: rgba(56, 189, 248, 0.05); transition: 0.3s;
        }

        .btn-register:hover { background: rgba(56, 189, 248, 0.15); border-color: var(--primary); color: #fff; }

        .alert-error {
            background: rgba(244, 63, 94, 0.1); border: 1px solid #f43f5e;
            color: #fb7185; padding: 12px; border-radius: 10px;
            font-size: 14px; text-align: center; margin-bottom: 20px;
            animation: shake 0.4s;
        }

        @keyframes slideIn { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes pulse { 0% { transform: scale(1); opacity: 1; } 50% { transform: scale(1.1); opacity: 0.7; } 100% { transform: scale(1); opacity: 1; } }
        @keyframes shake { 0%, 100% { transform: translateX(0); } 25% { transform: translateX(-5px); } 75% { transform: translateX(5px); } }
        @keyframes fillProgress { from { width: 0%; } to { width: 100%; } }
    </style>
</head>
<body>

    <!-- Overlay Loading (Hanya muncul jika login berhasil) -->
    <div id="loading-overlay">
        <div class="loader-icon">🔐</div>
        <h2 style="font-size: 1.5rem; margin-bottom: 5px;">Membuka Akses...</h2>
        <p style="color: #94a3b8; margin-bottom: 20px;">Menyiapkan lingkungan inventaris Anda.</p>
        <div class="progress-wrapper">
            <div class="progress-bar" id="p-bar"></div>
        </div>
    </div>

    <div class="login-box">
        <h2>G U D A N G</h2>
        <p class="subtitle">Sistem Manajemen Inventaris Terpadu</p>
        
        <?php if(isset($error)) : ?>
            <div class="alert-error">Akun tidak ditemukan atau password salah!</div>
        <?php endif; ?>
        
        <form action="" method="post">
            <input type="text" name="username" placeholder="Username" required autocomplete="off">
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login" class="btn-login">Masuk ke Sistem</button>
        </form>

        <div class="separator"><span>Belum terdaftar?</span></div>

        <a href="register.php" class="btn-register">Buat Akun Pegawai <span>&nbsp;→</span></a>
    </div>

    <script>
        // Jalankan animasi jika PHP mendeteksi login sukses
        <?php if(isset($login_success)) : ?>
            const overlay = document.getElementById('loading-overlay');
            const progressBar = document.getElementById('p-bar');
            
            overlay.style.display = 'flex';
            
            // Animasi progress bar manual via JS agar sinkron
            let width = 0;
            const interval = setInterval(() => {
                if (width >= 100) {
                    clearInterval(interval);
                    window.location.href = 'dashboard.php';
                } else {
                    width += 2; // Kecepatan loading
                    progressBar.style.width = width + '%';
                }
            }, 30); // Durasi total sekitar 1.5 - 2 detik
        <?php endif; ?>
    </script>
</body>
</html>