<?php
require_once 'koneksi.php';
requireLogin();

// Ambil statistik
$total_hewan    = $conn->query("SELECT COUNT(*) as c FROM hewan WHERE user_id = {$_SESSION['user_id']}")->fetch_assoc()['c'];
$total_booking  = $conn->query("SELECT COUNT(*) as c FROM booking WHERE user_id = {$_SESSION['user_id']}")->fetch_assoc()['c'];
$booking_pending = $conn->query("SELECT COUNT(*) as c FROM booking WHERE user_id = {$_SESSION['user_id']} AND status = 'pending'")->fetch_assoc()['c'];
$total_riwayat  = $conn->query("SELECT COUNT(*) as c FROM riwayat WHERE user_id = {$_SESSION['user_id']}")->fetch_assoc()['c'];

// Booking terbaru
$booking_baru = $conn->query("
    SELECT b.*, h.nama AS nama_hewan FROM booking b
    JOIN hewan h ON b.hewan_id = h.id
    WHERE b.user_id = {$_SESSION['user_id']}
    ORDER BY b.created_at DESC LIMIT 5
");

// Reminder mendekati
$reminder_list = $conn->query("
    SELECT r.*, h.nama AS nama_hewan FROM reminder r
    JOIN hewan h ON r.hewan_id = h.id
    WHERE r.user_id = {$_SESSION['user_id']} AND r.tanggal >= CURDATE()
    ORDER BY r.tanggal ASC LIMIT 4
");

$pageTitle = 'Dashboard';
include 'layout/header.php';
include 'layout/navbar.php';
?>

<div class="app-layout">
    <?php include 'layout/sidebar.php'; ?>

    <main class="main-content">
        <div class="page-header">
            <h1>👋 Halo, <?= htmlspecialchars($_SESSION['nama']) ?>!</h1>
            <p>Berikut ringkasan aktivitas hewan peliharaan Anda hari ini.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon amber">🐾</div>
                <div class="stat-info">
                    <div class="value"><?= $total_hewan ?></div>
                    <div class="label">Total Hewan</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon teal">📅</div>
                <div class="stat-info">
                    <div class="value"><?= $total_booking ?></div>
                    <div class="label">Total Booking</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon brown">⏳</div>
                <div class="stat-info">
                    <div class="value"><?= $booking_pending ?></div>
                    <div class="label">Booking Pending</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">📋</div>
                <div class="stat-info">
                    <div class="value"><?= $total_riwayat ?></div>
                    <div class="label">Riwayat Layanan</div>
                </div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1.3fr 1fr;gap:1.5rem;">

            <!-- Booking Terbaru -->
            <div class="card">
                <div class="card-header">
                    <h2>📅 Booking Terbaru</h2>
                    <a href="booking.php" class="btn btn-secondary btn-sm">Lihat Semua</a>
                </div>
                <?php if ($booking_baru->num_rows > 0): ?>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Hewan</th>
                                    <th>Layanan</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php while ($b = $booking_baru->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($b['nama_hewan']) ?></td>
                                    <td><?= htmlspecialchars($b['layanan']) ?></td>
                                    <td><?= date('d M Y', strtotime($b['tanggal_booking'])) ?></td>
                                    <td>
                                        <span class="badge badge-<?= $b['status'] ?>">
                                            <?= ucfirst($b['status']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="icon">📅</div>
                        <p>Belum ada booking.</p>
                        <a href="booking_tambah.php" class="btn btn-primary btn-sm" style="margin-top:0.75rem;">+ Buat Booking</a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Reminder -->
            <div class="card">
                <div class="card-header">
                    <h2>🔔 Reminder</h2>
                    <a href="reminder.php" class="btn btn-secondary btn-sm">Kelola</a>
                </div>
                <?php if ($reminder_list->num_rows > 0): ?>
                    <?php while ($r = $reminder_list->fetch_assoc()): ?>
                        <div class="reminder-item">
                            <div class="r-icon"><?= $r['jenis'] === 'vaksin' ? '💉' : ($r['jenis'] === 'obat' ? '💊' : '🩺') ?></div>
                            <div class="r-info">
                                <div class="title"><?= htmlspecialchars($r['judul']) ?></div>
                                <div class="desc"><?= htmlspecialchars($r['nama_hewan']) ?></div>
                            </div>
                            <div class="r-date" data-due-date="<?= $r['tanggal'] ?>">
                                <?= date('d M', strtotime($r['tanggal'])) ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="icon">🔔</div>
                        <p>Tidak ada reminder aktif.</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </main>
</div>

<?php include 'layout/footer.php'; ?>
