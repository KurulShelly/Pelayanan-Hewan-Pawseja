<?php
require_once 'koneksi.php';
requireLogin();

$success = $_SESSION['success'] ?? '';
$error   = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);

$hewan_list = $conn->query("
    SELECT * FROM hewan WHERE user_id = {$_SESSION['user_id']} ORDER BY created_at DESC
");

$pageTitle = 'Data Hewan';
include 'layout/header.php';
include 'layout/navbar.php';
?>

<div class="app-layout">
    <?php include 'layout/sidebar.php'; ?>
    <main class="main-content">
        <div class="page-header">
            <h1>🐾 Data Hewan</h1>
            <p>Kelola semua hewan peliharaan Anda.</p>
        </div>

        <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
        <?php if ($error):   ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h2>Daftar Hewan</h2>
                <a href="hewan_tambah.php" class="btn btn-primary btn-sm">➕ Tambah Hewan</a>
            </div>

            <?php if ($hewan_list->num_rows > 0): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Jenis</th>
                            <th>Ras</th>
                            <th>Usia</th>
                            <th>Jenis Kelamin</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $no = 1; while ($h = $hewan_list->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= htmlspecialchars($h['nama']) ?></strong></td>
                            <td>
                                <span class="badge badge-<?= strtolower($h['jenis']) ?>">
                                    <?= htmlspecialchars($h['jenis']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($h['ras'] ?: '-') ?></td>
                            <td><?= $h['usia'] ? $h['usia'] . ' tahun' : '-' ?></td>
                            <td><?= htmlspecialchars($h['jenis_kelamin'] ?: '-') ?></td>
                            <td style="display:flex;gap:6px;">
                                <a href="hewan_edit.php?id=<?= $h['id'] ?>" class="btn btn-secondary btn-sm">✏️ Edit</a>
                                <a href="hewan_hapus.php?id=<?= $h['id'] ?>"
                                   class="btn btn-danger btn-sm btn-confirm-delete"
                                   data-nama="<?= htmlspecialchars($h['nama']) ?>">🗑️ Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="icon">🐾</div>
                    <p>Belum ada data hewan.</p>
                    <a href="hewan_tambah.php" class="btn btn-primary" style="margin-top:0.75rem;">➕ Tambah Hewan</a>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include 'layout/footer.php'; ?>
