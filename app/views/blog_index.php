<?php
/** @var string $site */ /** @var array $posts */
if (($site ?? 'work') === 'squad') {
    $title = 'Blog — Squad AI';
    $brand = 'Squad <span class="grad">AI</span>';
    $blogSub = 'Plain-English notes on missed calls, follow-up, and putting AI to work in a trades business — with a human in the loop.';
} else {
    $title = 'Blog — Media Squad Marketing';
    $brand = 'Agentic <span class="grad">Media Squad</span>';
    $previewBadge = true;
    $blogSub = 'Plain-English notes on marketing that works — getting found, getting chosen, and keeping the customers you earn.';
}
require __DIR__ . '/_head.php';
?>
<section class="hero">
  <h1>From the <span class="grad-text">blog</span></h1>
  <p class="sub"><?= e($blogSub) ?></p>
</section>

<section>
  <?php if (empty($posts)): ?>
    <p class="sub">No posts yet — the first one is on its way. Check back soon.</p>
  <?php else: ?>
  <div class="grid">
    <?php foreach ($posts as $p): ?>
    <div class="card">
      <p class="small"><?= e(date('F j, Y', strtotime((string)($p['date'] ?? '')) ?: time())) ?></p>
<?php if (!empty($p['image'])): ?>
      <p><a href="/blog/<?= e((string)($p['slug'] ?? '')) ?>"><img src="<?= e((string)$p['image']) ?>" alt="<?= e((string)($p['image_alt'] ?? '')) ?>" title="<?= e((string)($p['image_title'] ?? '')) ?>" loading="lazy" style="width:100%;height:auto;border-radius:12px;border:1px solid var(--card-border)"></a></p>
<?php endif; ?>
      <h3><a href="/blog/<?= e((string)($p['slug'] ?? '')) ?>"><?= e((string)($p['title'] ?? '')) ?></a></h3>
      <p><?= e((string)($p['excerpt'] ?? '')) ?></p>
      <p><a href="/blog/<?= e((string)($p['slug'] ?? '')) ?>">Read more →</a></p>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/_foot.php'; ?>
