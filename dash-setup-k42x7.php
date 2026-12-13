<?php
// One-time dashboard password setup. Works ONLY while no dash password hash
// exists yet, and only with the private key in the URL. Amy sets her own
// password here; it is hashed on the server and never sent anywhere.
// This file is deleted right after first use.
declare(strict_types=1);

const SETUP_KEY = 'k42x7-amy-only-9f3';

$cfg = require __DIR__ . '/app/config.php';
$hashFile = $cfg['data_dir'] . '/dash_hash.txt';

$already = false;
if (is_file($hashFile)) {
    $stored = trim((string)file_get_contents($hashFile));
    $already = str_starts_with($stored, '$2y$') || str_starts_with($stored, '$argon2');
}

$msg = '';
$done = false;
if (!$already && ($_GET['k'] ?? '') === SETUP_KEY && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $pw = (string)($_POST['password'] ?? '');
    $pw2 = (string)($_POST['password2'] ?? '');
    if (strlen($pw) < 10) {
        $msg = 'Use at least 10 characters.';
    } elseif ($pw !== $pw2) {
        $msg = 'The two passwords did not match.';
    } else {
        $hash = password_hash($pw, PASSWORD_DEFAULT);
        if (file_put_contents($hashFile, $hash . PHP_EOL, LOCK_EX) !== false) {
            $done = true;
        } else {
            $msg = 'Could not save. Tell Muse.';
        }
    }
}
?><!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Set your Dash password</title>
<style>
body{font-family:system-ui,sans-serif;background:#FAF7F2;color:#08080C;margin:0;padding:40px 20px}
.card{max-width:440px;margin:0 auto;background:#fff;border:1px solid #e7e0d4;border-radius:14px;padding:28px}
h1{font-size:22px;margin:0 0 8px}p{color:#444;line-height:1.5}
label{display:block;margin:16px 0 6px;font-weight:600}
input{width:100%;padding:12px;border:1px solid #ccc;border-radius:8px;font-size:16px;box-sizing:border-box}
button{margin-top:20px;width:100%;padding:13px;border:0;border-radius:8px;font-size:16px;font-weight:700;color:#fff;background:linear-gradient(90deg,#02D8F3,#3876FF,#9356F5,#ED46B5);cursor:pointer}
.err{background:#fdecec;border:1px solid #f3b8b8;padding:10px 14px;border-radius:8px}
.ok{background:#e9f9ee;border:1px solid #a9dcb6;padding:10px 14px;border-radius:8px}
a{color:#3876FF}
</style></head><body><div class="card">
<h1>Media Squad Dash — set your password</h1>
<?php if ($already): ?>
  <p class="ok">A dashboard password is already set. This setup page no longer works.</p>
  <p><a href="https://dash.mediasquad.marketing/">Go to your Dash →</a></p>
<?php elseif ($done): ?>
  <p class="ok">Password set. Your Dash login is live.</p>
  <p><a href="https://dash.mediasquad.marketing/">Go to your Dash and sign in →</a></p>
<?php elseif (($_GET['k'] ?? '') !== SETUP_KEY): ?>
  <p class="err">This setup link is missing its private key.</p>
<?php else: ?>
  <p>Private. Amy only. Pick the password you'll use for dash.mediasquad.marketing. It's stored only as a scrambled hash on your own server — nobody can read it back, including Muse.</p>
  <?php if ($msg): ?><p class="err"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
  <form method="post">
    <label>New password (10+ characters)</label>
    <input name="password" type="password" required autocomplete="new-password">
    <label>Type it again</label>
    <input name="password2" type="password" required autocomplete="new-password">
    <button type="submit">Set my password</button>
  </form>
<?php endif; ?>
</div></body></html>
