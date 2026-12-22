<?php

declare(strict_types=1);

require __DIR__ . '/../../admin/session.php';
require __DIR__ . '/../../admin/event-edit.php';
require __DIR__ . '/../event-dates.php';

startAdminSession();
$administrator = requireAdmin();
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($isPost) {
    requirePostWithAdminCsrfToken();
} elseif ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET, POST');
    http_response_code(405);
    exit;
}

$search = $_GET['q'] ?? '';
$returnQuery = http_build_query([
    'q' => is_string($search) ? $search : '',
    'status' => ($_GET['status'] ?? '') === 'afsluttede' ? 'afsluttede' : 'aktuelle',
]);
$overviewUrl = '/admin/oversigt.php?' . $returnQuery;
$eventId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$database = connectToDatabase();
$current = null;
$conflict = false;
$deleteError = false;

if ($eventId && $isPost) {
    try {
        $database->beginTransaction();
        $current = findEventForEdit($database, $eventId, true);
        $conflict = $current !== null && eventVersion($current) !== ($_POST['version'] ?? null);
        if ($current === null || $conflict) {
            $database->rollBack();
        } else {
            $database->prepare('DELETE FROM saved_events WHERE event_id = ?')->execute([$eventId]);
            $database->prepare('DELETE FROM events WHERE id = ?')->execute([$eventId]);
            $database->commit();
        }
    } catch (PDOException $error) {
        if ($database->inTransaction()) {
            $database->rollBack();
        }
        error_log($error->getMessage());
        $deleteError = true;
    }

    if (!$deleteError && $current !== null && !$conflict) {
        try {
            removeUnusedCmsEventImage($database, $current['image_filename']);
        } catch (PDOException $error) {
            error_log($error->getMessage());
        }
        $_SESSION['admin_event_deleted'] = true;
        adminRedirect($overviewUrl);
    }
} elseif ($eventId) {
    $current = findEventForEdit($database, $eventId);
}

$title = 'Slet arrangement';
if ($deleteError) {
    http_response_code(500);
} elseif ($current === null) {
    http_response_code(404);
    $title = 'Arrangementet blev ikke fundet';
} elseif ($conflict) {
    http_response_code(409);
}

if ($current !== null && !$deleteError) {
    $categories = $database->query('SELECT id, name FROM categories')->fetchAll(PDO::FETCH_KEY_PAIR);
    $stages = $database->query('SELECT id, name FROM stages')->fetchAll(PDO::FETCH_KEY_PAIR);
    $details = [
        'Sted' => $current['location'],
        'Kategori' => $categories[$current['category_id']] ?? null,
        'Scene' => $stages[$current['scene_id']] ?? null,
        'Beskrivelse' => $current['description'],
        'Pris' => $current['price'] === null ? null : $current['price'] . ' kr.',
        'Aldersgrænse' => $current['minimum_age'],
    ];
    $image = eventImageUrl($current['image_filename']);
    $formUrl = '/admin/slet.php?id=' . $eventId . '&' . $returnQuery;
}

require __DIR__ . '/../../admin/layout-start.php';
?>
    <p><a class="admin-program-link" href="<?= htmlspecialchars($overviewUrl) ?>">Tilbage til oversigten</a></p>
    <?php if ($deleteError): ?>
        <p class="admin-error" role="alert">Sletningen kunne ikke bekræftes. Kontrollér oversigten, før du prøver igen.</p>
    <?php elseif ($current !== null): ?>
        <?php if ($conflict): ?>
            <p class="admin-error" role="alert">Arrangementet er ændret, siden du åbnede bekræftelsen. Kontrollér de aktuelle oplysninger, og bekræft igen.</p>
        <?php endif; ?>
        <section class="admin-draft">
            <h2><?= htmlspecialchars($current['title']) ?></h2>
            <dl>
                <dt>Starttid</dt>
                <dd><?= eventTime($current['starts_at']) ?></dd>
                <dt>Sluttid</dt>
                <dd><?= $current['ends_at'] === null ? '—' : eventTime($current['ends_at']) ?></dd>
                <?php foreach ($details as $label => $value): ?>
                    <dt><?= htmlspecialchars($label) ?></dt>
                    <dd><?= htmlspecialchars((string) ($value ?? '—')) ?></dd>
                <?php endforeach; ?>
            </dl>
            <?php if ($image !== null): ?>
                <img class="admin-current-image" src="/<?= htmlspecialchars($image) ?>" alt="Arrangementets billede">
            <?php endif; ?>
        </section>
        <form class="admin-event-form" method="post" action="<?= htmlspecialchars($formUrl) ?>">
            <p>Arrangementet og gæsternes gemte henvisninger slettes permanent.</p>
            <input type="hidden" name="version" value="<?= htmlspecialchars(eventVersion($current)) ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(adminCsrfToken()) ?>">
            <button class="admin-button admin-delete-button" type="submit">Bekræft sletning</button>
        </form>
    <?php endif; ?>
<?php require __DIR__ . '/../../admin/layout-end.php'; ?>
