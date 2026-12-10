<?php
declare(strict_types=1);

/**
 * Pure validation logic for the QuickPOS contact form.
 * No I/O, no globals, no output: it can be tested without a web server.
 */

const CONTACT_NAME_MIN = 2;
const CONTACT_NAME_MAX = 80;
const CONTACT_EMAIL_MAX = 254;
const CONTACT_MESSAGE_MIN = 10;
const CONTACT_MESSAGE_MAX = 1000;

/** Length in characters (not bytes), so Urdu / accented names are counted fairly. */
function contact_strlen(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

/**
 * Trim the raw form input and make sure every expected key is a string.
 *
 * @param array<string, mixed> $input Usually $_POST.
 * @return array{name: string, email: string, message: string}
 */
function contact_clean(array $input): array
{
    $clean = [];
    foreach (['name', 'email', 'message'] as $field) {
        $value = $input[$field] ?? '';
        $clean[$field] = is_string($value) ? trim($value) : '';
    }
    return $clean;
}

/**
 * Validate the contact form.
 *
 * @param array<string, mixed> $input Raw input (e.g. $_POST).
 * @return array<string, string> Error message per field; an empty array means the input is valid.
 */
function validate_contact(array $input): array
{
    $data = contact_clean($input);
    $errors = [];

    // Name: required, 2-80 characters, no control characters / line breaks.
    if ($data['name'] === '') {
        $errors['name'] = 'Please enter your name.';
    } elseif (contact_strlen($data['name']) < CONTACT_NAME_MIN) {
        $errors['name'] = 'Your name must be at least ' . CONTACT_NAME_MIN . ' characters long.';
    } elseif (contact_strlen($data['name']) > CONTACT_NAME_MAX) {
        $errors['name'] = 'Your name must not be longer than ' . CONTACT_NAME_MAX . ' characters.';
    } elseif (preg_match('/[\x00-\x1F\x7F]/', $data['name']) === 1) {
        $errors['name'] = 'Your name contains characters that are not allowed.';
    }

    // Email: required, valid format, max 254 characters (RFC 5321 limit).
    if ($data['email'] === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (contact_strlen($data['email']) > CONTACT_EMAIL_MAX) {
        $errors['email'] = 'Your email address is too long.';
    } elseif (filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Please enter a valid email address, for example name@example.com.';
    }

    // Message: required, 10-1000 characters.
    if ($data['message'] === '') {
        $errors['message'] = 'Please write a message.';
    } elseif (contact_strlen($data['message']) < CONTACT_MESSAGE_MIN) {
        $errors['message'] = 'Your message is too short. Please write at least ' . CONTACT_MESSAGE_MIN . ' characters.';
    } elseif (contact_strlen($data['message']) > CONTACT_MESSAGE_MAX) {
        $errors['message'] = 'Your message is too long. Please keep it under ' . CONTACT_MESSAGE_MAX . ' characters.';
    }

    return $errors;
}
