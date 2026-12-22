<?php

declare(strict_types=1);

require_once __DIR__ . '/event-upload.php';

function findEventForEdit(PDO $database, int $id, bool $lock = false): ?array
{
    $sql = 'SELECT id, title, description, starts_at, ends_at, location, price,
                   minimum_age, category_id, scene_id, image_filename, edit_revision
            FROM events WHERE id = ?';
    $query = $database->prepare($lock ? $sql . ' FOR UPDATE' : $sql);
    $query->execute([$id]);
    $event = $query->fetch(PDO::FETCH_ASSOC);
    return $event === false ? null : $event;
}

function eventVersion(array $event): string
{
    return hash('sha256', serialize($event));
}

function lockEventAndCheckVersion(PDO $database, int $id, mixed $expectedVersion): array
{
    $event = findEventForEdit($database, $id, true);
    return [$event, $event !== null && eventVersion($event) !== $expectedVersion];
}

function eventFormValues(array $event, array $fields): array
{
    $values = [];
    foreach ($fields as $name => $field) {
        $value = (string) $event[$name];
        $values[$name] = isset($field['type']) ? str_replace(' ', 'T', $value) : $value;
    }
    return $values;
}

function validExistingEventImage(?string $filename): ?string
{
    $url = eventImageUrl($filename);
    if ($url === null) {
        return null;
    }

    $path = __DIR__ . '/../public/' . rawurldecode($url);
    $info = @getimagesize($path);
    $format = EVENT_IMAGE_FORMATS[$info[2] ?? 0]['extension'] ?? null;
    // Existing images can be larger than new uploads. A resource limit does not establish corruption.
    return $format !== null && decodeEventImage($path, $format) !== 'invalid' ? $url : null;
}

function updateEventWithUpload(PDO $database, int $id, string $version, array $event, ?array $upload): ?array
{
    $database->beginTransaction();
    try {
        [$current, $conflict] = lockEventAndCheckVersion($database, $id, $version);
        if ($current === null) {
            throw new RuntimeException('Arrangementet findes ikke længere.');
        }
        if ($conflict) {
            $database->rollBack();
            return $current;
        }

        $oldFilename = $current['image_filename'];
        $query = $database->prepare(<<<SQL
            UPDATE events
            SET title = :title, description = :description, starts_at = :starts_at,
                ends_at = :ends_at, location = :location, price = :price, minimum_age = :minimum_age,
                category_id = :category_id, scene_id = :scene_id, image_filename = :image_filename,
                edit_revision = edit_revision + 1
            WHERE id = :id
            SQL);
        $query->execute([...$event, 'image_filename' => $upload['filename'] ?? $oldFilename, 'id' => $id]);
        if ($upload !== null) {
            storeEventUpload($upload);
        }
    } catch (Throwable $error) {
        if ($database->inTransaction()) {
            $database->rollBack();
        }
        throw $error;
    }

    // Keep the new file if the connection drops during commit and the outcome is unknown.
    $database->commit();
    if ($upload !== null) {
        removeUnusedCmsEventImage($database, $oldFilename);
    }
    return null;
}

function removeUnusedCmsEventImage(PDO $database, ?string $filename): void
{
    if ($filename === null || !isCmsEventImage($filename)) {
        return;
    }

    // CMS writes either retain their own reference or assign a new unique filename.
    try {
        $query = $database->prepare('SELECT 1 FROM events WHERE image_filename = ? LIMIT 1');
        $query->execute([$filename]);
        $isReferenced = $query->fetchColumn() !== false;
    } catch (PDOException $error) {
        error_log($error->getMessage());
        return;
    }

    $path = __DIR__ . '/../public/uploads/' . $filename;
    if (!$isReferenced && is_file($path) && !@unlink($path) && is_file($path)) {
        error_log('Kunne ikke fjerne det tidligere arrangementsbillede: ' . $filename);
    }
}
