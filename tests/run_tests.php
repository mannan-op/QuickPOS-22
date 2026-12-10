<?php
declare(strict_types=1);

/**
 * Plain-PHP tests for the contact form validator (no composer / PHPUnit needed).
 * Run with:  php tests/run_tests.php
 * Exit code: 0 when every assertion passes, 1 otherwise (so CI fails on any broken assertion).
 */

require __DIR__ . '/../src/ContactValidator.php';

$passed = 0;
$failed = 0;

function check(string $label, bool $condition): void
{
    global $passed, $failed;
    if ($condition) {
        $passed++;
        echo "  PASS  {$label}\n";
    } else {
        $failed++;
        echo "  FAIL  {$label}\n";
    }
}

/** A valid base input; each test overrides one field. */
function sample(array $override = []): array
{
    return array_merge([
        'name' => 'Abdul Mannan',
        'email' => 'abdul@example.com',
        'message' => 'I would like a demo of QuickPOS for my shop.',
    ], $override);
}

echo "QuickPOS contact validator tests\n";
echo str_repeat('-', 40) . "\n";

// 1. Empty name
$errors = validate_contact(sample(['name' => '']));
check('empty name is rejected', isset($errors['name']));

// 2. Whitespace-only name (trimming turns it into an empty name)
$errors = validate_contact(sample(['name' => "   \t  "]));
check('whitespace-only name is rejected', isset($errors['name']));

// 3. Invalid email formats
foreach (['not-an-email', 'abdul@', '@example.com', 'abdul example@x.com', 'a@b'] as $bad) {
    $errors = validate_contact(sample(['email' => $bad]));
    check("invalid email '{$bad}' is rejected", isset($errors['email']));
}

// 4. Empty email
$errors = validate_contact(sample(['email' => '']));
check('empty email is rejected', isset($errors['email']));

// 5. Empty message
$errors = validate_contact(sample(['message' => '']));
check('empty message is rejected', isset($errors['message']));

// 6. Overlong message (1001 characters)
$errors = validate_contact(sample(['message' => str_repeat('a', 1001)]));
check('message longer than 1000 characters is rejected', isset($errors['message']));

// 7. Message exactly at the limit is accepted
$errors = validate_contact(sample(['message' => str_repeat('a', 1000)]));
check('message of exactly 1000 characters is accepted', $errors === []);

// 8. Overlong name
$errors = validate_contact(sample(['name' => str_repeat('n', 81)]));
check('name longer than 80 characters is rejected', isset($errors['name']));

// 9. Valid input is accepted
$errors = validate_contact(sample());
check('valid input is accepted (no errors)', $errors === []);

// 10. Surrounding whitespace is trimmed, so padded valid input is still accepted
$errors = validate_contact(sample(['name' => '  Abdul  ', 'email' => ' abdul@example.com ']));
check('valid input with surrounding spaces is accepted after trimming', $errors === []);

// 11. Missing keys and non-string values do not crash and count as empty
$errors = validate_contact([]);
check('missing fields produce an error for every field', count($errors) === 3);
$errors = validate_contact(['name' => ['x'], 'email' => 'abdul@example.com', 'message' => 'Hello there, QuickPOS!']);
check('array passed as name is rejected', isset($errors['name']));

// 12. Several problems are reported together, one message per field
$errors = validate_contact(['name' => '', 'email' => 'bad', 'message' => '']);
check('all three invalid fields are reported together', array_keys($errors) === ['name', 'email', 'message']);

// 13. contact_clean trims
$clean = contact_clean(['name' => "  Ali \n", 'email' => ' a@b.co ', 'message' => '  hi  ']);
check('contact_clean trims every field', $clean === ['name' => 'Ali', 'email' => 'a@b.co', 'message' => 'hi']);

// 14. Boundary tests for name length (QP-27)
$errors = validate_contact(sample(['name' => str_repeat('n', 80)]));
check('name of exactly 80 characters is accepted', $errors === []);
$errors = validate_contact(sample(['name' => 'A']));
check('1-character name is rejected (minimum is 2)', isset($errors['name']));

echo str_repeat('-', 40) . "\n";
echo "{$passed} passed, {$failed} failed\n";

exit($failed === 0 ? 0 : 1);
