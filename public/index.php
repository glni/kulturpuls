<?php

declare(strict_types=1);

require __DIR__ . '/database.php';

const FESTIVAL_TIMEZONE = 'Europe/Copenhagen';

$now = new DateTimeImmutable('now', new DateTimeZone(FESTIVAL_TIMEZONE));
$database = connectToDatabase();
$categories = $database->query('SELECT id, name FROM categories ORDER BY name')->fetchAll(PDO::FETCH_KEY_PAIR);
$requestedCategoryId = $_GET['category'] ?? '';
$selectedCategoryId = is_string($requestedCategoryId) && isset($categories[$requestedCategoryId])
    ? $requestedCategoryId
    : '';
$requestedSearch = $_GET['q'] ?? '';
$search = is_string($requestedSearch) ? trim($requestedSearch) : '';
$program = $database->prepare(<<<SQL
    SELECT events.id, events.category_id, events.title, events.description, events.starts_at, events.ends_at,
           events.location, events.price, events.minimum_age, categories.name AS category,
           stages.name AS stage, events.image_filename,
           (
               LOCATE(:title_search COLLATE utf8mb4_0900_as_ci, events.title) > 0
               OR LOCATE(:description_search COLLATE utf8mb4_0900_as_ci, events.description) > 0
               OR LOCATE(:location_search COLLATE utf8mb4_0900_as_ci, events.location) > 0
           ) AS matches_search
    FROM events
    JOIN categories ON categories.id = events.category_id
    LEFT JOIN stages ON stages.id = events.scene_id
    WHERE events.ends_at > :now
       OR (events.ends_at IS NULL AND events.starts_at >= :today)
    ORDER BY events.starts_at, events.id
    SQL);
$program->execute([
    'now' => $now->format('Y-m-d H:i:s'),
    'today' => $now->format('Y-m-d 00:00:00'),
    'title_search' => $search,
    'description_search' => $search,
    'location_search' => $search,
]);
$events = $program->fetchAll(PDO::FETCH_ASSOC);
$hasCurrentEvents = $events !== [];
if ($selectedCategoryId !== '') {
    $events = array_filter(
        $events,
        static fn (array $event): bool => (string) $event['category_id'] === $selectedCategoryId,
    );
}
if ($search !== '') {
    $events = array_filter(
        $events,
        static fn (array $event): bool => (bool) $event['matches_search'],
    );
}

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function eventTime(string $value): string
{
    $date = new DateTimeImmutable($value, new DateTimeZone(FESTIVAL_TIMEZONE));
    return '<time datetime="' . $date->format('Y-m-d\TH:i') . '">'
        . $date->format('j.n.Y') . ' kl. ' . $date->format('H.i') . '</time>';
}

function eventPrice(?string $price): string
{
    return match (true) {
        $price === null => 'Pris ikke oplyst',
        (float) $price === 0.0 => 'Gratis',
        default => number_format((float) $price, str_ends_with($price, '.00') ? 0 : 2, ',', '.') . ' kr.',
    };
}

function eventImageUrl(?string $filename): ?string
{
    if ($filename === null || !preg_match('/\A[^\/\\\\\x00]+\.(?:png|jpe?g|webp|gif|avif)\z/i', $filename)) {
        return null;
    }

    return is_file(__DIR__ . '/assets/' . $filename) ? 'assets/' . rawurlencode($filename) : null;
}

