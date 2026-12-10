<?php
declare(strict_types=1);

/** Escape a value for safe HTML output. */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Prefix for in-page anchors. On the home page ("#features") they scroll in place;
 * on any other script that renders the page (contact.php, thank-you.php) they go back to index.php.
 */
function home_prefix(): string
{
    return basename($_SERVER['SCRIPT_NAME'] ?? 'index.php') === 'index.php' ? '' : 'index.php';
}

/**
 * Public paths of the asset files in assets/<dir> with the given extension, sorted by file name.
 *
 * @return list<string>
 */
function asset_files(string $dir, string $extension): array
{
    $files = glob(__DIR__ . '/../assets/' . $dir . '/*.' . $extension) ?: [];
    sort($files);
    return array_map(static fn (string $file): string => 'assets/' . $dir . '/' . basename($file), $files);
}
