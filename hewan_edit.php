<?php
require_once 'koneksi.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM hewan WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $_SESSION['user_id']);
$stmt->execute();
$hewan = $stmt->get_result()->fetch_assoc();

if (!$hewan) {
    header("Location: hewan.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama          = sanitize($_POST['nama'] ?? '');
    $jenis         = sanitize($_POST['jenis'] ?? '');
    $ras           = sanitize($_POST['ras'] ?? '');
    $usia          = floatval($_POST['usia'] ?? 0);
    $jenis_kelamin = sanitize($_POST['jenis_kelamin'] ?? '');
    $jenis_kelamin = $jenis_kelamin !== '' ? $jenis_kelamin : null;
    $berat         = floatval($_POST['berat'] ?? 0);
    $catatan       = sanitize($_POST['catatan'] ?? '');

    if (!$nama || !$jenis) {
        $error = "Nama dan jenis hewan wajib diisi.";
    } elseif (!$jenis_kelamin) {
        $error = "Jenis kelamin hewan wajib dipilih.";
    } else {
        $upd = $conn->prepare("UPDATE hewan SET nama=?, jenis=?, ras=?, usia=?, jenis_kelamin=?, berat=?, catatan=? WHERE id=? AND user_id=?");
        $upd->bind_param("sssdsdsii", $nama, $jenis, $ras, $usia, $jenis_kelamin, $berat, $catatan, $id, $_SESSION['user_id']);
        if ($upd->execute()) {
            $_SESSION['success'] = "Data hewan berhasil diperbarui!";
            header("Location: hewan.php");
            exit;
        } else {
            $error = "Gagal memperbarui data.";
        }
    }
    // Gunakan data POST jika ada error
    $hewan = array_merge($hewan, $_POST);
}

$pageTitle = 'Edit Hewan';
include 'layout/header.php';
include 'layout/navbar.php';
?>

<div class="app-layout">
    <?php include 'layout/sidebar.php'; ?>
    <main class="main-content">
        <div class="page-header">
            <h1>✏️ Edit Hewan</h1>
            <p>Perbarui data <?= htmlspecialchars($hewan['nama']) ?>.</p>
        </div>

        <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

        <div class="card" style="max-width:700px;">
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Hewan *</label>
                        <input type="text" name="nama" value="<?= htmlspecialchars($hewan['nama']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Jenis *</label>
                        <select name="jenis" required>
                            <?php foreach (['Anjing','Kucing','Kelinci','Burung','Lainnya'] as $j): ?>
                                <option value="<?= $j ?>" <?= $hewan['jenis'] === $j ? 'selected' : '' ?>><?= $j ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Ras</label>
                        <input type="text" name="ras" value="<?= htmlspecialchars($hewan['ras']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Jenis Kelamin *</label>
                        <select name="jenis_kelamin">
                            <option value="">-- Pilih --</option>
                            <option value="Jantan" <?= $hewan['jenis_kelamin'] === 'Jantan' ? 'selected' : '' ?>>Jantan</option>
                            <option value="Betina" <?= $hewan['jenis_kelamin'] === 'Betina' ? 'selected' : '' ?>>Betina</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Usia (tahun)</label>
                        <input type="number" name="usia" step="0.5" value="<?= htmlspecialchars($hewan['usia']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Berat (kg)</label>
                        <input type="number" name="berat" step="0.1" value="<?= htmlspecialchars($hewan['berat']) ?>">
                    </div>
                    <div class="form-group full">
                        <label>Catatan</label>
                        <textarea name="catatan"><?= htmlspecialchars($hewan['catatan']) ?></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
                        <a href="hewan.php" class="btn btn-secondary">← Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </main>
</div>

<?php include 'layout/footer.php'; ?>