<?php
declare(strict_types=1);

require __DIR__ . '/includes/helpers.php';

session_start();
$name = isset($_SESSION['contact_name']) && is_string($_SESSION['contact_name']) ? $_SESSION['contact_name'] : '';
unset($_SESSION['contact_name']);

$page_title = 'Thank you | QuickPOS';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="thanks">
  <div class="container thanks__box">
    <span class="thanks__icon" aria-hidden="true">
      <svg viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
    </span>
    <h1><?= $name !== '' ? 'Thank you, ' . e($name) . '!' : 'Thank you!' ?></h1>
    <p>Your message has been received. A member of the QuickPOS team will get back to you within one business day.</p>
    <p class="thanks__note">This is a demo project, so nothing was actually stored or emailed.</p>
    <a class="btn btn--primary" href="index.php">Back to home</a>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
