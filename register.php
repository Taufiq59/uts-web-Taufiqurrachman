<?php
require_once 'config/koneksi.php';

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if ($password !== $confirm) {
        $error_msg = "Konfirmasi password tidak sesuai!";
    } else {
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);
        
        $cek_user = mysqli_query($koneksi, "SELECT username FROM users WHERE username = '$username'");
        if (mysqli_num_rows($cek_user) > 0) {
            $error_msg = "Username sudah digunakan!";
        } else {
            $query = "INSERT INTO users (username, password, nama_lengkap, email) 
                      VALUES ('$username', '$password_hashed', '$nama', '$email')";
            
            if (mysqli_query($koneksi, $query)) {
                echo "<script>alert('Registrasi Berhasil! Silakan Login.'); window.location='index.php';</script>";
            } else {
                $error_msg = "Terjadi kesalahan sistem.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pegawai - Warehouse System</title>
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
            background-image: linear-gradient(rgba(15, 23, 42, 0.85), rgba(15, 23, 42, 0.85)), 
                              url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .register-box {
            background: var(--card-bg);
            backdrop-filter: blur(12px);
            padding: 40px;
            border-radius: 20px;
            width: 100%;
            max-width: 450px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.6s ease-out;
        }

        h2 {
            color: white;
            text-align: center;
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 8px;
            letter-spacing: -1px;
        }

        .subtitle {
            color: #94a3b8;
            text-align: center;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group { margin-bottom: 15px; }

        input {
            width: 100%;
            padding: 12px 16px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid #334155;
            border-radius: 10px;
            color: white;
            font-size: 15px;
            transition: all 0.3s;
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.1);
        }

        .btn-register {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            border-radius: 10px;
            color: #0f172a;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(56, 189, 248, 0.4);
        }

        .alert-error {
            background: rgba(244, 63, 94, 0.1);
            border: 1px solid #f43f5e;
            color: #fb7185;
            padding: 10px;
            border-radius: 8px;
            font-size: 13px;
            text-align: center;
            margin-bottom: 15px;
        }

        .separator {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 20px 0;
            color: #64748b;
            font-size: 12px;
        }

        .separator::before, .separator::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #334155;
        }

        .separator::before { margin-right: 10px; }
        .separator::after { margin-left: 10px; }

        .btn-back {
            display: block;
            text-align: center;
            color: #94a3b8;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s;
        }

        .btn-back:hover { color: white; }
        .btn-back span { color: var(--primary); font-weight: 600; }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
		
		/* Tombol Login di Halaman Register (Mirror dari tombol Register di Login Page) */
.btn-back-login {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    padding: 14px;
    color: #f1f5f9;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.btn-back-login span {
    color: var(--primary);
    font-weight: 700;
    margin-left: 5px;
    transition: all 0.3s;
}

/* Efek Cahaya/Glow saat Hover */
.btn-back-login:hover {
    background: rgba(56, 189, 248, 0.1);
    border-color: var(--primary);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 0 20px rgba(56, 189, 248, 0.2);
}

/* Efek Kilat (Shine) */
.btn-back-login::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(
        120deg,
        transparent,
        rgba(255, 255, 255, 0.1),
        transparent
    );
    transition: 0.6s;
}

.btn-back-login:hover::before {
    left: 100%;
}

/* Animasi Panah */
.btn-back-login:hover span {
    margin-left: 10px;
}
    </style>
</head>
<body>

    <div class="register-box">
        <h2>Daftar Pegawai</h2>
        <p class="subtitle">Lengkapi data untuk akses sistem gudang</p>

        <?php if(isset($error_msg)) : ?>
            <div class="alert-error">
                <?= $error_msg; ?>
            </div>
        <?php endif; ?>
        
        <form action="" method="post">
            <div class="form-group">
                <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required>
            </div>

            <div class="form-group">
                <input type="text" name="username" placeholder="Username" required autocomplete="off">
            </div>

            <div class="form-group">
                <input type="email" name="email" placeholder="Email Pegawai" required>
            </div>
            
            <div class="form-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <div class="form-group">
                <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required>
            </div>
            
            <button type="submit" name="register" class="btn-register">Buat Akun Sekarang</button>
        </form>
        
        <<!-- Pemisah Teks -->
        <div class="separator">
            <span>Sudah punya akun?</span>
        </div>

        <!-- Tombol Login (Gaya sama dengan tombol register sebelumnya) -->
        <a href="index.php" class="btn-back-login">
            Masuk ke Sistem <span>→</span>
        </a>
    </div> <!-- Tutup register-box -->

</body>
</html>