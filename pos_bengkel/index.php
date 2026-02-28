<?php
require_once 'config/config.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistem POS & Manajemen Bengkel</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

html {
    scroll-behavior: smooth;
}

body {
    background: #f4f6f9;
    color: #333;
}

/* ================= NAVBAR ================= */
.navbar {
    background: #ffffff;
    padding: 15px 10%;
    position: fixed;
    width: 100%;
    top: 0;
    left: 0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    z-index: 999;
}

.nav-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    font-weight: 700;
    font-size: 22px;
    color: #2a5298;
}

.navbar ul {
    list-style: none;
    display: flex;
    gap: 25px;
    align-items: center;
}

.navbar ul li a {
    text-decoration: none;
    color: #333;
    font-weight: 500;
    transition: 0.3s;
}

.navbar ul li a:hover {
    color: #2a5298;
}

.btn-login {
    background: #2a5298;
    color: white !important;
    padding: 8px 18px;
    border-radius: 6px;
}

/* ================= HERO ================= */
.hero {
    margin-top: 80px;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: white;
    padding: 100px 10%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
}

.hero-text {
    max-width: 550px;
}

.hero h1 {
    font-size: 42px;
    font-weight: 700;
    margin-bottom: 20px;
}

.hero h1 span {
    color: #ff7b00;
}

.hero p {
    margin-bottom: 30px;
    line-height: 1.6;
}

/* ================= BUTTON ANIMATION ================= */

.btn-primary,
.btn-login {
    position: relative;
    display: inline-block;
    overflow: hidden;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-primary {
    background: #ff7b00;
    color: white;
    padding: 12px 28px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    box-shadow: 0 6px 15px rgba(255, 123, 0, 0.4);
}

.btn-login {
    background: #2a5298;
    color: white !important;
    padding: 8px 18px;
    border-radius: 6px;
    box-shadow: 0 6px 15px rgba(42, 82, 152, 0.4);
}

.btn-primary:hover,
.btn-login:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.25);
}

.btn-primary:active,
.btn-login:active {
    transform: translateY(0px) scale(0.97);
    box-shadow: 0 5px 10px rgba(0,0,0,0.2);
}

.btn-primary::after,
.btn-login::after {
    content: "";
    position: absolute;
    top: 0;
    left: -75%;
    width: 50%;
    height: 100%;
    background: linear-gradient(
        120deg,
        rgba(255,255,255,0.2),
        rgba(255,255,255,0.6),
        rgba(255,255,255,0.2)
    );
    transform: skewX(-25deg);
}

.btn-primary:hover::after,
.btn-login:hover::after {
    animation: shine 0.8s forwards;
}

@keyframes shine {
    100% {
        left: 125%;
    }
}

.hero-image-box {
    background: white;
    padding: 20px;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
}

.hero-image-box img {
    width: 450px;
    max-width: 100%;
    border-radius: 10px;
}

/* ================= FEATURES ================= */
.features {
    padding: 80px 10%;
    text-align: center;
}

.features h2 {
    font-size: 32px;
    margin-bottom: 10px;
}

.features p {
    color: #666;
    margin-bottom: 50px;
}

.feature-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
}

.feature-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    text-align: left;
    transition: 0.3s;
}

.feature-card:hover {
    transform: translateY(-5px);
}

.feature-card h3 {
    margin-bottom: 10px;
    color: #2a5298;
    font-size: 18px;
}

.feature-card p {
    font-size: 14px;
    color: #666;
}

/* ================= ABOUT ================= */
.about {
    padding: 80px 10%;
    text-align: center;
    background: white;
}

.about h2 {
    margin-bottom: 20px;
}

/* ================= FOOTER ================= */
footer {
    background: #1e293b;
    color: #ccc;
    padding: 60px 10% 20px;
}

.footer-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 40px;
    margin-bottom: 40px;
}

.footer-col h3,
.footer-col h4 {
    margin-bottom: 15px;
    color: white;
}

.footer-col ul {
    list-style: none;
}

.footer-col ul li {
    margin-bottom: 8px;
    font-size: 14px;
}

.footer-col ul li a {
    text-decoration: none;
    color: #ccc;
}

.footer-col ul li a:hover {
    color: white;
}

