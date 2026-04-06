<?php

require_once __DIR__ . '/includes/functions.php';

unset($_SESSION['current_user']);
set_flash('success', 'Anda telah keluar dari akun.');
redirect_to('login.php');

