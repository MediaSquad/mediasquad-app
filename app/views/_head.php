<?php /** @var string $title */ /** @var string $brand */
$__host = strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? '')[0]);
$__isPublic = in_array($__host, ['mediasquad.marketing', 'www.mediasquad.marketing', 'squadaiteam.com', 'www.squadaiteam.com'], true);
$__canonicalHost = str_starts_with($__host, 'www.') ? substr($__host, 4) : $__host;
$__canonicalPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Media Squad') ?></title>
<?php if (!empty($metaDescription)): ?><meta name="description" content="<?= e($metaDescription) ?>">
<?php endif; ?>
<?php if (!empty($ogTitle)): ?><meta property="og:title" content="<?= e($ogTitle) ?>">
<?php endif; ?>
<?php if (!empty($ogDescription)): ?><meta property="og:description" content="<?= e($ogDescription) ?>">
<?php endif; ?>
<?php if (!empty($ogImage)): ?><meta property="og:image" content="<?= e($ogImage) ?>">
<meta property="og:type" content="article">
<?php endif; ?>
<meta name="robots" content="<?= $__isPublic ? 'index, follow' : 'noindex, nofollow' ?>">
<?php if ($__isPublic): ?><link rel="canonical" href="https://<?= e($__canonicalHost . $__canonicalPath) ?>"><?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Barlow:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<div class="wrap">
<header class="site">
  <div class="wordmark"><?= $brand ?? 'Media <span class="grad">Squad</span>' ?></div>
  <?php if (!empty($mainNav)): ?>
  <nav class="site-nav">
    <a href="#cmo">Fractional CMO</a>
    <a href="#social">Social</a>
    <a href="#get-found">Get Found</a>
    <a href="#ai-plan">2027 AI Plan</a>
    <a href="#squad">The Squad</a>
    <a href="#levels">Levels</a>
    <a href="#proof">Proof</a>
    <a href="#faq">FAQ</a>
    <a class="btn grad" href="<?= e(config()['booking_url']) ?>">Book a diagnostic call</a>
  </nav>
  <?php endif; ?>
  <?php if (!empty($previewBadge) && !$__isPublic): ?><span class="badge preview">Preview</span><?php endif; ?>
</header>
