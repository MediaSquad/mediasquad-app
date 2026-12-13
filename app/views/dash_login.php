<?php
$title = 'Dash — sign in';
require __DIR__ . '/_head.php';
$err = flash_get('error');
?>
<section class="hero">
  <h1>Media Squad <span class="grad-text">Dash</span></h1>
  <p class="sub">Private. Amy only.</p>
  <?php if (!empty($disabled)): ?>
    <div class="notice error">Dashboard login is not configured yet — the password hash in app/config.php still needs to be set (see README-DEPLOY.md).</div>
  <?php else: ?>
    <?php if ($err): ?><div class="notice error"><?= e($err) ?></div><?php endif; ?>
    <form class="lead" method="post" action="/login">
      <label>Password <input name="password" type="password" required autocomplete="current-password"></label>
      <button class="btn grad" type="submit">Sign in</button>
    </form>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/_foot.php'; ?>
