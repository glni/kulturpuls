<?php

declare(strict_types=1);

const EVENT_UPLOAD_MAX_BYTES = 5 * 1024 * 1024;

function validateEventUpload(mixed $upload, array &$errors): ?array
{
    $status = is_array($upload) ? ($upload['error'] ?? null) : null;
    if ($status === UPLOAD_ERR_NO_FILE || $upload === null) {
        $errors['image'] = 'Vælg et billede.';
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
    $extension = match ($info[2] ?? null) {
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG => 'png',
        IMAGETYPE_WEBP => 'webp',
        default => null,
    };
    if ($extension === null) {
        $errors['image'] = 'Vælg et gyldigt JPEG-, PNG- eller WebP-billede.';
        return null;
    }
    // Decode the complete file, including animation frames, in a separate process with bounded resources.
    $process = proc_open([
        '/usr/bin/magick', '-regard-warnings',
        '-limit', 'memory', '64MiB', '-limit', 'map', '128MiB', '-limit', 'disk', '512MiB',
        '-limit', 'thread', '1', '-limit', 'time', '15',
        $extension . ':' . $path, 'null:',
    ], [
        ['file', '/dev/null', 'r'],
        ['file', '/dev/null', 'w'],
        ['file', '/dev/null', 'w'],
    ], $pipes);
    if (!is_resource($process) || proc_close($process) !== 0) {
        $errors['image'] = 'Billedet kunne ikke læses. Vælg et gyldigt JPEG-, PNG- eller WebP-billede.';
        return null;
    }

    return ['path' => $path, 'filename' => bin2hex(random_bytes(16)) . '.' . $extension];
}

function createEventWithUpload(PDO $database, array $event, array $upload): void
{
    $destination = __DIR__ . '/../public/uploads/' . $upload['filename'];
    $database->beginTransaction();
    try {
        $query = $database->prepare(<<<SQL
            INSERT INTO events (title, description, starts_at, ends_at, location, price,
                                minimum_age, category_id, scene_id, image_filename)
            VALUES (:title, :description, :starts_at, :ends_at, :location, :price,
                    :minimum_age, :category_id, :scene_id, :image_filename)
            SQL);
        $query->execute([...$event, 'image_filename' => $upload['filename']]);
        if (!@move_uploaded_file($upload['path'], $destination)) {
            throw new RuntimeException('Billedet kunne ikke gemmes i uploadmappen.');
        }
    } catch (Throwable $error) {
        if ($database->inTransaction()) {
            $database->rollBack();
        }
        throw $error;
    }

    // Keep the file if the connection drops during commit and the outcome is unknown.
    $database->commit();
}
