<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

$page_title = $page_title ?? 'QuickPOS';
$prefix = home_prefix();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page_title) ?></title>
  <meta name="description" content="QuickPOS is a fast, easy point-of-sale system for shops, cafes and pharmacies: billing, inventory, analytics and customers in one place.">
  <meta name="theme-color" content="#0b1f2e">
  <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
<?php
  // Every stylesheet in assets/css and script in assets/js is loaded in file-name order
  // (00-base.css first), so each section can ship its own file without editing this header.
  foreach (asset_files('css', 'css') as $css): ?>
  <link rel="stylesheet" href="<?= e($css) ?>">
<?php endforeach; foreach (asset_files('js', 'js') as $js): ?>
  <script src="<?= e($js) ?>" defer></script>
<?php endforeach; ?>
</head>
<body>
<a class="skip-link" href="#main">Skip to main content</a>

<header class="site-header" id="top">
  <div class="container site-header__bar">
    <a class="brand" href="<?= e($prefix) ?>#top" aria-label="QuickPOS home">
      <span class="brand__mark" aria-hidden="true">
        <svg viewBox="0 0 32 32" width="32" height="32"><rect width="32" height="32" rx="9" fill="#14b8a6"/><path d="M18.2 5.5 9 18h6.2l-1.4 8.5L23 14h-6.3z" fill="#0b1f2e"/></svg>
      </span>
      <span class="brand__name">Quick<span>POS</span></span>
    </a>

    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="Open menu">
      <span class="nav-toggle__bars" aria-hidden="true"></span>
    </button>

    <nav class="nav" id="primary-nav" aria-label="Primary">
      <ul class="nav__list">
        <li><a href="<?= e($prefix) ?>#features">Features</a></li>
        <li><a href="<?= e($prefix) ?>#pricing">Pricing</a></li>
        <li><a href="<?= e($prefix) ?>#contact">Contact</a></li>
      </ul>
      <a class="btn btn--primary btn--sm nav__cta" href="<?= e($prefix) ?>#pricing">Sign Up</a>
    </nav>
  </div>
</header>
