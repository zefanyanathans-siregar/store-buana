<?php
include 'koneksi.php';

$error_msg = "";

if (isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $wa   = mysqli_real_escape_string($koneksi, $_POST['whatsapp']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // 1. Cek dulu apakah nomor WA sudah ada di database
    $cek_wa = mysqli_query($koneksi, "SELECT * FROM users WHERE whatsapp = '$wa'");
    
    if (mysqli_num_num_rows($cek_wa) > 0) {
        $error_msg = "NOMOR SUDAH TERDAFTAR DALAM SISTEM.";
    } else {
        // 2. Insert ke kolom yang BENAR (nama_lengkap)
        $query = "INSERT INTO users (nama_lengkap, whatsapp, password) VALUES ('$nama', '$wa', '$pass')";
        
        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('REGISTRASI BERHASIL! SILAHKAN LOGIN.'); window.location='login.php';</script>";
        } else {
            $error_msg = "SYSTEM ERROR: " . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register | Store Buana</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;800&display=swap" rel="stylesheet">
    <style>
        body { background: #0a0a0a; color: white; font-family: 'Plus Jakarta Sans', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .reg-card { background: #111; padding: 40px; border-radius: 8px; border: 1px solid #222; width: 100%; max-width: 400px; }
        h2 { font-weight: 800; letter-spacing: 2px; color: #e63946; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin-bottom: 15px; background: #1a1a1a; border: 1px solid #333; color: white; border-radius: 4px; box-sizing: border-box; }
        .btn-reg { width: 100%; padding: 12px; background: #e63946; border: none; color: white; font-weight: 800; cursor: pointer; border-radius: 4px; }
        .error { color: #e63946; font-size: 0.7rem; margin-bottom: 15px; font-weight: 800; text-align: center; }
        a { color: #666; text-decoration: none; font-size: 0.8rem; display: block; margin-top: 15px; text-align: center; }
    </style>
</head>
<body>

<div class="reg-card">
    <h2>REGISTER</h2>
    
    <?php if($error_msg): ?>
        <div class="error"><?php echo $error_msg; ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <input type="text" name="nama_lengkap" placeholder="NAMA LENGKAP" required>
        <input type="text" name="whatsapp" placeholder="NOMOR WHATSAPP (CONTOH: 0822...)" required>
        <input type="password" name="password" placeholder="PASSWORD" required>
        <button type="submit" name="register" class="btn-reg">CREATE ACCOUNT</button>
    </form>
    
    <a href="login.php">SUDAH PUNYA AKUN? LOGIN</a>
</div>

</body>
</html>