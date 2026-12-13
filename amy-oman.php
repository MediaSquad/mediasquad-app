<?php
// Serves Amy Oman's CMO-section portrait (stored base64 in-repo for Git deployment).
declare(strict_types=1);
$b64 = '';
foreach (glob(__DIR__ . '/amy-oman.b64.*') ?: [] as $part) { $b64 .= (string)file_get_contents($part); }
$raw = base64_decode($b64);
header('Content-Type: image/jpeg');
header('Content-Length: ' . strlen($raw));
header('Cache-Control: public, max-age=86400');
echo $raw;
