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
      <span class="brand__name">QuickPOS</span>
    </a>
  </div>
</header>
