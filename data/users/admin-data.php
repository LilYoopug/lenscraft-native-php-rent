<?php

require_once __DIR__ . '/../../includes/functions.php';

function get_admin_users()
{
    return db_fetch_all('SELECT * FROM users ORDER BY id ASC');
}

function create_user_record(array $data)
{
    return db_execute(
        'INSERT INTO users (fullname, email, username, password, role, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())',
        [
            $data['fullname'] ?? '',
            $data['email'] ?? '',
            $data['username'] ?? '',
            $data['password'] ?? password_hash('user123', PASSWORD_DEFAULT),
            $data['role'] ?? 'user',
            $data['status'] ?? 'active',
        ]
    );
}

function update_user_record($id, array $data)
{
    return db_execute(
        'UPDATE users SET fullname = ?, email = ?, username = ?, role = ?, status = ? WHERE id = ?',
        [
            $data['fullname'] ?? '',
            $data['email'] ?? '',
            $data['username'] ?? '',
            $data['role'] ?? 'user',
            $data['status'] ?? 'active',
            $id,
        ]
    );
}

function delete_user_record($id)
{
    return db_execute('DELETE FROM users WHERE id = ?', [$id]);
}
