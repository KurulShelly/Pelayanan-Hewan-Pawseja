<?php
require_once 'koneksi.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT id FROM booking WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $_SESSION['user_id']);
$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {
    $del = $conn->prepare("DELETE FROM booking WHERE id = ? AND user_id = ?");
    $del->bind_param("ii", $id, $_SESSION['user_id']);
    if ($del->execute()) {
        $_SESSION['success'] = "Booking berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Gagal menghapus booking.";
    }
} else {
    $_SESSION['error'] = "Data tidak ditemukan.";
}

header("Location: booking.php");
exit;
?>
