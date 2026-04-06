<?php
require_once __DIR__ . '/../includes/admin-check.php';
require_once __DIR__ . '/../data/returns-data.php';
require_once __DIR__ . '/../data/rentals-data.php';

$returnCode = (string) ($_POST['return_code'] ?? '');
$rentalCode = (string) ($_POST['rental_code'] ?? '');
$saved = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $returnCode !== '') {
    $saved = update_return_record($returnCode, [
        'condition_status' => $_POST['condition_status'] ?? 'good',
        'notes' => $_POST['notes'] ?? '',
        'status' => $_POST['status'] ?? 'completed',
        'processed_by' => current_user()['id'] ?? null,
    ]);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && $rentalCode !== '') {
    $saved = create_return_for_rental($rentalCode, (int) (current_user()['id'] ?? 0));
}

if ($saved) {
    set_flash('success', 'Pengembalian berhasil diperbarui.');
} else {
    set_flash('error', 'Gagal memperbarui pengembalian.');
}
redirect_to('admin.php#returns');
