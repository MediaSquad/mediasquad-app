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
require __DIR__ . '/_head.php';
?>
<section>
  <p class="small"><a href="/blog">← Back to the blog</a></p>
  <h1><?= e($postTitle) ?></h1>
  <p class="small"><?= e(date('F j, Y', strtotime((string)($post['date'] ?? '')) ?: time())) ?></p>
  <hr class="rule">
  <?= (string)($post['body'] ?? '') ?>
  <p style="margin-top:20px"><a class="btn ghost" href="/blog">More from the blog</a></p>
</section>
<?php require __DIR__ . '/_foot.php'; ?>
