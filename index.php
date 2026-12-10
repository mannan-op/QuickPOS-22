<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

// When contact.php re-renders this page after a failed submission it provides these variables.
$contact_errors = $contact_errors ?? [];
$contact_old = $contact_old ?? ['name' => '', 'email' => '', 'message' => ''];

$page_title = 'QuickPOS | Fast, simple point of sale for growing shops';

// Page sections in display order. Each one lives in includes/<name>.php.
$sections = ['hero', 'features', 'pricing', 'contact'];

require __DIR__ . '/includes/header.php';
?>
<main id="main">
<?php foreach ($sections as $section): ?>
<?php if (is_file(__DIR__ . '/includes/' . $section . '.php')) { require __DIR__ . '/includes/' . $section . '.php'; } ?>
<?php endforeach; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
