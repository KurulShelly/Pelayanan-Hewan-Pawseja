<?php
require_once 'koneksi.php';
requireLogin();

$success = $_SESSION['success'] ?? '';
$error   = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);

$hewan_list = $conn->query("SELECT id, nama FROM hewan WHERE user_id = {$_SESSION['user_id']} ORDER BY nama");
$form_error = '';

// Tambah reminder
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_reminder'])) {
    $hewan_id = intval($_POST['hewan_id'] ?? 0);
    $judul    = sanitize($_POST['judul'] ?? '');
    $jenis    = sanitize($_POST['jenis'] ?? '');
    $tanggal  = sanitize($_POST['tanggal'] ?? '');
    $catatan  = sanitize($_POST['catatan'] ?? '');
    $user_id  = $_SESSION['user_id'];

    if (!$hewan_id || !$judul || !$tanggal) {
        $form_error = "Hewan, judul, dan tanggal wajib diisi.";
    } else {
        $ins = $conn->prepare("INSERT INTO reminder (user_id, hewan_id, judul, jenis, tanggal, catatan) VALUES (?, ?, ?, ?, ?, ?)");
        $ins->bind_param("iissss", $user_id, $hewan_id, $judul, $jenis, $tanggal, $catatan);
        if ($ins->execute()) {
            $_SESSION['success'] = "Reminder berhasil ditambahkan!";
            header("Location: reminder.php");
            exit;
        } else {
            $form_error = "Gagal menyimpan reminder.";
        }
    }
}

// Hapus reminder
if (isset($_GET['hapus'])) {
    $rid = intval($_GET['hapus']);
    $del = $conn->prepare("DELETE FROM reminder WHERE id = ? AND user_id = ?");
    $del->bind_param("ii", $rid, $_SESSION['user_id']);
    $del->execute();
    $_SESSION['success'] = "Reminder dihapus.";
    header("Location: reminder.php");
    exit;
}

// Ambil semua reminder
$reminders = $conn->query("
    SELECT r.*, h.nama AS nama_hewan FROM reminder r
    JOIN hewan h ON r.hewan_id = h.id
    WHERE r.user_id = {$_SESSION['user_id']}
    ORDER BY r.tanggal ASC
");

$pageTitle = 'Reminder';
include 'layout/header.php';
include 'layout/navbar.php';
?>

<div class="app-layout">
    <?php include 'layout/sidebar.php'; ?>
    <main class="main-content">
        <div class="page-header">
            <h1>🔔 Reminder</h1>
            <p>Atur pengingat jadwal vaksin, obat, atau pemeriksaan.</p>
        </div>

        <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
        <?php if ($error):   ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

        <div class="reminder-grid">

            <!-- Form Tambah -->
            <div class="card">
                <div class="card-header"><h2>➕ Tambah Reminder</h2></div>

                <?php if ($form_error): ?><div class="alert alert-danger"><?= $form_error ?></div><?php endif; ?>

                <?php if ($hewan_list->num_rows === 0): ?>
                    <div class="alert alert-info">Tambah hewan dulu. <a href="hewan_tambah.php">Tambah sekarang →</a></div>
                <?php else: ?>
                <form method="POST">
                    <input type="hidden" name="tambah_reminder" value="1">
                    <div class="form-grid single">
                        <div class="form-group">
                            <label>Hewan *</label>
                            <select name="hewan_id" required>
                                <option value="">-- Pilih Hewan --</option>
                                <?php
                                $hewan_list->data_seek(0);
                                while ($h = $hewan_list->fetch_assoc()):
                                ?>
                                    <option value="<?= $h['id'] ?>"><?= htmlspecialchars($h['nama']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Judul Reminder *</label>
                            <input type="text" name="judul" placeholder="cth: Vaksin Rabies" required>
                        </div>
                        <div class="form-group">
                            <label>Jenis</label>
                            <select name="jenis">
                                <option value="vaksin">💉 Vaksin</option>
                                <option value="obat">💊 Obat</option>
                                <option value="checkup">🩺 Check-up</option>
                                <option value="lainnya">📌 Lainnya</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal *</label>
                            <input type="date" name="tanggal" required>
                        </div>
                        <div class="form-group">
                            <label>Catatan</label>
                            <textarea name="catatan" placeholder="Info tambahan..." style="min-height:70px;"></textarea>
                        </div>
                        <div class="form-actions" style="margin-top:0;">
                            <button type="submit" class="btn btn-primary">🔔 Simpan</button>
                        </div>
                    </div>
                </form>
                <?php endif; ?>
            </div>

            <!-- Daftar Reminder -->
            <div class="card">
                <div class="card-header"><h2>📋 Semua Reminder</h2></div>

                <?php if ($reminders->num_rows > 0):
                    $today = new DateTime();
                    while ($r = $reminders->fetch_assoc()):
                        $due   = new DateTime($r['tanggal']);
                        $diff  = $today->diff($due);
                        $past  = $due < $today;
                        $icon  = match($r['jenis']) { 'vaksin' => '💉', 'obat' => '💊', 'checkup' => '🩺', default => '📌' };
                ?>
                    <div class="reminder-item" style="<?= $past ? 'opacity:0.6;border-left-color:#C0392B;' : '' ?>">
                        <div class="r-icon"><?= $icon ?></div>
                        <div class="r-info">
                            <div class="title"><?= htmlspecialchars($r['judul']) ?></div>
                            <div class="desc">
                                🐾 <?= htmlspecialchars($r['nama_hewan']) ?>
                                <?= $r['catatan'] ? ' · ' . htmlspecialchars(substr($r['catatan'], 0, 40)) : '' ?>
                            </div>
                        </div>
                        <div style="margin-left:auto;text-align:right;">
                            <div class="r-date" style="color:<?= $past ? '#C0392B' : 'var(--teal)' ?>">
                                <?= date('d M Y', strtotime($r['tanggal'])) ?>
                            </div>
                            <div style="font-size:0.75rem;font-weight:700;color:<?= $past ? '#C0392B' : 'var(--amber)' ?>;">
                                <?php if ($past): ?>
                                    Terlambat
                                <?php elseif ($diff->days === 0): ?>
                                    Hari ini!
                                <?php elseif ($diff->days === 1): ?>
                                    Besok
                                <?php else: ?>
                                    <?= $diff->days ?> hari lagi
                                <?php endif; ?>
                            </div>
                            <a href="reminder.php?hapus=<?= $r['id'] ?>"
                               onclick="return confirm('Hapus reminder ini?')"
                               style="font-size:0.75rem;color:var(--danger);font-weight:700;text-decoration:none;">🗑️ Hapus</a>
                        </div>
                    </div>
                <?php endwhile; else: ?>
                    <div class="empty-state">
                        <div class="icon">🔔</div>
                        <p>Belum ada reminder.</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </main>
</div>

<?php include 'layout/footer.php'; ?>