.footer-bottom {
    text-align: center;
    border-top: 1px solid #334155;
    padding-top: 20px;
    font-size: 14px;
}

@media(max-width: 900px){
    .hero {
        flex-direction: column;
        text-align: center;
    }

    .hero-image-box {
        margin-top: 40px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<header class="navbar">
    <div class="nav-container">
        <div class="logo">BengkelPro</div>
        <nav>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#fitur">Fitur</a></li>
                <li><a href="#tentang">Tentang</a></li>
                <li><a href="#kontak">Kontak</a></li>
                <li><a href="login.php" class="btn-login">Login</a></li>
            </ul>
        </nav>
    </div>
</header>

<!-- HERO -->
<section class="hero" id="home">
    <div class="hero-text">
        <h1>Sistem POS & Manajemen <span>Bengkel Terintegrasi</span></h1>
        <p>
            Kelola transaksi, stok sparepart, customer, pembelian,
            dan laporan bengkel dalam satu sistem terintegrasi yang cepat dan mudah digunakan.
        </p>
        <a href="login.php" class="btn-primary">Mulai Sekarang</a>
    </div>

    <div class="hero-image-box">
        <img src="assets/bengkel.jpg" alt="Dashboard Preview">
    </div>
</section>

<!-- FITUR -->
<section class="features" id="fitur">
    <h2>Fitur Unggulan Sistem</h2>
    <p>Semua kebutuhan operasional bengkel dalam satu dashboard terintegrasi.</p>

    <div class="feature-grid">
        <div class="feature-card"><h3>📊 Dashboard</h3><p>Ringkasan performa bengkel secara real-time.</p></div>
        <div class="feature-card"><h3>🛒 Penjualan</h3><p>Transaksi servis & sparepart cepat dan akurat.</p></div>
        <div class="feature-card"><h3>📈 Laporan Penjualan</h3><p>Laporan otomatis harian hingga tahunan.</p></div>
        <div class="feature-card"><h3>👥 Customer</h3><p>Kelola data pelanggan & riwayat servis.</p></div>
        <div class="feature-card"><h3>🔧 Data Sparepart</h3><p>Kontrol stok dan data sparepart lengkap.</p></div>
        <div class="feature-card"><h3>📦 Pembelian</h3><p>Catat pembelian dari vendor dengan mudah.</p></div>
        <div class="feature-card"><h3>📊 Manajemen Stok</h3><p>Pantau stok masuk & keluar secara real-time.</p></div>
        <div class="feature-card"><h3>🏷️ Kategori Sparepart</h3><p>Kelompokkan sparepart lebih terstruktur.</p></div>
        <div class="feature-card"><h3>🏢 Vendor</h3><p>Manajemen data supplier terpusat.</p></div>
        <div class="feature-card"><h3>👤 Manajemen User</h3><p>Atur hak akses pengguna sistem.</p></div>
    </div>
</section>

<!-- ABOUT -->
<section class="about" id="tentang">
    <h2>Tentang Sistem</h2>
    <p>
        Sistem Manajemen Bengkel ini dirancang untuk membantu operasional bengkel
        menjadi lebih cepat, efisien, dan modern.
    </p>
</section>

<!-- FOOTER -->
<footer id="kontak">
    <div class="footer-container">

        <div class="footer-col">
            <h3>BengkelPro</h3>
            <p>Solusi manajemen bengkel modern untuk meningkatkan efisiensi usaha Anda.</p>
        </div>

        <div class="footer-col">
            <h4>Navigasi</h4>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#fitur">Fitur</a></li>
                <li><a href="#tentang">Tentang</a></li>
                <li><a href="#kontak">Kontak</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Layanan</h4>
            <ul>
                <li>Point of Sales</li>
                <li>Manajemen Stok</li>
                <li>Laporan Penjualan</li>
                <li>Manajemen Customer</li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Kontak</h4>
            <ul>
                <li>Email: info@bengkelpro.id</li>
                <li>Telp: 0821-xxxx-xxxx</li>
                <li>Alamat: Jakarta, Indonesia</li>
            </ul>
        </div>

    </div>

    <div class="footer-bottom">
        © <?= date('Y'); ?> BengkelPro. All rights reserved.
    </div>
</footer>
</body>
</html>