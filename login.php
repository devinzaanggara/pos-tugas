<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Kasir Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(145deg, #0f172a, #1e1b4b);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: rgba(15,23,42,0.8);
            backdrop-filter: blur(20px);
            border-radius: 48px;
            padding: 48px 40px;
            width: 90%;
            max-width: 460px;
            border: 1px solid rgba(255,255,255,0.2);
            box-shadow: 0 25px 45px rgba(0,0,0,0.3);
        }
        .login-card h1 {
            font-size: 32px;
            background: linear-gradient(120deg, #c084fc, #60a5fa);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 8px;
        }
        .input-group {
            margin: 24px 0;
        }
        input {
            width: 100%;
            padding: 16px 20px;
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 60px;
            color: white;
            font-size: 16px;
            outline: none;
            transition: 0.2s;
        }
        input:focus { border-color: #8b5cf6; }
        button {
            width: 100%;
            background: linear-gradient(95deg, #8b5cf6, #3b82f6);
            padding: 14px;
            border: none;
            border-radius: 60px;
            font-weight: 700;
            font-size: 18px;
            color: white;
            cursor: pointer;
        }
        .error { background: #dc262630; color: #f87171; padding: 12px; border-radius: 40px; margin-bottom: 20px; text-align: center; }
    </style>
</head>
<body>
<div class="login-card">
    <div style="text-align:center;"><i class="fas fa-store" style="font-size: 56px; color:#a78bfa;"></i></div>
    <h1>Login Kasir</h1>
    <p style="color:#94a3b8; margin-bottom: 28px;">Masuk ke panel administrasi</p>
    <?php if(isset($_SESSION['error'])): ?>
        <div class="error"><i class="fas fa-exclamation-triangle"></i> <?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    <form method="POST" action="proses_login.php">
        <div class="input-group"><i class="fas fa-user" style="color:#8b5cf6;"></i> <input type="text" name="username" placeholder="Username" required></div>
        <div class="input-group"><i class="fas fa-lock" style="color:#8b5cf6;"></i> <input type="password" name="password" placeholder="Password" required></div>
        <button type="submit"><i class="fas fa-arrow-right-to-bracket"></i> Masuk Sekarang</button>
    </form>
    <p style="text-align:center; margin-top:24px; font-size:12px; color:#64748b;">Kasir Pro • Aman & Terpercaya</p>
</div>
</body>
</html>