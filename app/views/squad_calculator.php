<?php
$title = 'Missed-Call Cost Calculator — Squad AI';
$brand = 'Squad <span class="grad">AI</span>';
require __DIR__ . '/_head.php';
?>
<section class="hero">
  <h1>What are <span class="grad-text">missed calls</span> costing you?</h1>
  <p class="sub">Four honest numbers. Thirty seconds. This is the math most trades businesses never run.</p>
</section>
<section>
  <?php require __DIR__ . '/_calc_missed.php'; ?>
  <p style="margin-top:18px">
    <a class="btn grad" href="<?= e(config()['booking_url']) ?>">Book your free 15-minute evaluation</a>
    <a class="btn ghost" href="/">Back to Squad AI</a>
  </p>
</section>
<?php require __DIR__ . '/_foot.php'; ?>
