<?php

require_once __DIR__ . '/users/customer-data.php';

function get_user_settings_row($userId)
{
    return db_fetch_one('SELECT * FROM user_settings WHERE user_id = ?', [$userId]);
}

function save_user_settings($userId, array $data)
{
    $exists = get_user_settings_row($userId);

    if ($exists) {
        return db_execute(
            'UPDATE user_settings SET language = ?, timezone = ?, theme = ?, is_profile_public = ?, allow_marketing = ?, allow_data_export = ? WHERE user_id = ?',
            [
                $data['language'] ?? 'id',
                $data['timezone'] ?? 'Asia/Jakarta',
                $data['theme'] ?? 'dark',
                !empty($data['is_profile_public']) ? 1 : 0,
                !empty($data['allow_marketing']) ? 1 : 0,
                !empty($data['allow_data_export']) ? 1 : 0,
                $userId,
            ]
        );
    }

    return db_execute(
        'INSERT INTO user_settings (user_id, language, timezone, theme, is_profile_public, allow_marketing, allow_data_export) VALUES (?, ?, ?, ?, ?, ?, ?)',
        [
            $userId,
            $data['language'] ?? 'id',
            $data['timezone'] ?? 'Asia/Jakarta',
            $data['theme'] ?? 'dark',
            !empty($data['is_profile_public']) ? 1 : 0,
            !empty($data['allow_marketing']) ? 1 : 0,
            !empty($data['allow_data_export']) ? 1 : 0,
        ]
    );
}
