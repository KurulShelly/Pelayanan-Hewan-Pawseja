<?php
require_once 'koneksi.php';
$pageTitle = 'Selamat Datang';
include 'layout/header.php';
include 'layout/navbar.php';
?>

<section class="hero">
    <div class="hero-inner">
        <div class="hero-emoji">🐾</div>
        <h1>Perawatan Hewan<br>dengan <em>Penuh Kasih</em></h1>
        <p>Kelola kesehatan, booking perawatan, dan ingatkan jadwal vaksin hewan kesayangan Anda — semua dalam satu platform.</p>
        <div class="hero-btns">
            <?php if (isLoggedIn()): ?>
                <a href="dashboard.php" class="btn-hero-primary">🏠 Ke Dashboard</a>
            <?php else: ?>
                <a href="register.php" class="btn-hero-primary">✨ Mulai Gratis</a>
                <a href="login.php" class="btn-hero-secondary">Sudah punya akun?</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="features">
    <h2>Semua yang Kamu Butuhkan</h2>
    <div class="features-grid">
        <div class="feature-card">
            <div class="icon">🐕</div>
            <h3>Data Hewan</h3>
            <p>Simpan profil lengkap setiap hewan peliharaan — jenis, usia, riwayat kesehatan.</p>
        </div>
        <div class="feature-card">
            <div class="icon">📅</div>
            <h3>Booking Layanan</h3>
            <p>Pesan layanan grooming, vaksinasi, atau pemeriksaan dengan mudah.</p>
        </div>
        <div class="feature-card">
            <div class="icon">🔔</div>
            <h3>Pengingat Otomatis</h3>
            <p>Jangan sampai melewatkan jadwal vaksin atau check-up rutin.</p>
        </div>
        <div class="feature-card">
            <div class="icon">📋</div>
            <h3>Riwayat Layanan</h3>
            <p>Pantau semua riwayat perawatan dan transaksi dalam satu tempat.</p>
        </div>
    </div>
</section>

<?php include 'layout/footer.php'; ?>
