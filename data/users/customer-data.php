<?php

require_once __DIR__ . '/../../includes/functions.php';

function find_user_by_login($login)
{
    return db_fetch_one('SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1', [$login, $login]);
}

function find_user_by_id($id)
{
    return db_fetch_one('SELECT * FROM users WHERE id = ?', [$id]);
}

function find_user_by_email($email)
{
    return db_fetch_one('SELECT * FROM users WHERE email = ?', [$email]);
}

function create_customer_user(array $data)
{
    $saved = db_execute(
        'INSERT INTO users (fullname, email, username, password, role, status, created_at) VALUES (?, ?, ?, ?, "user", "active", NOW())',
        [
            $data['fullname'] ?? '',
            $data['email'] ?? '',
            $data['username'] ?? '',
            password_hash((string) ($data['password'] ?? ''), PASSWORD_DEFAULT),
        ]
    );

    if ($saved) {
        db_execute('INSERT INTO user_settings (user_id) VALUES (?)', [db_last_id()]);
    }

    return $saved;
}

function update_customer_profile($id, array $data)
{
    return db_execute(
        'UPDATE users SET fullname = ?, email = ?, phone = ?, address_line1 = ?, address_line2 = ?, city = ?, province = ?, zip_code = ?, country = ?, bio = ? WHERE id = ?',
        [
            trim(($data['first_name'] ?? '') . ' ' . ($data['last_name'] ?? '')),
            $data['email'] ?? '',
            $data['phone'] ?? '',
            $data['address_line1'] ?? '',
            $data['address_line2'] ?? '',
            $data['city'] ?? '',
            $data['province'] ?? '',
            $data['zip_code'] ?? '',
            $data['country'] ?? 'Indonesia',
            $data['bio'] ?? '',
            $id,
        ]
    );
}

function update_customer_password($id, $hashedPassword)
{
    return db_execute('UPDATE users SET password = ? WHERE id = ?', [$hashedPassword, $id]);
}
