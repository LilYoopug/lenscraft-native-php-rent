<?php

require_once __DIR__ . '/../includes/functions.php';

function get_activity_logs()
{
    return db_fetch_all('SELECT * FROM activity_log ORDER BY timestamp DESC');
}

function add_activity_log($userId, $actorName, $actorRole, $type, $message)
{
    return db_execute(
        'INSERT INTO activity_log (user_id, actor_name, actor_role, activity_type, message, timestamp) VALUES (?, ?, ?, ?, ?, NOW())',
        [$userId, $actorName, $actorRole, $type, $message]
    );
}
