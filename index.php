<?php
error_reporting(E_ALL); 
ini_set('display_errors', 1);
session_start();
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store Buana | Industrial Art</title>
    <link href="https://fonts.googleapis.com/css2?family=Syncopate:wght@400;700&family=Plus+Jakarta+Sans:wght@300;500;800&display=swap" rel="stylesheet">
    <style>
        :root { --red: #e63946; --black: #0f0f0f; --grey: #adb5bd; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background-color: var(--black);
            color: white;
            font-family: 'Plus Jakarta Sans', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }
        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background-image: radial-gradient(circle at 2px 2px, rgba(255,255,255,0.05) 1px, transparent 0);
            background-size: 40px 40px;
        }
        .container { text-align: center; z-index: 10; display: flex; flex-direction: column; align-items: center; }
        .logo-img { width: 130px; height: auto; margin-bottom: 1.5rem; filter: drop-shadow(0 0 15px rgba(230, 57, 70, 0.4)); }
        .brand-name { font-family: 'Syncopate', sans-serif; font-size: clamp(1.5rem, 6vw, 3.5rem); letter-spacing: 12px; margin-bottom: 0.5rem; text-transform: uppercase; }
        .brand-name span { color: var(--red); }
        .sub-text { font-size: 0.7rem; letter-spacing: 6px; text-transform: uppercase; color: var(--grey); margin-bottom: 3.5rem; display: block; }
        .btn-enter {
            display: inline-block;
            padding: 18px 55px;
            background: var(--red);
            color: white;
            text-decoration: none;
            font-weight: 800;
            letter-spacing: 4px;
            border-radius: 4px;
            transition: 0.4s;
            border: 1px solid var(--red);
            text-transform: uppercase;
        }
        .btn-enter:hover { background: transparent; color: var(--red); box-shadow: 0 0 25px rgba(230, 57, 70, 0.5); }
    </style>
</head>
<body>
    <div class="container">
        <img src="logo.png" alt="Logo" class="logo-img">
        <h1 class="brand-name">STORE<span>BUANA</span></h1>
        <span class="sub-text">Industrial Apparel & Clothing</span>
        <a href="dashboard.php" class="btn-enter">LAUNCH SYSTEM</a>
    </div>
</body>
</html>