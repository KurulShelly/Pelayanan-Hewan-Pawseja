<aside class="sidebar">
    <div class="sidebar-title">Menu</div>
    <a href="dashboard.php"><span class="icon">🏠</span> Dashboard</a>

    <div class="sidebar-title">Hewan</div>
    <a href="hewan.php"><span class="icon">🐾</span> Data Hewan</a>
    <a href="hewan_tambah.php"><span class="icon">➕</span> Tambah Hewan</a>

    <div class="sidebar-title">Booking</div>
    <a href="booking.php"><span class="icon">📅</span> Daftar Booking</a>
    <a href="booking_tambah.php"><span class="icon">➕</span> Buat Booking</a>

    <div class="sidebar-title">Lainnya</div>
    <a href="reminder.php"><span class="icon">🔔</span> Reminder</a>
    <a href="riwayat.php"><span class="icon">📋</span> Riwayat</a>
</aside>
<?php
// Auto-highlight sidebar berdasarkan halaman aktif
$current_page = basename($_SERVER['PHP_SELF']);
echo "<script>
    document.querySelectorAll('.sidebar a').forEach(a => {
        if (a.getAttribute('href') === '$current_page') a.classList.add('active');
    });
</script>";
?>
