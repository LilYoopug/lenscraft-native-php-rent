<?php
require_once __DIR__ . '/../includes/staff-check.php';
require_once __DIR__ . '/../data/returns-data.php';
require_once __DIR__ . '/../data/rentals-data.php';

$rentalCode = (string) ($_GET['rental_code'] ?? $_POST['rental_code'] ?? '');
$returnCode = (string) ($_GET['return_code'] ?? $_POST['return_code'] ?? '');

if ($rentalCode === '' && $returnCode !== '') {
    $returnRows = get_all_returns();
    foreach ($returnRows as $row) {
        if (($row['id'] ?? '') === $returnCode) {
            $rentalCode = $row['rentalCode'] ?? '';
            break;
        }
    }
}

if ($rentalCode !== '' && create_return_for_rental($rentalCode, (int) current_user()['id'])) {
    set_flash('success', 'Pengembalian berhasil dikonfirmasi.');
} else {
    set_flash('error', 'Gagal mengonfirmasi pengembalian.');
}
redirect_to('staff.php#monitor-returns');
