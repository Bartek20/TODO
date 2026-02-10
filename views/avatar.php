<?php

require_once __DIR__ . '/../vendor/autoload.php';

header('Cache-Control: max-age=604800');

if (!$user) {
    http_response_code(403);
    echo 'Forbidden';
    exit;
}

$icon = new \Jdenticon\Identicon();
$icon->setValue($user['username']);
$icon->setSize(32);
$icon->displayImage('png');
exit;