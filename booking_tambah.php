<?php
require_once 'koneksi.php';
requireLogin();

$hewan_list = $conn->query("SELECT id, nama, jenis FROM hewan WHERE user_id = {$_SESSION['user_id']} ORDER BY nama");
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hewan_id = intval($_POST['hewan_id'] ?? 0);
    $layanan  = sanitize($_POST['layanan'] ?? '');
    $tanggal  = sanitize($_POST['tanggal_booking'] ?? '');
    $waktu    = sanitize($_POST['waktu'] ?? '');
    $catatan  = sanitize($_POST['catatan'] ?? '');
    $status   = 'pending';
    $user_id  = $_SESSION['user_id'];

    if (!$hewan_id || !$layanan || !$tanggal) {
        $error = "Hewan, layanan, dan tanggal wajib diisi.";
    } else {
        $stmt = $conn->prepare("INSERT INTO booking (user_id, hewan_id, layanan, tanggal_booking, waktu, catatan, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iisssss", $user_id, $hewan_id, $layanan, $tanggal, $waktu, $catatan, $status);
        if ($stmt->execute()) {
            $_SESSION['success'] = "Booking berhasil dibuat!";
            header("Location: booking.php");
            exit;
        } else {
            $error = "Gagal membuat booking.";
        }
    }
}

$pageTitle = 'Buat Booking';
include 'layout/header.php';
include 'layout/navbar.php';
?>

<div class="app-layout">
    <?php include 'layout/sidebar.php'; ?>
    <main class="main-content">
        <div class="page-header">
            <h1>➕ Buat Booking</h1>
            <p>Jadwalkan layanan untuk hewan kesayangan Anda.</p>
        </div>

        <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

        <?php if ($hewan_list->num_rows === 0): ?>
            <div class="alert alert-info">Anda belum memiliki data hewan. <a href="hewan_tambah.php">Tambah hewan dulu →</a></div>
        <?php else: ?>
        <div class="card" style="max-width:700px;">
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Hewan *</label>
                        <select name="hewan_id" required>
                            <option value="">-- Pilih Hewan --</option>
                            <?php while ($h = $hewan_list->fetch_assoc()): ?>
                                <option value="<?= $h['id'] ?>" <?= ($_POST['hewan_id'] ?? '') == $h['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($h['nama']) ?> (<?= $h['jenis'] ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Layanan *</label>
                        <select name="layanan" required>
                            <option value="">-- Pilih Layanan --</option>
                            <?php
                            $layanan_opts = ['Grooming','Vaksinasi','Pemeriksaan Umum','Penitipan','Obat & Vitamin','Operasi Kecil','Lainnya'];
                            foreach ($layanan_opts as $l):
                            ?>
                                <option value="<?= $l ?>" <?= ($_POST['layanan'] ?? '') === $l ? 'selected' : '' ?>><?= $l ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal *</label>
                        <input type="date" id="tanggal_booking" name="tanggal_booking"
                               value="<?= htmlspecialchars($_POST['tanggal_booking'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Waktu</label>
                        <input type="time" name="waktu" value="<?= htmlspecialchars($_POST['waktu'] ?? '') ?>">
                    </div>
                    <div class="form-group full">
                        <label>Catatan</label>
                        <textarea name="catatan" placeholder="Informasi tambahan..."><?= htmlspecialchars($_POST['catatan'] ?? '') ?></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">📅 Buat Booking</button>
                        <a href="booking.php" class="btn btn-secondary">← Batal</a>
                    </div>
                </div>
            </form>
        </div>
        <?php endif; ?>
    </main>
</div>

<?php include 'layout/footer.php'; ?>
