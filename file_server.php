<?php
// Dedicated static file server — run with:
// php -S 0.0.0.0:8001 file_server.php

$requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestPath = ltrim(str_replace('..', '', $requestPath), '/\\');

$basePath = __DIR__ . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR;
$fullPath  = $basePath . str_replace('/', DIRECTORY_SEPARATOR, $requestPath);

if (!file_exists($fullPath) || !is_file($fullPath)) {
    http_response_code(404);
    echo 'Not found: ' . $requestPath;
    exit;
}

$ext  = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
$mime = match ($ext) {
    'pdf'  => 'application/pdf',
    'png'  => 'image/png',
    'jpg',
    'jpeg' => 'image/jpeg',
    default => 'application/octet-stream',
};

$content = file_get_contents($fullPath);
$size    = strlen($content);

header('Content-Type: ' . $mime);
header('Content-Length: ' . $size);
header('Connection: close');
header('Cache-Control: no-cache');

echo $content;
