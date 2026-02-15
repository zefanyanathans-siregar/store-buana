<?php
error_reporting(E_ALL); 
ini_set('display_errors', 1);
session_start();

// Koneksi Database
if (file_exists('koneksi.php')) {
    include 'koneksi.php';
} else {
    $db_error = "File koneksi.php tidak ditemukan!";
}

// Proteksi Variabel Session
$is_logged_in = isset($_SESSION['user_id']); 
$user_name = ($is_logged_in && isset($_SESSION['nama_lengkap'])) ? $_SESSION['nama_lengkap'] : "GUEST"; 
$wa_number = ($is_logged_in && isset($_SESSION['whatsapp'])) ? $_SESSION['whatsapp'] : "0812-2595-4646";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store Buana | Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { 
            --red: #e63946; 
            --dark: #0a0a0a; 
            --grey-bg: #f4f4f4; 
            --white: #ffffff; 
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background-color: var(--grey-bg); font-family: 'Plus Jakarta Sans', sans-serif; color: var(--dark); line-height: 1.6; }

        /* HEADER & NAVIGATION */
        header {
            background: var(--white); padding: 10px 5%; display: flex;
            justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        }
        
        .brand { display: flex; align-items: center; gap: 12px; text-decoration: none; color: inherit; transition: var(--transition); }
        .brand:hover { transform: translateX(5px); }
        .brand img { height: 40px; width: auto; }
        .brand span { font-weight: 800; font-size: 1rem; letter-spacing: 1px; text-transform: uppercase; }

        .auth-zone { display: flex; align-items: center; gap: 15px; }
        
        .btn-auth {
            padding: 8px 20px; border-radius: 8px; font-size: 0.75rem; font-weight: 800;
            text-decoration: none; transition: var(--transition); display: inline-block;
        }
        .btn-login { background: var(--dark); color: white; border: 2px solid var(--dark); }
        .btn-login:hover { background: var(--red); border-color: var(--red); transform: translateY(-3px); box-shadow: 0 5px 15px rgba(230,57,70,0.3); }
        
        .btn-reg { border: 2px solid var(--dark); color: var(--dark); }
        .btn-reg:hover { background: var(--dark); color: white; transform: translateY(-3px); }

        .user-avatar { 
            width: 38px; height: 38px; background: var(--dark); color: white; 
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 0.8rem; font-weight: 800; border: 2px solid var(--red);
            transition: var(--transition); cursor: pointer;
        }
        .user-avatar:hover { transform: scale(1.1) rotate(10deg); background: var(--red); border-color: var(--dark); }

        /* MAIN CONTENT */
        main { padding: 40px 5%; }
        .section-title { font-weight: 800; font-size: 1rem; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 25px; border-left: 4px solid var(--red); padding-left: 15px; }

       /* GRID SYSTEM: 4 KOLOM MENYAMPING */
       .gallery-grid { 
            display: grid; 
            grid-template-columns: repeat(4, 1fr); /* Maksa 4 kolom menyamping */
            gap: 15px; 
            margin-bottom: 40px; 
        }

        .design-card { 
            background: white; 
            border-radius: 12px; 
            overflow: hidden; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.05); 
            transition: var(--transition); 
            border: 1px solid rgba(0,0,0,0.05); /* Border tipis biar lebih clean */
        }

        .design-card:hover { 
            transform: translateY(-8px); 
            box-shadow: 0 12px 25px rgba(0,0,0,0.1); 
        }

        .design-thumb { 
            width: 100%; 
            aspect-ratio: 1/1; 
            background-size: cover; 
            background-position: center; 
            transition: var(--transition); 
        }

        .design-card:hover .design-thumb { 
            transform: scale(1.08); 
        }

        /* RESPONSIVE: KHUSUS HP BIAR GAK KEKECILAN */
        @media (max-width: 768px) {
            .gallery-grid { 
                grid-template-columns: repeat(2, 1fr); /* Di HP jadi 2 kolom */
                gap: 10px;
            }
        }
        .article-container { background: var(--white); padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); margin-bottom: 40px; }
        .feature-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-top: 30px; }
        .feature-item { padding: 20px; border: 1.5px solid #eee; border-radius: 12px; text-align: center; transition: var(--transition); }
        .feature-item:hover { border-color: var(--red); transform: translateY(-5px); background: #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .feature-item i { color: var(--red); font-size: 1.5rem; margin-bottom: 10px; }
        .feature-item p { font-size: 0.7rem; color: #777; margin-top: 5px; line-height: 1.2; }

        /* WORKSHOP */
        .workshop { background: var(--dark); padding: 60px 5%; color: white; }
        .workshop-grid { display: grid; grid-template-columns: 1fr; gap: 40px; }
        .map-box { height: 450px; border-radius: 20px; overflow: hidden; border: 2px solid #333; background: #1a1a1a; transition: var(--transition); }
        
        .btn-ig { background: #e1306c; color: white; border: none; }
        .btn-ig:hover { background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); transform: translateY(-3px); }

        .btn-tk { background: black; color: white; border: 1px solid #333; }
        .btn-tk:hover { text-shadow: 2px 0px #ff0050, -2px 0px #00f2ea; transform: translateY(-3px); }

        /* FLOATING WA */
        .floating-wa { 
            position: fixed; bottom: 30px; right: 30px; background: #25d366; color: white; 
            padding: 12px 25px; border-radius: 50px; text-decoration: none; font-weight: 800; 
            font-size: 0.8rem; z-index: 1001; transition: var(--transition);
            box-shadow: 0 10px 20px rgba(37, 211, 102, 0.3);
            animation: pulseWA 2s infinite ease-in-out;
            display: flex; align-items: center; gap: 8px;
        }
        
        @keyframes pulseWA {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7); }
            70% { transform: scale(1.05); box-shadow: 0 0 0 15px rgba(37, 211, 102, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(37, 211, 102, 0); }
        }

        footer { background: #000; padding: 40px; text-align: center; color: #444; font-size: 0.7rem; font-weight: 800; border-top: 1px solid #111; }

        @media (min-width: 992px) { .workshop-grid { grid-template-columns: 1fr 1.5fr; } }
    </style>
</head>
<body>

    <header>
        <a href="dashboard.php" class="brand">
            <img src="logo.png" alt="Logo Store Buana"> 
            <span>STORE <b>BUANA</b></span>
        </a>
        <div class="auth-zone">
            <?php if ($is_logged_in): ?>
                <span style="font-size:0.8rem; font-weight:800; color: #555;"><?php echo htmlspecialchars($wa_number); ?></span>
                
                <a href="user_center.php" style="text-decoration: none;">
                    <div class="user-avatar" title="Ke Pusat Pengguna">
                        <?php echo strtoupper(substr($user_name, 0, 1)); ?>
                    </div>
                </a>

                <a href="logout.php" style="color:#666; margin-left:10px;" title="Logout"><i class="fa-solid fa-power-off"></i></a>
            <?php else: ?>
                <a href="login.php" class="btn-auth btn-login">LOGIN</a>
                <a href="register.php" class="btn-auth btn-reg">REGISTER</a>
            <?php endif; ?>
        </div>
    </header>

    <main>
    <h3 class="section-title">Latest Artworks</h3>
<div class="gallery-grid">
    <div class="design-card"><div class="design-thumb" style="background-image: url('gambar1.jpg');"></div></div>
    <div class="design-card"><div class="design-thumb" style="background-image: url('gambar2.jpg');"></div></div>
    <div class="design-card"><div class="design-thumb" style="background-image: url('gambar3.jpg');"></div></div>
    <div class="design-card"><div class="design-thumb" style="background-image: url('gambar4.jpg');"></div></div>

    <div class="design-card"><div class="design-thumb" style="background-image: url('gambar5.jpg');"></div></div>
    <div class="design-card"><div class="design-thumb" style="background-image: url('gambar6.jpg');"></div></div>
    <div class="design-card"><div class="design-thumb" style="background-image: url('gambar7.jpg');"></div></div>
    <div class="design-card"><div class="design-thumb" style="background-image: url('gambar8.jpg');"></div></div>

    <div class="design-card"><div class="design-thumb" style="background-image: url('gambar9.jpg');"></div></div>
    <div class="design-card"><div class="design-thumb" style="background-image: url('gambar10.jpg');"></div></div>
    <div class="design-card"><div class="design-thumb" style="background-image: url('gambar11.jpg');"></div></div>
    <div class="design-card"><div class="design-thumb" style="background-image: url('gambar12.jpg');"></div></div>

    <div class="design-card"><div class="design-thumb" style="background-image: url('gambar13.jpg');"></div></div>
    <div class="design-card"><div class="design-thumb" style="background-image: url('gambar14.jpg');"></div></div>
    <div class="design-card"><div class="design-thumb" style="background-image: url('gambar15.jpg');"></div></div>
    <div class="design-card"><div class="design-thumb" style="background-image: url('gambar16.jpg');"></div></div>
</div>
        

        <div class="article-container">
            <div style="text-align: center; margin-bottom: 20px;">
                <h2 style="font-size: 2rem;">Kenapa Harus <b>Store Buana?</b></h2>
                <p style="color: #666;">Spesialis sablon dan konveksi Pekanbaru dengan kualitas vendor tangan pertama.</p>
            </div>
            
            <div class="feature-list">
                <div class="feature-item">
                    <i class="fa-solid fa-gem"></i>
                    <h5>Bahan Premium</h5>
                    <p>Cotton Combed 30s High Quality yang lembut dan menyerap keringat.</p>
                </div>
                <div class="feature-item">
                    <i class="fa-solid fa-bolt"></i>
                    <h5>Proses Cepat</h5>
                    <p>Sistem produksi modern memastikan pesanan selesai tepat waktu.</p>
                </div>
                <div class="feature-item">
                    <i class="fa-solid fa-palette"></i>
                    <h5>Warna Akurat</h5>
                    <p>Tinta sablon pilihan untuk hasil warna yang tajam dan tahan lama.</p>
                </div>
                <div class="feature-item">
                    <i class="fa-solid fa-smile"></i>
                    <h5>Garansi Hasil</h5>
                    <p>Kepuasan Anda prioritas kami. Rusak produksi? Kami ganti baru!</p>
                </div>
            </div>

            <div style="margin-top: 40px; padding-top: 20px; border-top: 1px dashed #eee; display: flex; justify-content: center; gap: 20px; flex-wrap: wrap; opacity: 0.8;">
                <div style="font-size: 0.75rem; font-weight: 700;"><i class="fa-solid fa-check-double" style="color:var(--red);"></i> 5000+ PCS TERPRODUKSI</div>
                <div style="font-size: 0.75rem; font-weight: 700;"><i class="fa-solid fa-check-double" style="color:var(--red);"></i> HARGA TANGAN PERTAMA</div>
                <div style="font-size: 0.75rem; font-weight: 700;"><i class="fa-solid fa-check-double" style="color:var(--red);"></i> LOKASI STRATEGIS</div>
            </div>
        </div>
    </main>

    <section class="workshop">
        <div class="workshop-grid">
            <div class="workshop-info">
                <h3 style="font-size: 1.8rem; font-weight: 800; margin-bottom: 20px;">STRATEGIC <span style="color:var(--red)">WORKSHOP.</span></h3>
                <div style="display:flex; flex-direction:column; gap:15px; margin-bottom:30px;">
                    <div><i class="fa-solid fa-location-dot" style="color:var(--red); width:25px;"></i> Simpang Baru, Kec. Tampan, Pekanbaru.</div>
                    <div><i class="fa-solid fa-whatsapp" style="color:var(--red); width:25px;"></i> 0812-2595-4646</div>
                    <div><i class="fa-solid fa-envelope" style="color:var(--red); width:25px;"></i> storebuana.id@gmail.com</div>
                </div>
                <div style="display:flex; gap:10px;">
                    <a href="https://instagram.com" target="_blank" class="btn-auth btn-ig"><i class="fab fa-instagram"></i> INSTAGRAM</a>
                    <a href="https://tiktok.com" target="_blank" class="btn-auth btn-tk"><i class="fab fa-tiktok"></i> TIKTOK</a>
                </div>
            </div>
            <div class="map-box">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.664446549247!2d101.3703245743272!3d0.48057929951474276!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d5a900355124d7%3A0xbf68e10cfc1713bd!2sSTORE%20BUANA!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>

    <footer>COPYRIGHT © 2026 : STORE BUANA PEKANBARU.</footer>

    <a href="https://wa.me/6281225954646?text=Halo%20Store%20Buana%2C%20saya%20tertarik%20untuk%20order%20sablon.%20Boleh%20tahu%20price%20listnya%3F" class="floating-wa" target="_blank">
    <i class="fab fa-whatsapp"></i> KONSULTASI GRATIS
</a>

</body>
</html>