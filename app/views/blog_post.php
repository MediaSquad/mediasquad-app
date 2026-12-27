<?php
/** @var string $site */ /** @var array $post */
$postTitle = (string)($post['title'] ?? 'Blog post');
if (($site ?? 'work') === 'squad') {
    $title = $postTitle . ' — Squad AI Blog';
    $brand = 'Squad <span class="grad">AI</span>';
} else {
    $title = $postTitle . ' — Media Squad Marketing Blog';
    $brand = 'Agentic <span class="grad">Media Squad</span>';
    $previewBadge = true;
}
$metaDescription = (string)($post['meta_description'] ?? $post['excerpt'] ?? '');
if (!empty($post['meta_title'])) {
    $title = (string)$post['meta_title'];
}
$ogTitle = $title;
$ogDescription = $metaDescription;
if (!empty($post['image'])) {
    $ogImage = 'https://' . (($site ?? 'work') === 'squad' ? 'squadaiteam.com' : 'mediasquad.marketing') . (string)$post['image'];
}
require __DIR__ . '/_head.php';
?>
<section>
  <p class="small"><a href="/blog">← Back to the blog</a></p>
  <h1><?= e($postTitle) ?></h1>
  <p class="small"><?= e(date('F j, Y', strtotime((string)($post['date'] ?? '')) ?: time())) ?></p>
  <hr class="rule">
<?php if (!empty($post['image'])): ?>
  <p><img src="<?= e((string)$post['image']) ?>" alt="<?= e((string)($post['image_alt'] ?? '')) ?>" title="<?= e((string)($post['image_title'] ?? '')) ?>" style="width:100%;height:auto;border-radius:var(--radius);border:1px solid var(--card-border);box-shadow:var(--shadow)"></p>
<?php endif; ?>
  <?= (string)($post['body'] ?? '') ?>
  <p style="margin-top:20px"><a class="btn ghost" href="/blog">More from the blog</a></p>
</section>
<?php require __DIR__ . '/_foot.php'; ?>
