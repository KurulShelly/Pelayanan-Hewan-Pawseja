// ===== PAWSEJA JavaScript =====

document.addEventListener('DOMContentLoaded', function () {

    // Auto-dismiss alerts after 4 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });

    // Confirm delete
    document.querySelectorAll('.btn-confirm-delete').forEach(btn => {
        btn.addEventListener('click', function (e) {
            const nama = this.dataset.nama || 'data ini';
            if (!confirm(`Yakin ingin menghapus ${nama}?`)) {
                e.preventDefault();
            }
        });
    });

    // Active nav highlight
    const currentPath = window.location.pathname.split('/').pop();
    document.querySelectorAll('.sidebar a, .navbar-nav a').forEach(a => {
        const href = a.getAttribute('href');
        if (href === currentPath) a.classList.add('active');
    });

    // Preview image upload (jika ada)
    const imgInput = document.getElementById('foto_hewan');
    const imgPreview = document.getElementById('preview_foto');
    if (imgInput && imgPreview) {
        imgInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => { imgPreview.src = e.target.result; imgPreview.style.display = 'block'; };
                reader.readAsDataURL(file);
            }
        });
    }

    // Set minimum date untuk booking ke hari ini
    const dateInput = document.getElementById('tanggal_booking');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.setAttribute('min', today);
    }

    // Reminder countdown
    updateReminderCountdowns();
});

function updateReminderCountdowns() {
    document.querySelectorAll('[data-due-date]').forEach(el => {
        const due = new Date(el.dataset.dueDate);
        const now = new Date();
        const diff = due - now;
        if (diff > 0) {
            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            if (days === 0) el.textContent = 'Hari ini!';
            else if (days === 1) el.textContent = 'Besok';
            else el.textContent = `${days} hari lagi`;
        } else {
            el.textContent = 'Terlambat';
            el.style.color = '#C0392B';
        }
    });
}
