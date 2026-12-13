<?php
// Shared helpers: output escaping, rendering, form capture.

function e(?string $s): string
{
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

function config(): array
{
    static $cfg = null;
    if ($cfg === null) {
        $cfg = require __DIR__ . '/config.php';
    }
    return $cfg;
}

function render(string $view, array $vars = [], int $status = 200): void
{
    http_response_code($status);
    extract($vars, EXTR_SKIP);
    $viewFile = __DIR__ . '/views/' . $view . '.php';
    if (!is_file($viewFile)) {
        http_response_code(500);
        echo 'Missing view: ' . e($view);
        return;
    }
    require $viewFile;
}

/**
 * Store a form submission as one JSON line and email a readable copy.
 * Returns true when the record was written to disk.
 */
function capture_submission(string $kind, array $fields): bool
{
    $cfg = config();
    $record = [
        'kind'       => $kind,
        'received_at' => date('c'),
        'ip'         => $_SERVER['REMOTE_ADDR'] ?? '',
        'fields'     => $fields,
    ];
    $dir = $cfg['data_dir'];
    if (!is_dir($dir)) {
        @mkdir($dir, 0770, true);
    }
    $ok = @file_put_contents(
        $dir . '/submissions.jsonl',
        json_encode($record, JSON_UNESCAPED_SLASHES) . PHP_EOL,
        FILE_APPEND | LOCK_EX
    ) !== false;

    // Best-effort email notification (Elastic Email add-on is on the account;
    // PHP mail() routes through the server MTA on Cloudways).
    $lines = [];
    foreach ($fields as $k => $v) {
        $lines[] = ucfirst(str_replace('_', ' ', $k)) . ': ' . $v;
    }
    $subject = '[Website] New ' . $kind . ' submission';
    $body = implode("\n", $lines) . "\n\nReceived: " . $record['received_at'];
    @mail($cfg['notify_email'], $subject, $body, 'Content-Type: text/plain; charset=UTF-8');

    return $ok;
}

/**
 * Published blog posts for one site ("squad" or "work"), newest first.
 * Posts live in the data dir as posts.json; "draft": true hides a post.
 */
function blog_posts(string $site): array
{
    $file = config()['data_dir'] . '/posts.json';
    $all = is_file($file) ? (json_decode((string)file_get_contents($file), true) ?: []) : [];
    $out = [];
    foreach ($all as $p) {
        if (!is_array($p)) {
            continue;
        }
        if (($p['site'] ?? '') !== $site || !empty($p['draft'])) {
            continue;
        }
        $out[] = $p;
    }
    usort($out, fn(array $a, array $b): int => strcmp((string)($b['date'] ?? ''), (string)($a['date'] ?? '')));
    return $out;
}

function blog_post(string $site, string $slug): ?array
{
    foreach (blog_posts($site) as $p) {
        if (($p['slug'] ?? '') === $slug) {
            return $p;
        }
    }
    return null;
}

function post_fields(array $names): array
{
    $out = [];
    foreach ($names as $n) {
        $out[$n] = trim((string)($_POST[$n] ?? ''));
    }
    return $out;
}

function flash_set(string $key, string $msg): void
{
    $_SESSION['flash'][$key] = $msg;
}

function flash_get(string $key): ?string
{
    $msg = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $msg;
}
