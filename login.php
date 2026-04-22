<?php
require_once 'koneksi.php';

if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        $stmt = $conn->prepare("SELECT id, nama, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama']    = $user['nama'];
                $_SESSION['email']   = $user['email'];
                header("Location: dashboard.php");
                exit;
            }
        }
        $error = "Email atau password salah.";
    } else {
        $error = "Semua kolom wajib diisi.";
    }
}

$pageTitle = 'Masuk';
include 'layout/header.php';
?>

<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-logo">
            <div class="paw">🐾</div>
            <h1>Pawseja</h1>
            <p>Masuk ke akun Anda</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" class="auth-form">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="contoh@email.com"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Kata sandi" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;">
                Masuk →
            </button>
        </form>

        <div class="divider" style="margin-top:1.2rem;">Belum punya akun?</div>
        <div class="auth-link"><a href="register.php">Daftar sekarang</a></div>
        <div class="auth-link" style="margin-top:0.5rem;"><a href="index.php">← Kembali ke Beranda</a></div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
