<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit(1);
}

require __DIR__ . '/../public/database.php';
require __DIR__ . '/../public/event-image.php';

function storeLegacyEventImage(string $directory, string $data): string
{
    $info = @getimagesizefromstring($data);
    $extension = EVENT_IMAGE_FORMATS[$info[2] ?? 0]['extension'] ?? null;
    if ($extension === null) {
        throw new RuntimeException('Billedformatet kunne ikke genkendes. Originalen er bevaret i MySQL.');
    }

    $checksum = hash('sha256', $data);
    $filename = 'legacy-' . $checksum . '.' . $extension;
    $destination = $directory . '/' . $filename;
    if (is_file($destination)) {
        if (hash_file('sha256', $destination) !== $checksum) {
            throw new RuntimeException('Den eksisterende billedfil svarer ikke til originalen i MySQL.');
        }
        return $filename;
    }

    $temporary = tempnam($directory, '.migration-');
    if ($temporary === false) {
        throw new RuntimeException('Kunne ikke oprette en midlertidig billedfil.');
    }
    try {
        if (dirname($temporary) !== $directory
            || file_put_contents($temporary, $data) !== strlen($data)
            || !chmod($temporary, 0644)
            || !rename($temporary, $destination)) {
            throw new RuntimeException('Kunne ikke gemme billedet i uploadvolumenet.');
        }
    } finally {
        if (is_file($temporary)) {
            unlink($temporary);
        }
    }
    return $filename;
}

try {
    $database = connectToDatabase();
    $column = $database->query("SELECT 1 FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'events' AND COLUMN_NAME = 'image_filename'");
    $hasImageFilename = $column->fetchColumn() !== false;
    $column->closeCursor();
    if (!$hasImageFilename) {
        try {
            $database->exec('ALTER TABLE events ADD COLUMN image_filename VARCHAR(255) NULL');
        } catch (PDOException $error) {
            if (($error->errorInfo[1] ?? null) !== 1060) {
                throw $error;
            }
        }
    }

    $table = $database->query("SELECT 1 FROM information_schema.TABLES
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'event_images'");
    if ($table->fetchColumn() === false) {
        fwrite(STDOUT, "Billedfeltet er klar. Databasen indeholder ingen ældre billedtabel.\n");
        exit(0);
    }
    $table->closeCursor();

    $eventIds = $database->query("SELECT event_images.event_id
        FROM event_images JOIN events ON events.id = event_images.event_id
        WHERE events.image_filename IS NULL OR events.image_filename = ''
        ORDER BY event_images.event_id")->fetchAll(PDO::FETCH_COLUMN);
    $read = $database->prepare('SELECT image_data FROM event_images WHERE event_id = ?');
    $update = $database->prepare("UPDATE events SET image_filename = ? WHERE id = ?
        AND (image_filename IS NULL OR image_filename = '')");
    $directory = realpath(__DIR__ . '/../public/uploads');
    if ($eventIds !== [] && ($directory === false || !is_writable($directory))) {
        throw new RuntimeException('Uploadvolumenet skal være monteret og skrivbart.');
    }

    $migrated = 0;
    $failed = 0;
    foreach ($eventIds as $eventId) {
        $read->execute([$eventId]);
        $data = $read->fetchColumn();
        $read->closeCursor();
        if ($data === false) {
            continue;
        }

        try {
            $filename = storeLegacyEventImage($directory, $data);
            $update->execute([$filename, $eventId]);
            $migrated += $update->rowCount();
        } catch (RuntimeException $error) {
            fwrite(STDERR, "Arrangement $eventId: " . $error->getMessage() . PHP_EOL);
            $failed++;
        }
    }
    fwrite(STDOUT, "$migrated billedhenvisninger blev migreret. $failed kunne ikke migreres.\n");
    exit($failed === 0 ? 0 : 1);
} catch (RuntimeException $error) {
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}
