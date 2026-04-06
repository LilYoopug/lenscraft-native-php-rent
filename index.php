<?php

require_once __DIR__ . '/includes/flash.php';

$html = apply_common_template_transforms(load_embedded_template('index'));
$html = inject_before_body_end($html, page_runtime_bundle($flash_script));

echo $html;
