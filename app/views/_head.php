<?php /** @var string $title */ /** @var string $brand */
$__host = strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? '')[0]);
$__isPublic = in_array($__host, ['mediasquad.marketing', 'www.mediasquad.marketing', 'squadaiteam.com', 'www.squadaiteam.com'], true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Media Squad') ?></title>
<meta name="robots" content="<?= $__isPublic ? 'index, follow' : 'noindex, nofollow' ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<div class="wrap">
<header class="site">
  <div class="wordmark"><?= $brand ?? 'Media <span class="grad">Squad</span>' ?></div>
  <?php if (!empty($previewBadge) && !$__isPublic): ?><span class="badge preview">Preview</span><?php endif; ?>
</header>