?>
<!doctype html>
<html lang="da">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KULTURPULS – Festivalprogram</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page">
        <header class="site-header">
            <p class="brand">
                <picture>
                    <source media="(min-width: 68rem)" srcset="assets/puls-desktop.svg" width="69" height="37">
                    <img src="assets/puls.svg" alt="" width="51" height="27">
                </picture>
                KULTURPULS
            </p>
            <h1>Festivalprogram</h1>
        </header>

        <main>
            <form class="program-controls" method="get">
                <div class="program-search">
                    <img src="assets/soeg.svg" alt="" width="19" height="19">
                    <input type="search" name="q" value="<?= escape($search) ?>"
                           aria-label="Søg i programmet" placeholder="Søg i programmet">
                    <button type="submit" name="category" value="<?= escape($selectedCategoryId) ?>">Søg</button>
                </div>
                <div class="categories" role="group" aria-label="Kategorier">
                    <button type="submit" name="category" value="" aria-pressed="<?= $selectedCategoryId === '' ? 'true' : 'false' ?>">
                        <picture>
                            <source media="(min-width: 68rem)" srcset="assets/alle-desktop.svg" width="18" height="18">
                            <img src="assets/alle.svg" alt="" width="16" height="16">
                        </picture>
                        Alle
                    </button>
                    <?php
                    $categoryIcons = ['Musik' => 'musik', 'Kreative værksteder' => 'workshop'];
                    foreach ($categories as $categoryId => $categoryName):
                        $icon = $categoryIcons[$categoryName] ?? null;
                    ?>
                    <button type="submit" name="category" value="<?= escape((string) $categoryId) ?>"
                            aria-pressed="<?= $selectedCategoryId === (string) $categoryId ? 'true' : 'false' ?>">
                        <?php if ($icon !== null): ?>
                            <picture>
                                <source media="(min-width: 68rem)" srcset="assets/<?= $icon ?>-desktop.svg" width="18" height="18">
                                <img src="assets/<?= $icon ?>.svg" alt="" width="16" height="16">
                            </picture>
                        <?php endif; ?>
                        <?= escape($categoryName) ?>
                    </button>
                    <?php endforeach; ?>
                </div>
            </form>

            <?php if (!$hasCurrentEvents): ?>
                <p>Der er ingen kommende eller igangværende arrangementer lige nu</p>
            <?php elseif ($events === []): ?>
                <p>Ingen arrangementer matcher din søgning eller kategori</p>
                <p><a href="?">Ryd søgning og kategori</a></p>
            <?php else: ?>
                <div class="program-grid">
                    <?php foreach ($events as $event): ?>
                        <?php $imageUrl = eventImageUrl($event['image_filename']); ?>
                        <article class="event-card">
                            <div class="event-photo">
                                <?php if ($imageUrl !== null): ?>
                                    <img class="event-image" src="<?= escape($imageUrl) ?>" alt="">
                                <?php endif; ?>
                                <span class="event-category"><?= escape($event['category']) ?></span>
                            </div>
                            <div class="card-intro">
                                <h2 class="card-title">
                                    <button type="button" commandfor="event-<?= (int) $event['id'] ?>" command="show-modal" aria-haspopup="dialog">
                                        <?= escape($event['title']) ?>
                                        <picture class="card-arrow">
                                            <source media="(min-width: 68rem)" srcset="assets/pil-desktop.svg" width="31" height="31">
                                            <img src="assets/pil.svg" alt="" width="26" height="26">
                                        </picture>
                                    </button>
                                </h2>
                                <?php if ($event['description'] !== null && $event['description'] !== ''): ?>
                                    <p><?= escape($event['description']) ?></p>
                                <?php endif; ?>
                            </div>
                            <ul class="event-meta" role="list" aria-label="Tid, sted og pris">
                                <li>
                                    <picture>
                                        <source media="(min-width: 68rem)" srcset="assets/kalender-desktop.svg" width="18" height="18">
                                        <img src="assets/kalender.svg" alt="" width="16" height="16">
                                    </picture>
                                    <span><?= eventTime($event['starts_at']) ?></span>
                                </li>
                                <li>
                                    <picture>
                                        <source media="(min-width: 68rem)" srcset="assets/sted-desktop.svg" width="18" height="18">
                                        <img src="assets/sted.svg" alt="" width="16" height="16">
                                    </picture>
                                    <span><?= escape($event['location']) ?></span>
                                </li>
                                <li>
                                    <picture>
                                        <source media="(min-width: 68rem)" srcset="assets/pris-desktop.svg" width="18" height="18">
                                        <img src="assets/pris.svg" alt="" width="16" height="16">
                                    </picture>
                                    <strong><?= eventPrice($event['price']) ?></strong>
                                </li>
                            </ul>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <?php foreach ($events as $event): ?>
        <?php $imageUrl = eventImageUrl($event['image_filename']); ?>
        <dialog id="event-<?= (int) $event['id'] ?>" class="event-dialog" aria-labelledby="event-<?= (int) $event['id'] ?>-titel">
            <div class="event-photo">
                <?php if ($imageUrl !== null): ?>
                    <img class="event-image" src="<?= escape($imageUrl) ?>" alt="">
                <?php endif; ?>
                <span class="event-category"><?= escape($event['category']) ?></span>
                <button type="button" class="dialog-close" commandfor="event-<?= (int) $event['id'] ?>" command="close" aria-label="Luk detaljevisning" autofocus>
                    <img src="assets/luk.svg" alt="" width="24" height="24">
                </button>
            </div>
            <div class="dialog-content">
                <h2 id="event-<?= (int) $event['id'] ?>-titel"><?= escape($event['title']) ?></h2>
                <ul class="event-meta" role="list" aria-label="Tid, sted og pris">
                    <li>
                        <img src="assets/kalender-detalje.svg" alt="" width="20" height="20">
                        <span><?= eventTime($event['starts_at']) ?></span>
                    </li>
                    <li>
                        <img src="assets/sted-detalje.svg" alt="" width="20" height="20">
                        <span><?= escape($event['location']) ?></span>
                    </li>
                    <li>
                        <img src="assets/pris-detalje.svg" alt="" width="20" height="20">
                        <strong><?= eventPrice($event['price']) ?></strong>
                    </li>
                    <?php if ($event['ends_at'] !== null): ?>
                        <li><span>Slutter <?= eventTime($event['ends_at']) ?></span></li>
                    <?php endif; ?>
                    <?php if ($event['stage'] !== null): ?>
                        <li><span>Scene <?= escape($event['stage']) ?></span></li>
                    <?php endif; ?>
                    <?php if ($event['minimum_age'] !== null): ?>
                        <li><span>Aldersgrænse <?= (int) $event['minimum_age'] ?> år</span></li>
                    <?php endif; ?>
                </ul>
                <?php if ($event['description'] !== null && $event['description'] !== ''): ?>
                    <p class="event-description"><?= escape($event['description']) ?></p>
                <?php endif; ?>
            </div>
        </dialog>
    <?php endforeach; ?>
</body>
</html>
