<?php

declare(strict_types=1);

require __DIR__ . '/database.php';

$eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$eventId) {
    http_response_code(404);
    exit;
}

$statement = connectToDatabase()->prepare(
    'SELECT image_data, media_type FROM event_images WHERE event_id = :event_id'
);
$statement->execute(['event_id' => $eventId]);
$image = $statement->fetch(PDO::FETCH_ASSOC);

if (!$image || !in_array($image['media_type'], ['image/png', 'image/jpeg', 'image/webp', 'image/gif', 'image/avif'], true)) {
    http_response_code(404);
    exit;
}

header('Content-Type: ' . $image['media_type']);
header('X-Content-Type-Options: nosniff');
echo $image['image_data'];
