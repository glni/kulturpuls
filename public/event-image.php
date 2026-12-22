<?php

declare(strict_types=1);

const EVENT_IMAGE_EXTENSIONS = [
    IMAGETYPE_JPEG => 'jpg',
    IMAGETYPE_PNG => 'png',
    IMAGETYPE_WEBP => 'webp',
    IMAGETYPE_GIF => 'gif',
    IMAGETYPE_AVIF => 'avif',
];

function isCmsEventImage(string $filename): bool
{
    return preg_match('/\A[a-f0-9]{32}\.(?:jpg|png|webp)\z/', $filename) === 1;
}

function eventImageUrl(?string $filename): ?string
{
    if ($filename === null || !preg_match('/\A[^\/\\\\\x00]+\.(?:png|jpe?g|webp|gif|avif)\z/i', $filename)) {
        return null;
    }

    $isLegacyUpload = preg_match('/\Alegacy-[a-f0-9]{64}\.(?:jpg|png|webp|gif|avif)\z/', $filename) === 1;
    $directory = (isCmsEventImage($filename) || $isLegacyUpload)
        && is_file(__DIR__ . '/uploads/' . $filename) ? 'uploads/' : 'assets/';
    return is_file(__DIR__ . '/' . $directory . $filename) ? $directory . rawurlencode($filename) : null;
}
