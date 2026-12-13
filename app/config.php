<?php
// Media Squad App — configuration.
// NO real secrets live in this file as shipped. Set the dashboard password
// hash before going live (see README-DEPLOY.md).

// Dashboard password hash: if Amy has set her password through the one-time
// setup page, the server-written hash file wins; otherwise login stays
// disabled until a real hash replaces the placeholder below.
$dashHash = 'REPLACE_WITH_PASSWORD_HASH';
$dashHashFile = __DIR__ . '/data/dash_hash.txt';
if (is_file($dashHashFile)) {
    $stored = trim((string)file_get_contents($dashHashFile));
    if (str_starts_with($stored, '$2y$') || str_starts_with($stored, '$argon2')) {
        $dashHash = $stored;
    }
}

return [
    // Where form submissions and notifications go.
    'notify_email' => 'amy@mediasquad.marketing',

    // Booking link used across all sites.
    'booking_url' => 'https://calendar.app.google/eS6mMsjGKNK4sHkQ9',

    // Dashboard (dash.mediasquad.marketing) password hash.
    'dash_password_hash' => $dashHash,

    // Data directory (outside public_html). Stores JSONL form copies,
    // proposal definitions and proposal view tracking.
    'data_dir' => __DIR__ . '/data',
];
