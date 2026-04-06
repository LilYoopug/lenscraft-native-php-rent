<?php
require_once __DIR__ . '/../includes/admin-check.php';
require_once __DIR__ . '/../data/rentals-data.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && update_rental_status((string) ($_POST['rental_code'] ?? ''), $_POST['status'] ?? 'pending')) {
    set_flash('success', 'Status peminjaman berhasil diperbarui.');
} else {
    set_flash('error', 'Gagal memperbarui peminjaman.');
}
redirect_to('admin.php#borrowings');

