<?php
require_once 'koneksi.php';
requireLogin();

$success = $_SESSION['success'] ?? '';
$error   = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);

$bookings = $conn->query("
    SELECT b.*, h.nama AS nama_hewan, h.jenis
    FROM booking b
    JOIN hewan h ON b.hewan_id = h.id
    WHERE b.user_id = {$_SESSION['user_id']}
    ORDER BY b.tanggal_booking DESC
");

$pageTitle = 'Booking';
include 'layout/header.php';
include 'layout/navbar.php';
?>

<div class="app-layout">
    <?php include 'layout/sidebar.php'; ?>
    <main class="main-content">
        <div class="page-header">
            <h1>📅 Daftar Booking</h1>
            <p>Kelola semua booking layanan hewan Anda.</p>
        </div>

        <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
        <?php if ($error):   ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h2>Semua Booking</h2>
                <a href="booking_tambah.php" class="btn btn-primary btn-sm">➕ Buat Booking</a>
            </div>

            <?php if ($bookings->num_rows > 0): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Hewan</th>
                            <th>Layanan</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Status</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $no = 1; while ($b = $bookings->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <strong><?= htmlspecialchars($b['nama_hewan']) ?></strong><br>
                                <small class="badge badge-<?= strtolower($b['jenis']) ?>"><?= $b['jenis'] ?></small>
                            </td>
                            <td><?= htmlspecialchars($b['layanan']) ?></td>
                            <td><?= date('d M Y', strtotime($b['tanggal_booking'])) ?></td>
                            <td><?= $b['waktu'] ? date('H:i', strtotime($b['waktu'])) : '-' ?></td>
                            <td>
                                <span class="badge badge-<?= $b['status'] ?>">
                                    <?= ucfirst($b['status']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars(substr($b['catatan'] ?? '-', 0, 40)) ?></td>
                            <td style="display:flex;gap:5px;">
                                <a href="booking_edit.php?id=<?= $b['id'] ?>" class="btn btn-secondary btn-sm">✏️</a>
                                <a href="booking_hapus.php?id=<?= $b['id'] ?>"
                                   class="btn btn-danger btn-sm btn-confirm-delete"
                                   data-nama="booking ini">🗑️</a>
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
                    <a href="booking_tambah.php" class="btn btn-primary" style="margin-top:0.75rem;">➕ Buat Booking</a>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include 'layout/footer.php'; ?>
