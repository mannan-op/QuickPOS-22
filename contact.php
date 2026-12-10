<?php
declare(strict_types=1);

/**
 * Contact form handler (POST only).
 *  - invalid input -> the landing page is re-rendered with error messages and the old values
 *  - valid input   -> simulated submission, redirect to thank-you.php (no database, no email)
 */

require __DIR__ . '/src/ContactValidator.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Location: index.php#contact', true, 303);
    exit;
}

$contact_old = contact_clean($_POST);
$contact_errors = validate_contact($_POST);

if ($contact_errors === []) {
    session_start();
    $_SESSION['contact_name'] = $contact_old['name'];
    session_write_close();
    header('Location: thank-you.php', true, 303);
    exit;
}

http_response_code(422);
require __DIR__ . '/index.php';
