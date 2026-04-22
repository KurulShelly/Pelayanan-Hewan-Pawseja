<?php
require_once 'koneksi.php';
requireLogin();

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
    $user_id       = $_SESSION['user_id'];

    if (!$nama || !$jenis) {
        $error = "Nama dan jenis hewan wajib diisi.";
    } elseif (!$jenis_kelamin) {
        $error = "Jenis kelamin hewan wajib dipilih.";
    } else {
        $stmt = $conn->prepare("INSERT INTO hewan (user_id, nama, jenis, ras, usia, jenis_kelamin, berat, catatan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssdsds", $user_id, $nama, $jenis, $ras, $usia, $jenis_kelamin, $berat, $catatan);
        if ($stmt->execute()) {
            $_SESSION['success'] = "Hewan <strong>$nama</strong> berhasil ditambahkan!";
            header("Location: hewan.php");
            exit;
        } else {
            $error = "Gagal menyimpan data.";
        }
    }
}

$pageTitle = 'Tambah Hewan';
include 'layout/header.php';
include 'layout/navbar.php';
?>

<div class="app-layout">
    <?php include 'layout/sidebar.php'; ?>
    <main class="main-content">
        <div class="page-header">
            <h1>➕ Tambah Hewan</h1>
            <p>Daftarkan hewan peliharaan baru.</p>
        </div>

        <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

        <div class="card" style="max-width:700px;">
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Hewan *</label>
                        <input type="text" name="nama" placeholder="cth: Mochi"
                               value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Jenis *</label>
                        <select name="jenis" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="Anjing" <?= ($_POST['jenis'] ?? '') === 'Anjing' ? 'selected' : '' ?>>🐕 Anjing</option>
                            <option value="Kucing" <?= ($_POST['jenis'] ?? '') === 'Kucing' ? 'selected' : '' ?>>🐈 Kucing</option>
                            <option value="Kelinci" <?= ($_POST['jenis'] ?? '') === 'Kelinci' ? 'selected' : '' ?>>🐇 Kelinci</option>
                            <option value="Burung" <?= ($_POST['jenis'] ?? '') === 'Burung' ? 'selected' : '' ?>>🐦 Burung</option>
                            <option value="Lainnya" <?= ($_POST['jenis'] ?? '') === 'Lainnya' ? 'selected' : '' ?>>🐾 Lainnya</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Ras / Breed</label>
                        <input type="text" name="ras" placeholder="cth: Golden Retriever"
                               value="<?= htmlspecialchars($_POST['ras'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Jenis Kelamin *</label>
                        <select name="jenis_kelamin">
                            <option value="">-- Pilih --</option>
                            <option value="Jantan"  <?= ($_POST['jenis_kelamin'] ?? '') === 'Jantan'  ? 'selected' : '' ?>>Jantan</option>
                            <option value="Betina"  <?= ($_POST['jenis_kelamin'] ?? '') === 'Betina'  ? 'selected' : '' ?>>Betina</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Usia (tahun)</label>
                        <input type="number" name="usia" min="0" max="30" step="0.5"
                               value="<?= htmlspecialchars($_POST['usia'] ?? '') ?>" placeholder="0">
                    </div>
                    <div class="form-group">
                        <label>Berat (kg)</label>
                        <input type="number" name="berat" min="0" step="0.1"
                               value="<?= htmlspecialchars($_POST['berat'] ?? '') ?>" placeholder="0.0">
                    </div>
                    <div class="form-group full">
                        <label>Catatan Kesehatan</label>
                        <textarea name="catatan" placeholder="Alergi, kondisi khusus, dll."><?= htmlspecialchars($_POST['catatan'] ?? '') ?></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">💾 Simpan</button>
                        <a href="hewan.php" class="btn btn-secondary">← Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </main>
</div>

<?php include 'layout/footer.php'; ?>