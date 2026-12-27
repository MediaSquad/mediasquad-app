<?php
// Serves blog hero images (stored base64 in-repo for Git deployment,
// same pattern as ai-amy.php).
declare(strict_types=1);
$f = (string)($_GET['f'] ?? '');
if (!preg_match('/^[a-z0-9][a-z0-9\-]*$/', $f)) {
    http_response_code(404);
    exit;
}
$parts = glob(__DIR__ . '/assets/blog/' . $f . '.b64.*') ?: [];
if (!$parts) {
    http_response_code(404);
    exit;
}
sort($parts);
$b64 = '';
foreach ($parts as $part) { $b64 .= (string)file_get_contents($part); }
$raw = base64_decode($b64);
header('Content-Type: image/jpeg');
header('Content-Length: ' . strlen($raw));
header('Cache-Control: public, max-age=86400');
echo $raw;
