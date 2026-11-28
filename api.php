<?php
// Loads/saves the network map as data.json next to this file.
header('Content-Type: application/json');
$file = __DIR__ . '/data.json';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $body = file_get_contents('php://input');
    $d = json_decode($body, true);
    if (strlen($body) > 1000000 || !is_array($d) || !isset($d['nodes'], $d['links'])) {
        http_response_code(400);
        echo '{"error":"bad data"}';
        exit;
    }
    if (file_put_contents($file, json_encode($d, JSON_PRETTY_PRINT), LOCK_EX) === false) {
        http_response_code(500);
        echo '{"error":"cannot write data.json - check folder permissions"}';
        exit;
    }
    echo '{"ok":true}';
    exit;
}

echo is_file($file) ? file_get_contents($file) : '{"nodes":[],"links":[]}';
