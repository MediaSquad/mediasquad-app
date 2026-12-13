<?php
// Media Squad App — configuration.
// NO real secrets live in this file as shipped. Set the dashboard password
// hash before going live (see README-DEPLOY.md).

return [
    // Where form submissions and notifications go.
    'notify_email' => 'amy@mediasquad.marketing',

    // Booking link used across all sites.
    'booking_url' => 'https://calendar.app.google/eS6mMsjGKNK4sHkQ9',

    // Dashboard (dash.mediasquad.marketing) password hash.
    // Generate with:  php -r "echo password_hash('YOUR_PASSWORD', PASSWORD_DEFAULT), PHP_EOL;"
    // Until this starts with "$2y$" or "$argon2", dashboard login stays disabled.
    'dash_password_hash' => 'REPLACE_WITH_PASSWORD_HASH',

    // Data directory (outside public_html). Stores JSONL form copies,
    // proposal definitions and proposal view tracking.
    'data_dir' => __DIR__ . '/data',
];
