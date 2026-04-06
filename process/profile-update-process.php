<?php

require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../data/users/customer-data.php';
require_once __DIR__ . '/../data/activity-data.php';
require_once __DIR__ . '/../data/settings-data.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('settings.php');
}

$userId = (int) current_user()['id'];

if (!empty($_POST['settings_only'])) {
    save_user_settings($userId, [
        'language' => $_POST['language'] ?? 'id',
        'timezone' => $_POST['timezone'] ?? 'Asia/Jakarta',
        'theme' => $_POST['theme'] ?? 'dark',
        'is_profile_public' => $_POST['is_profile_public'] ?? 0,
        'allow_marketing' => $_POST['allow_marketing'] ?? 0,
        'allow_data_export' => $_POST['allow_data_export'] ?? 1,
    ]);

    if (!empty($_POST['export_data'])) {
        add_activity_log($userId, current_user()['fullname'], current_user()['role'], 'data', 'Requested personal data export.');
        set_flash('success', 'Permintaan ekspor data sudah dicatat.');
    } else {
        add_activity_log($userId, current_user()['fullname'], current_user()['role'], 'settings', 'Updated application preferences.');
        set_flash('success', 'Preferensi berhasil disimpan.');
    }

    redirect_to('settings.php');
}

if (update_customer_profile($userId, [
    'first_name' => $_POST['first_name'] ?? '',
    'last_name' => $_POST['last_name'] ?? '',
    'email' => $_POST['email'] ?? '',
    'phone' => $_POST['phone'] ?? '',
    'address_line1' => $_POST['address_line1'] ?? '',
    'address_line2' => $_POST['address_line2'] ?? '',
    'city' => $_POST['city'] ?? '',
    'province' => $_POST['province'] ?? '',
    'zip_code' => $_POST['zip_code'] ?? '',
    'country' => $_POST['country'] ?? '',
    'bio' => $_POST['bio'] ?? '',
])) {
    $_SESSION['current_user']['fullname'] = trim((string) ($_POST['first_name'] ?? '') . ' ' . (string) ($_POST['last_name'] ?? ''));
    $_SESSION['current_user']['email'] = trim((string) ($_POST['email'] ?? ''));
    add_activity_log($userId, $_SESSION['current_user']['fullname'], current_user()['role'], 'profile', 'Updated profile settings.');
    set_flash('success', 'Profil berhasil diperbarui.');
} else {
    set_flash('error', 'Gagal memperbarui profil.');
}

redirect_to('settings.php#profile');
