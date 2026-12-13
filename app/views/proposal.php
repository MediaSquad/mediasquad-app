<?php
/** @var array $p proposal record */
$title = 'Proposal for ' . ($p['client'] ?? 'Client');
require __DIR__ . '/_head.php';
$sec = $p['sections'] ?? [];
?>
<section class="hero">
  <?php if (!empty($p['sample'])): ?><span class="badge preview">Sample proposal</span><?php endif; ?>
  <h1>Proposal for <span class="grad-text"><?= e($p['client'] ?? '') ?></span></h1>
  <p class="sub">Prepared by Media Squad Marketing · <?= e($p['date'] ?? '') ?></p>
</section>

<section><h2>1 · The problem</h2><hr class="rule"><p><?= e($sec['problem'] ?? '') ?></p></section>
<section><h2>2 · Your priorities</h2><hr class="rule"><p><?= e($sec['priorities'] ?? '') ?></p></section>
<section><h2>3 · The engagement</h2><hr class="rule"><p><?= e($sec['engagement'] ?? '') ?></p></section>
<section><h2>4 · Outcomes</h2><hr class="rule"><p><?= e($sec['outcomes'] ?? '') ?></p></section>
<section>
  <h2>5 · Investment</h2><hr class="rule">
  <div class="card">
    <p class="result" style="font-size:1.6rem;font-weight:700"><?= e($p['investment'] ?? '') ?></p>
    <p class="small">One flat number. Scope caps and the full menu of what's included sit underneath this proposal; anything outside scope is quoted before work starts — never a surprise.</p>
  </div>
</section>
<section>
  <h2>6 · Next steps</h2><hr class="rule">
  <p><?= e($sec['next_steps'] ?? 'Book a short Google Meet and we will walk through it together.') ?></p>
  <p><a class="btn grad" href="<?= e(config()['booking_url']) ?>">Book the walkthrough</a></p>
</section>
<?php require __DIR__ . '/_foot.php'; ?>
