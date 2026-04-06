<?php

require_once __DIR__ . '/includes/flash.php';

if (is_logged_in()) {
    redirect_to('products-floating.php');
}

$html = apply_common_template_transforms(load_embedded_template('forgot-password'));
$html = str_replace(
    '<form class="space-y-6 auth-panel p-8 rounded-[1.75rem]" action="#" method="POST">',
    '<form class="space-y-6 auth-panel p-8 rounded-[1.75rem]" action="process/forgot-password-process.php" method="POST">',
    $html
);
$html = inject_before_body_end($html, page_runtime_bundle($flash_script));

echo $html;
