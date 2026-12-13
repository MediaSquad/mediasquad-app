<?php
$title = 'Not found';
require __DIR__ . '/_head.php';
?>
<section class="hero">
  <h1>That link <span class="grad-text">isn't live</span></h1>
  <p class="sub"><?= e($message ?? 'The page you asked for does not exist here. If you received this link from Media Squad, reply to that email and we will re-send it.') ?></p>
  <p><a class="btn ghost" href="/">Back to the start</a></p>
</section>
<?php require __DIR__ . '/_foot.php'; ?>
