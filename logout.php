<?php
session_start();
// Menghapus sesi
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging Out...</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background-color: #0f172a;
            color: #f1f5f9;
            font-family: 'Inter', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }

        .container {
            text-align: center;
            animation: fadeIn 0.6s ease-out;
        }

        .loader-icon {
            font-size: 64px;
            margin-bottom: 20px;
            display: inline-block;
            filter: drop-shadow(0 0 10px rgba(56, 189, 248, 0.5));
            animation: float 2s ease-in-out infinite;
        }

        .progress-wrapper {
            width: 280px;
            height: 4px;
            background: #1e293b;
            border-radius: 20px;
            margin: 30px auto;
            overflow: hidden;
        }

        .progress-bar {
            width: 0%;
            height: 100%;
            background: linear-gradient(90deg, #38bdf8, #818cf8);
            box-shadow: 0 0 15px rgba(56, 189, 248, 0.6);
            animation: fillProgress 1.5s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        h2 { font-weight: 600; font-size: 1.6rem; letter-spacing: -0.5px; margin-bottom: 10px; }
        p { color: #64748b; font-size: 0.95rem; }

        @keyframes fillProgress { 0% { width: 0%; } 100% { width: 100%; } }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        @keyframes fadeIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
    </style>
</head>
<body>

    <div class="container">
        <div class="loader-icon">🔒</div>
        <h2>Sesi Diakhiri</h2>
        <p>Sedang membersihkan cache sistem...</p>
        
        <div class="progress-wrapper">
            <div class="progress-bar"></div>
        </div>
    </div>

    <script>
        // Dialihkan ke index.php (halaman login) setelah animasi selesai
        setTimeout(function() {
            window.location.href = "index.php";
        }, 1800); 
    </script>
</body>
</html>