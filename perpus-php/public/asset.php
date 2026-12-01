<?php
$file = $_GET['file'] ?? '';
if (!in_array($file, ['style.css', 'bootstrap.min.css'], true)) {
    http_response_code(404);
    exit;
}
header('Content-Type: text/css; charset=utf-8');
readfile(dirname(__DIR__, 2) . '/assets/' . $file);
