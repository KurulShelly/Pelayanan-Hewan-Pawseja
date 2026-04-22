<?php
require_once 'koneksi.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM booking WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $_SESSION['user_id']);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

if (!$booking) {
    header("Location: booking.php");
    exit;
}

$hewan_list = $conn->query("SELECT id, nama, jenis FROM hewan WHERE user_id = {$_SESSION['user_id']} ORDER BY nama");
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hewan_id = intval($_POST['hewan_id'] ?? 0);
    $layanan  = sanitize($_POST['layanan'] ?? '');
    $tanggal  = sanitize($_POST['tanggal_booking'] ?? '');
    $waktu    = sanitize($_POST['waktu'] ?? '');
    $catatan  = sanitize($_POST['catatan'] ?? '');
    $status   = sanitize($_POST['status'] ?? 'pending');

    if (!$hewan_id || !$layanan || !$tanggal) {
        $error = "Hewan, layanan, dan tanggal wajib diisi.";
    } else {
        $upd = $conn->prepare("UPDATE booking SET hewan_id=?, layanan=?, tanggal_booking=?, waktu=?, catatan=?, status=? WHERE id=? AND user_id=?");
        $upd->bind_param("isssssii", $hewan_id, $layanan, $tanggal, $waktu, $catatan, $status, $id, $_SESSION['user_id']);
        if ($upd->execute()) {
            $_SESSION['success'] = "Booking berhasil diperbarui!";
            header("Location: booking.php");
            exit;
        } else {
            $error = "Gagal memperbarui booking.";
        }
    }
    $booking = array_merge($booking, $_POST);
}

$pageTitle = 'Edit Booking';
include 'layout/header.php';
include 'layout/navbar.php';
?>

<div class="app-layout">
    <?php include 'layout/sidebar.php'; ?>
    <main class="main-content">
        <div class="page-header">
            <h1>✏️ Edit Booking</h1>
            <p>Perbarui jadwal layanan.</p>
        </div>

        <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

        <div class="card" style="max-width:700px;">
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Hewan *</label>
                        <select name="hewan_id" required>
                            <option value="">-- Pilih Hewan --</option>
                            <?php
                            $hewan_list->data_seek(0);
                            while ($h = $hewan_list->fetch_assoc()):
                            ?>
                                <option value="<?= $h['id'] ?>" <?= $booking['hewan_id'] == $h['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($h['nama']) ?> (<?= $h['jenis'] ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Layanan *</label>
                        <select name="layanan" required>
                            <?php
                            $layanan_opts = ['Grooming','Vaksinasi','Pemeriksaan Umum','Penitipan','Obat & Vitamin','Operasi Kecil','Lainnya'];
                            foreach ($layanan_opts as $l):
                            ?>
                                <option value="<?= $l ?>" <?= $booking['layanan'] === $l ? 'selected' : '' ?>><?= $l ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal *</label>
                        <input type="date" name="tanggal_booking"
                               value="<?= htmlspecialchars($booking['tanggal_booking']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Waktu</label>
                        <input type="time" name="waktu" value="<?= htmlspecialchars($booking['waktu'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <?php foreach (['pending','confirm','done','cancel'] as $s): ?>
                                <option value="<?= $s ?>" <?= $booking['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group full">
                        <label>Catatan</label>
                        <textarea name="catatan"><?= htmlspecialchars($booking['catatan'] ?? '') ?></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
                        <a href="booking.php" class="btn btn-secondary">← Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </main>
</div>

<?php include 'layout/footer.php'; ?>
