<?php

declare(strict_types=1);

require_once __DIR__ . '/../public/event-image.php';

const EVENT_UPLOAD_MAX_BYTES = 5 * 1024 * 1024;
const EVENT_UPLOAD_MAX_SIDE = 16000;
const EVENT_UPLOAD_MAX_PIXELS = 32_000_000;

function validateEventUpload(mixed $upload, array &$errors, bool $required): ?array
{
    $status = is_array($upload) ? ($upload['error'] ?? null) : null;
    if ($status === UPLOAD_ERR_NO_FILE || $upload === null) {
        if ($required) {
            $errors['image'] = 'Vælg et billede.';
        }
        return null;
    }
    if (in_array($status, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
        $errors['image'] = 'Billedet må højst fylde 5 MB.';
        return null;
    }
    if ($status !== UPLOAD_ERR_OK || !is_string($upload['tmp_name']) || !is_uploaded_file($upload['tmp_name'])) {
        $errors['image'] = 'Billedet kunne ikke uploades. Vælg filen igen.';
        return null;
    }

    $path = $upload['tmp_name'];
    if (filesize($path) > EVENT_UPLOAD_MAX_BYTES) {
        $errors['image'] = 'Billedet må højst fylde 5 MB.';
        return null;
    }

    $info = @getimagesize($path);
    $type = $info[2] ?? null;
    if (!in_array($type, [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
        $errors['image'] = 'Vælg et gyldigt JPEG-, PNG- eller WebP-billede.';
        return null;
    }
    [$width, $height] = $info;
    if ($width > EVENT_UPLOAD_MAX_SIDE || $height > EVENT_UPLOAD_MAX_SIDE
        || $width * $height > EVENT_UPLOAD_MAX_PIXELS) {
        $errors['image'] = 'Billedet må højst have 32 megapixel og 16.000 pixel på hver led.';
        return null;
    }

    $extension = EVENT_IMAGE_EXTENSIONS[$type];
    $decoding = decodeEventImage($path, $extension);
    if ($decoding !== 'valid') {
        $errors['image'] = match ($decoding) {
            'resource-limit' => 'Billedet kræver for meget behandling. Prøv mindre dimensioner eller færre animationsbilleder.',
            'unavailable' => 'Billedkontrollen er midlertidigt utilgængelig. Prøv igen senere.',
            default => 'Billedet kunne ikke læses. Vælg et gyldigt JPEG-, PNG- eller WebP-billede.',
        };
        return null;
    }

    return ['path' => $path, 'filename' => bin2hex(random_bytes(16)) . '.' . $extension];
}

function decodeEventImage(string $path, string $extension): string
{
    // Decode the complete file, including animation frames, in a separate process with bounded resources.
    $diagnostics = tmpfile();
    if ($diagnostics === false || !is_executable('/usr/bin/magick')) {
        return 'unavailable';
    }
    $process = proc_open([
        '/usr/bin/magick', '-regard-warnings',
        '-limit', 'memory', '64MiB', '-limit', 'map', '128MiB', '-limit', 'disk', '512MiB',
        '-limit', 'thread', '1', '-limit', 'time', '15',
        $extension . ':' . $path, 'null:',
    ], [
        ['file', '/dev/null', 'r'],
        ['file', '/dev/null', 'w'],
        $diagnostics,
    ], $pipes);
    if (!is_resource($process)) {
        return 'unavailable';
    }
    $status = proc_close($process);
    if ($status === 0) {
        return 'valid';
    }

    rewind($diagnostics);
    $message = stream_get_contents($diagnostics, 8192);
    if ($status === 127 || $message === false || $message === ''
        || preg_match('/no decode delegate|delegate library support not built-in/i', $message)) {
        return 'unavailable';
    }
    return preg_match('/resources? (?:limit|exhausted)|exceeds.*limit|limit exceeded|allocation failed|unable to extend cache/i', $message)
        ? 'resource-limit'
        : 'invalid';
}

function createEventWithUpload(PDO $database, array $event, array $upload): void
{
    $database->beginTransaction();
    try {
        $query = $database->prepare(<<<SQL
            INSERT INTO events (title, description, starts_at, ends_at, location, price,
                                minimum_age, category_id, scene_id, image_filename)
            VALUES (:title, :description, :starts_at, :ends_at, :location, :price,
                    :minimum_age, :category_id, :scene_id, :image_filename)
            SQL);
        $query->execute([...$event, 'image_filename' => $upload['filename']]);
        storeEventUpload($upload);
    } catch (Throwable $error) {
        if ($database->inTransaction()) {
            $database->rollBack();
        }
        throw $error;
    }

    // Keep the file if the connection drops during commit and the outcome is unknown.
    $database->commit();
}

function storeEventUpload(array $upload): void
{
    $destination = __DIR__ . '/../public/uploads/' . $upload['filename'];
    if (!@move_uploaded_file($upload['path'], $destination)) {
        throw new RuntimeException('Billedet kunne ikke gemmes i uploadmappen.');
    }
}
