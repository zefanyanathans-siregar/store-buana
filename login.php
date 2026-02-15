<?php
session_start();
// Aktifkan error reporting buat jaga-jaga kalau ada typo koneksi
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';

if (isset($_POST['login'])) {
    // Escape string buat keamanan dari SQL Injection
    $wa   = mysqli_real_escape_string($conn, $_POST['wa_number']);
    $pass = $_POST['password'];

    // DISESUAIKAN: Kolom database lo adalah 'whatsapp'
    $query  = "SELECT * FROM users WHERE whatsapp = '$wa'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Verifikasi password yang sudah di-hash saat register tadi
        if (password_verify($pass, $row['password'])) {
            
            // SET SESSION: Dashboard biasanya manggil ini
            $_SESSION['login']     = true;
            $_SESSION['user_id']   = $row['id'];
            $_SESSION['nama_user'] = $row['nama_lengkap']; // Sesuai kolom database lo
            $_SESSION['wa_number'] = $row['whatsapp'];    // Sesuai kolom database lo

            // Lari ke Dashboard
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('Security Key Salah! Akses Ditolak.'); window.location='login.php';</script>";
        }
    } else {
        echo "<script>alert('Nomor WhatsApp Tidak Terdaftar!'); window.location='login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Store Buana</title>
    <link href="https://fonts.googleapis.com/css2?family=Syncopate:wght@700&family=Plus+Jakarta+Sans:wght@400;800&display=swap" rel="stylesheet">
    <style>
        :root { --red: #e63946; --black: #0f0f0f; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            background-color: var(--black); 
            color: white; 
            font-family: 'Plus Jakarta Sans', sans-serif;
            height: 100vh; display: flex; align-items: center; justify-content: center;
            overflow: hidden;
        }
        body::before {
            content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background-image: radial-gradient(circle at 2px 2px, rgba(255,255,255,0.05) 1px, transparent 0);
            background-size: 40px 40px; z-index: -1;
        }
        .login-box {
            width: 100%; max-width: 400px; padding: 40px;
            background: rgba(255,255,255,0.02);
            border: 1px solid #333; border-radius: 20px; text-align: center;
            backdrop-filter: blur(10px);
        }
        .login-box h1 { 
            font-family: 'Syncopate', sans-serif; font-size: 1.5rem; letter-spacing: 5px; margin-bottom: 30px; 
        }
        .login-box h1 span { color: var(--red); }
        .input-group { margin-bottom: 20px; text-align: left; }
        .input-group label { display: block; font-size: 0.6rem; letter-spacing: 2px; color: #888; margin-bottom: 8px; text-transform: uppercase; }
        input {
            width: 100%; background: #1a1a1a; border: 1px solid #333; padding: 15px;
            color: white; border-radius: 10px; font-family: inherit; transition: 0.3s;
        }
        input:focus { outline: none; border-color: var(--red); background: #222; }
        .btn-login {
            width: 100%; padding: 15px; background: var(--red); border: none; color: white;
            font-weight: 800; letter-spacing: 2px; border-radius: 50px; cursor: pointer; transition: 0.3s; margin-top: 10px;
        }
        .btn-login:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(230, 57, 70, 0.3); }
        .footer-links { margin-top: 25px; font-size: 0.7rem; color: #555; }
        .footer-links a { color: var(--red); text-decoration: none; font-weight: 800; }
    </style>
</head>
<body>
    <div class="login-box">
        <h1>LOGIN<span>.</span></h1>
        <form action="login.php" method="POST">
            <div class="input-group">
                <label>Access Number (WA)</label>
                <input type="text" name="wa_number" placeholder="08xxxxxxxx" required>
            </div>
            <div class="input-group">
                <label>Security Key</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" name="login" class="btn-login">AUTHORIZE ACCESS</button>
        </form>
        <div class="footer-links">
            BELUM PUNYA AKSES? <a href="register.php">DAFTAR SEKARANG</a>
        </div>
    </div>
</body>
</html>