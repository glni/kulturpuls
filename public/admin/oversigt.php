<?php

declare(strict_types=1);

require __DIR__ . '/../../admin/session.php';
require __DIR__ . '/../event-dates.php';

startAdminSession();
$administrator = requireAdmin();
$eventCreated = $_SESSION['admin_event_created'] ?? false;
unset($_SESSION['admin_event_created']);
$eventUpdated = $_SESSION['admin_event_updated'] ?? false;
unset($_SESSION['admin_event_updated']);
$eventDeleted = $_SESSION['admin_event_deleted'] ?? false;
unset($_SESSION['admin_event_deleted']);

$showPast = ($_GET['status'] ?? '') === 'afsluttede';
$requestedSearch = $_GET['q'] ?? '';
$search = is_string($requestedSearch) ? $requestedSearch : '';
$returnQuery = http_build_query([
    'q' => $search,
    'status' => $showPast ? 'afsluttede' : 'aktuelle',
]);
$eventCondition = $showPast ? 'NOT ' . CURRENT_EVENT_CONDITION : CURRENT_EVENT_CONDITION;
$direction = $showPast ? 'DESC' : 'ASC';

$query = connectToDatabase()->prepare(<<<SQL
    SELECT events.id, events.title, events.starts_at, events.location, categories.name AS category
    FROM events
    JOIN categories ON categories.id = events.category_id
    WHERE {$eventCondition}
      AND LOCATE(:search COLLATE utf8mb4_0900_as_ci, events.title) > 0
    ORDER BY events.starts_at {$direction}, events.id {$direction}
    SQL);
$query->execute([...eventDateParameters(), 'search' => $search]);
$events = $query->fetchAll(PDO::FETCH_ASSOC);

$view = $showPast ? 'afsluttede' : 'kommende og igangværende';
$title = 'Arrangementer';
require __DIR__ . '/../../admin/layout-start.php';
?>
    <?php if ($eventCreated): ?>
        <p class="admin-status" role="status">Arrangementet er oprettet.</p>
    <?php elseif ($eventUpdated): ?>
        <p class="admin-status" role="status">Arrangementet er opdateret.</p>
    <?php elseif ($eventDeleted): ?>
        <p class="admin-status" role="status">Arrangementet er slettet.</p>
    <?php endif; ?>
    <form class="admin-event-filter" method="get" action="/admin/oversigt.php">
        <div>
            <label for="event-search">Søg i titel</label>
            <input id="event-search" name="q" type="search" value="<?= htmlspecialchars($search) ?>">
        </div>
        <div>
            <label for="event-status">Vis arrangementer</label>
            <select id="event-status" name="status">
                <option value="aktuelle"<?= $showPast ? '' : ' selected' ?>>Kommende og igangværende</option>
                <option value="afsluttede"<?= $showPast ? ' selected' : '' ?>>Afsluttede</option>
            </select>
        </div>
        <button class="admin-button" type="submit">Søg</button>
    </form>

    <a class="admin-button" href="/admin/opret.php?<?= htmlspecialchars($returnQuery) ?>">Opret arrangement</a>

    <?php if ($events === []): ?>
        <p class="admin-status">Ingen <?= $view ?> arrangementer<?= $search !== '' ? ' matcher søgningen' : '' ?>.</p>
    <?php else: ?>
        <ul class="admin-events" role="list">
            <?php foreach ($events as $event): ?>
                <li>
                    <h2><?= htmlspecialchars($event['title']) ?></h2>
                    <dl>
                        <div>
                            <dt>Starttid</dt>
                            <dd><?= eventTime($event['starts_at']) ?></dd>
                        </div>
                        <div>
                            <dt>Sted</dt>
                            <dd><?= htmlspecialchars($event['location']) ?></dd>
                        </div>
                        <div>
                            <dt>Kategori</dt>
                            <dd><?= htmlspecialchars($event['category']) ?></dd>
                        </div>
                    </dl>
                    <div class="admin-event-actions">
                        <a class="admin-button"
                           href="/admin/rediger.php?id=<?= (int) $event['id'] ?>&amp;<?= htmlspecialchars($returnQuery) ?>"
                           aria-label="Rediger <?= htmlspecialchars($event['title']) ?>">Rediger</a>
                        <a class="admin-button admin-delete-button"
                           href="/admin/slet.php?id=<?= (int) $event['id'] ?>&amp;<?= htmlspecialchars($returnQuery) ?>"
                           aria-label="Slet <?= htmlspecialchars($event['title']) ?>">Slet</a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
<?php require __DIR__ . '/../../admin/layout-end.php'; ?>
