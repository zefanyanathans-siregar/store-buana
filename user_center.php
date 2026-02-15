<?php
session_start();
// Pastikan user sudah login
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$user_full_name = $_SESSION['nama_user'] ?? "USER";
$user_phone = $_SESSION['whatsapp'] ?? "08XXXXXXXX";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Center | Store Buana</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --red: #e63946; --dark: #121212; --bg: #f8f9fa; }
        body { background: var(--bg); font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; padding: 20px; }
        
        .container { max-width: 600px; margin: 0 auto; }
        .back-link { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #666; font-weight: 700; font-size: 0.8rem; transition: 0.3s; }
        .back-link:hover { color: var(--red); transform: translateX(-5px); }

        /* Card Style */
        .card { background: white; border-radius: 20px; padding: 25px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        
        /* Section Profile */
        .profile-box { text-align: center; border-bottom: 2px dashed #eee; padding-bottom: 20px; }
        .avatar-large { width: 70px; height: 70px; background: var(--dark); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; font-weight: 800; margin: 0 auto 15px; border: 3px solid var(--red); }
        
        /* Section Title */
        .sec-title { font-size: 0.75rem; font-weight: 800; color: var(--red); letter-spacing: 1px; margin-bottom: 15px; text-transform: uppercase; }

        /* Order List Style */
        .order-item { display: flex; justify-content: space-between; align-items: center; padding: 15px 0; border-bottom: 1px solid #f0f0f0; }
        .order-item:last-child { border: none; }
        .order-info h4 { font-size: 0.85rem; margin-bottom: 4px; }
        .order-info p { font-size: 0.7rem; color: #888; }
        
        .status-badge { font-size: 0.65rem; font-weight: 800; padding: 4px 10px; border-radius: 6px; }
        .status-progress { background: #fff3cd; color: #856404; }
        .status-done { background: #d4edda; color: #155724; }

        .btn-logout { display: block; text-align: center; margin-top: 30px; color: #bbb; text-decoration: none; font-size: 0.75rem; font-weight: 700; transition: 0.3s; }
        .btn-logout:hover { color: var(--red); }
    </style>
</head>
<body>

<div class="container">
    <a href="dashboard.php" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> KEMBALI KE DASHBOARD
    </a>

    <div class="card">
        <div class="profile-box">
            <div class="avatar-large"><?php echo strtoupper(substr($user_full_name, 0, 1)); ?></div>
            <h2 style="font-size: 1.2rem; margin: 0;"><?php echo htmlspecialchars($user_full_name); ?></h2>
            <p style="color: #888; font-size: 0.85rem; margin-top: 5px;"><?php echo htmlspecialchars($user_phone); ?></p>
        </div>
        <div style="padding-top: 15px; display: flex; justify-content: space-around;">
            <div style="text-align: center;"><small style="color: #aaa; font-size: 0.6rem; display: block;">PESANAN</small><strong>12</strong></div>
            <div style="text-align: center;"><small style="color: #aaa; font-size: 0.6rem; display: block;">MEMBER SEJAK</small><strong>2026</strong></div>
        </div>
    </div>

    <div class="card">
        <h3 class="sec-title">Status Pesanan Aktif</h3>
        <div class="order-item">
            <div class="order-info">
                <h4>Kaos Vintage Racing</h4>
                <p>ID: #SB-9921 • Estimasi 2 Hari</p>
            </div>
            <span class="status-badge status-progress">PROSES PRODUKSI</span>
        </div>
    </div>

    <div class="card">
        <h3 class="sec-title">Riwayat Pemesanan</h3>
        
        <div class="order-item">
            <div class="order-info">
                <h4>Cetak DTF (A3)</h4>
                <p>12 Feb 2026 • Rp 45.000</p>
            </div>
            <span class="status-badge status-done">SELESAI</span>
        </div>

        <div class="order-item">
            <div class="order-info">
                <h4>Hoodie Custom Black</h4>
                <p>20 Jan 2026 • Rp 185.000</p>
            </div>
            <span class="status-badge status-done">SELESAI</span>
        </div>
    </div>

    <a href="logout.php" class="btn-logout">KELUAR DARI AKUN</a>
</div>

</body>
</html>