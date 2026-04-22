<?php
require_once 'koneksi.php';

if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = sanitize($_POST['nama'] ?? '');
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirm  = $_POST['konfirm_password'] ?? '';

    if (!$nama || !$email || !$password || !$konfirm) {
        $error = "Semua kolom wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } elseif ($password !== $konfirm) {
        $error = "Konfirmasi password tidak cocok.";
    } else {
        // Cek email sudah ada
        $cek = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $cek->bind_param("s", $email);
        $cek->execute();
        if ($cek->get_result()->num_rows > 0) {
            $error = "Email sudah terdaftar.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins  = $conn->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
            $ins->bind_param("sss", $nama, $email, $hash);
            if ($ins->execute()) {
                $success = "Akun berhasil dibuat! Silakan masuk.";
            } else {
                $error = "Terjadi kesalahan. Coba lagi.";
            }
        }
    }
}

$pageTitle = 'Daftar';
include 'layout/header.php';
?>

<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-logo">
            <div class="paw">🐾</div>
            <h1>Pawseja</h1>
            <p>Buat akun baru</p>
        </div>

        <?php if ($error):   ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

        <form method="POST" class="auth-form">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Nama Anda"
                       value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="contoh@email.com"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Min. 6 karakter" required>
            </div>
            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="konfirm_password" placeholder="Ulangi password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;">
                Daftar →
            </button>
        </form>

        <div class="auth-link" style="margin-top:1.2rem;">Sudah punya akun? <a href="login.php">Masuk</a></div>
        <div class="auth-link" style="margin-top:0.5rem;"><a href="index.php">← Kembali ke Beranda</a></div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
