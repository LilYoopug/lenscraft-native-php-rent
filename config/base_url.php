<?php

if (!isset($base_url)) {
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $scriptName = str_replace('\\', '/', $scriptName);
    $baseDir = str_replace('\\', '/', dirname($scriptName));
    foreach (['/process/', '/config/', '/includes/', '/pages/', '/data/', '/assets/', '/database/'] as $marker) {
        $position = strpos($scriptName, $marker);
        if ($position !== false) {
            $baseDir = substr($scriptName, 0, $position);
            break;
        }
    }
    $baseDir = $baseDir === '/' ? '' : rtrim($baseDir, '/');
    $base_url = $baseDir === '' ? '' : $baseDir;
}
