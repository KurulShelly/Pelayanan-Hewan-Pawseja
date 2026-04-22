<?php
require_once 'koneksi.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT nama FROM hewan WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $_SESSION['user_id']);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if ($row) {
    $del = $conn->prepare("DELETE FROM hewan WHERE id = ? AND user_id = ?");
    $del->bind_param("ii", $id, $_SESSION['user_id']);
    if ($del->execute()) {
        $_SESSION['success'] = "Hewan <strong>{$row['nama']}</strong> berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Gagal menghapus data.";
    }
}

header("Location: hewan.php");
exit;
?>
