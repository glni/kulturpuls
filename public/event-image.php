<?php

declare(strict_types=1);

const CMS_EVENT_IMAGE_FORMATS = [
    IMAGETYPE_JPEG => ['extension' => 'jpg', 'mime' => 'image/jpeg', 'label' => 'JPEG'],
    IMAGETYPE_PNG => ['extension' => 'png', 'mime' => 'image/png', 'label' => 'PNG'],
    IMAGETYPE_WEBP => ['extension' => 'webp', 'mime' => 'image/webp', 'label' => 'WebP'],
];

const EVENT_IMAGE_FORMATS = CMS_EVENT_IMAGE_FORMATS + [
    IMAGETYPE_GIF => ['extension' => 'gif'],
    IMAGETYPE_AVIF => ['extension' => 'avif'],
];

function eventUploadFilenamePattern(): string
{
    $cms = implode('|', array_column(CMS_EVENT_IMAGE_FORMATS, 'extension'));
    $legacy = implode('|', array_column(EVENT_IMAGE_FORMATS, 'extension'));
    return '\A(?:[a-f0-9]{32}\.(?:' . $cms . ')|legacy-[a-f0-9]{64}\.(?:' . $legacy . '))\z';
}

function isCmsEventImage(string $filename): bool
{
    return !str_starts_with($filename, 'legacy-')
        && preg_match('/' . eventUploadFilenamePattern() . '/', $filename) === 1;
}

function eventImageUrl(?string $filename): ?string
{
    if ($filename === null || !preg_match('/\A[^\/\\\\\x00]+\.([^.]*)\z/', $filename, $match)) {
        return null;
    }

    $extension = strtolower($match[1]);
    $extension = $extension === 'jpeg' ? 'jpg' : $extension;
    if (!in_array($extension, array_column(EVENT_IMAGE_FORMATS, 'extension'), true)) {
        return null;
    }

    $directory = preg_match('/' . eventUploadFilenamePattern() . '/', $filename) === 1
        && is_file(__DIR__ . '/uploads/' . $filename) ? 'uploads/' : 'assets/';
    return is_file(__DIR__ . '/' . $directory . $filename) ? $directory . rawurlencode($filename) : null;
}
