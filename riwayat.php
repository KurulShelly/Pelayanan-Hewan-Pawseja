<?php
require_once 'koneksi.php';
requireLogin();

$success = $_SESSION['success'] ?? '';
$error   = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);

// Filter
$filter_hewan  = intval($_GET['hewan_id'] ?? 0);
$filter_layanan = sanitize($_GET['layanan'] ?? '');

$where = "r.user_id = {$_SESSION['user_id']}";
if ($filter_hewan)  $where .= " AND r.hewan_id = $filter_hewan";
if ($filter_layanan) $where .= " AND r.layanan = '$filter_layanan'";

$riwayat = $conn->query("
    SELECT r.*, h.nama AS nama_hewan, h.jenis
    FROM riwayat r
    JOIN hewan h ON r.hewan_id = h.id
    WHERE $where
    ORDER BY r.tanggal DESC
");

$hewan_list = $conn->query("SELECT id, nama FROM hewan WHERE user_id = {$_SESSION['user_id']} ORDER BY nama");

$pageTitle = 'Riwayat Layanan';
include 'layout/header.php';
include 'layout/navbar.php';
?>

<div class="app-layout">
    <?php include 'layout/sidebar.php'; ?>
    <main class="main-content">
        <div class="page-header">
            <h1>📋 Riwayat Layanan</h1>
            <p>Rekam jejak perawatan semua hewan peliharaan Anda.</p>
        </div>

        <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
        <?php if ($error):   ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

        <!-- Filter -->
        <div class="card" style="margin-bottom:1.2rem;">
            <form method="GET" style="display:flex;gap:1rem;align-items:flex-end;flex-wrap:wrap;">
                <div class="form-group" style="min-width:180px;">
                    <label>Filter Hewan</label>
                    <select name="hewan_id">
                        <option value="">Semua Hewan</option>
                        <?php while ($h = $hewan_list->fetch_assoc()): ?>
                            <option value="<?= $h['id'] ?>" <?= $filter_hewan == $h['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($h['nama']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group" style="min-width:180px;">
                    <label>Filter Layanan</label>
                    <select name="layanan">
                        <option value="">Semua Layanan</option>
                        <?php foreach (['Grooming','Vaksinasi','Pemeriksaan Umum','Penitipan','Obat & Vitamin','Operasi Kecil','Lainnya'] as $l): ?>
                            <option value="<?= $l ?>" <?= $filter_layanan === $l ? 'selected' : '' ?>><?= $l ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-teal btn-sm">🔍 Filter</button>
                <a href="riwayat.php" class="btn btn-secondary btn-sm">Reset</a>
            </form>
        </div>

        <div class="card">
            <div class="card-header">
                <h2>Riwayat <?= $riwayat->num_rows ?> catatan</h2>
            </div>

            <?php if ($riwayat->num_rows > 0): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tanggal</th>
                            <th>Hewan</th>
                            <th>Layanan</th>
                            <th>Dokter / Petugas</th>
                            <th>Biaya</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $no = 1; while ($rw = $riwayat->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= date('d M Y', strtotime($rw['tanggal'])) ?></td>
                            <td>
                                <strong><?= htmlspecialchars($rw['nama_hewan']) ?></strong><br>
                                <small class="badge badge-<?= strtolower($rw['jenis']) ?>"><?= $rw['jenis'] ?></small>
                            </td>
                            <td><?= htmlspecialchars($rw['layanan']) ?></td>
                            <td><?= htmlspecialchars($rw['dokter'] ?: '-') ?></td>
                            <td>
                                <?= $rw['biaya'] ? 'Rp ' . number_format($rw['biaya'], 0, ',', '.') : '-' ?>
                            </td>
                            <td><?= htmlspecialchars(substr($rw['catatan'] ?? '-', 0, 60)) ?></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="icon">📋</div>
                    <p>Belum ada riwayat layanan.</p>
                    <p style="font-size:0.85rem;margin-top:0.5rem;">Riwayat akan otomatis tercatat saat booking selesai.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include 'layout/footer.php'; ?>
