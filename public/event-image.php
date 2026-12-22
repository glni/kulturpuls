<?php

declare(strict_types=1);

function isCmsEventImage(string $filename): bool
{
    return preg_match('/\A[a-f0-9]{32}\.(?:jpg|png|webp)\z/', $filename) === 1;
}

function eventImageUrl(?string $filename): ?string
{
    if ($filename === null || !preg_match('/\A[^\/\\\\\x00]+\.(?:png|jpe?g|webp|gif|avif)\z/i', $filename)) {
        return null;
    }

    $directory = isCmsEventImage($filename)
        && is_file(__DIR__ . '/uploads/' . $filename) ? 'uploads/' : 'assets/';
    return is_file(__DIR__ . '/' . $directory . $filename) ? $directory . rawurlencode($filename) : null;
}
