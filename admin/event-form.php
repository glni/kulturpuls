<?php

declare(strict_types=1);

require __DIR__ . '/session.php';
require __DIR__ . '/event-input.php';
require __DIR__ . '/event-edit.php';
require __DIR__ . '/event-overview.php';

startAdminSession();
$administrator = requireAdmin();
$method = $_SERVER['REQUEST_METHOD'];
if ($method !== 'GET' && $method !== 'POST') {
    header('Allow: GET, POST');
    http_response_code(405);
    exit;
}

$returnQuery = http_build_query(eventOverviewParameters($_GET));
$overviewUrl = '/admin/oversigt.php?' . $returnQuery;

$database = connectToDatabase();
$eventId = $editing ? filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) : null;
$current = $eventId ? findEventForEdit($database, $eventId) : null;
if ($editing && $current === null) {
    http_response_code(404);
    $title = 'Arrangementet blev ikke fundet';
    require __DIR__ . '/layout-start.php';
    ?>
    <p><a class="admin-program-link" href="<?= htmlspecialchars($overviewUrl) ?>">Tilbage til oversigten</a></p>
    <?php
    require __DIR__ . '/layout-end.php';
    return;
}

$formUrl = $editing ? '/admin/rediger.php?id=' . $eventId . '&' . $returnQuery : '/admin/opret.php?' . $returnQuery;
$currentImage = $current === null ? null : validExistingEventImage($current['image_filename']);
$currentVersion = $current === null ? null : eventVersion($current);
$categories = $database->query('SELECT id, name FROM categories ORDER BY name')->fetchAll(PDO::FETCH_KEY_PAIR);
$stages = $database->query('SELECT id, name FROM stages ORDER BY name')->fetchAll(PDO::FETCH_KEY_PAIR);
$fields = [
    'title' => ['label' => 'Titel', 'required' => true, 'maxlength' => 150],
    'location' => ['label' => 'Sted', 'required' => true, 'maxlength' => 150],
    'starts_at' => ['label' => 'Starttid', 'required' => true, 'type' => 'datetime-local'],
    'ends_at' => ['label' => 'Sluttid (valgfri)', 'type' => 'datetime-local'],
    'category_id' => ['label' => 'Kategori', 'required' => true, 'options' => $categories, 'placeholder' => 'Vælg kategori'],
    'scene_id' => ['label' => 'Scene (valgfri)', 'options' => $stages, 'placeholder' => 'Ingen scene valgt'],
    'description' => ['label' => 'Beskrivelse (valgfri)'],
    'price' => ['label' => 'Pris i kr. (valgfri)', 'inputmode' => 'decimal'],
    'minimum_age' => ['label' => 'Aldersgrænse (valgfri)', 'inputmode' => 'numeric'],
];
$input = $current === null ? array_fill_keys(array_keys($fields), '') : eventFormValues($current, $fields);
$errors = [];
$saveError = null;
$draft = null;
$reselectImage = false;
if ($method === 'POST') {
    if ($_POST === [] && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > EVENT_UPLOAD_MAX_BYTES) {
        http_response_code(413);
        $errors['image'] = 'Uploaden fylder for meget. Billedet må højst fylde 5 MB.';
        $reselectImage = true;
    } else {
        requirePostWithAdminCsrfToken();
        foreach ($input as $name => $default) {
            $value = $_POST[$name] ?? '';
            if (is_string($value)) {
                $input[$name] = $value;
            } else {
                $errors[$name] = 'Indtast én gyldig værdi.';
                $input[$name] = '';
            }
        }
        $version = is_string($_POST['version'] ?? null) ? $_POST['version'] : '';
        $reselectImage = isset($_FILES['image']['error']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE;
        $event = validateEventInput($input, $categories, $stages, $errors);
        $upload = validateEventUpload($_FILES['image'] ?? null, $errors, $currentImage === null);

        try {
            if ($editing && $version !== $currentVersion) {
                $draft = $input;
            } elseif ($errors !== []) {
                http_response_code(422);
            } else {
                if ($editing) {
                    $conflict = updateEventWithUpload($database, $eventId, $version, $event, $upload);
                    if ($conflict !== null) {
                        $current = $conflict;
                        $draft = $input;
                    } else {
                        $_SESSION['admin_event_updated'] = true;
                        adminRedirect($overviewUrl);
                    }
                } else {
                    createEventWithUpload($database, $event, $upload);
                    $_SESSION['admin_event_created'] = true;
                    adminRedirect($overviewUrl);
                }
            }
        } catch (RuntimeException $error) {
            error_log($error->getMessage());
            http_response_code(500);
            $saveError = 'Gemningen kunne ikke bekræftes. Kontrollér oversigten, før du prøver igen.';
        }

        if ($draft !== null) {
            http_response_code(409);
            $input = eventFormValues($current, $fields);
            $currentImage = validExistingEventImage($current['image_filename']);
            $currentVersion = eventVersion($current);
            $errors = [];
        }
    }
}

$title = $editing ? 'Rediger arrangement' : 'Opret arrangement';
require __DIR__ . '/layout-start.php';
?>
    <p><a class="admin-program-link" href="<?= htmlspecialchars($overviewUrl) ?>">Tilbage til oversigten</a></p>
    <?php if ($draft !== null): ?>
        <p class="admin-error" role="alert">Arrangementet er ændret, siden du åbnede formularen. Overfør dine rettelser til den aktuelle version, og gem igen.</p>
    <?php elseif ($saveError !== null): ?>
        <p class="admin-error" role="alert"><?= htmlspecialchars($saveError) ?></p>
    <?php elseif ($errors !== []): ?>
        <p class="admin-error" role="alert">Kontrollér felterne med fejl.</p>
    <?php endif; ?>

    <div class="<?= $draft !== null ? 'admin-conflict' : '' ?>">
    <?php if ($draft !== null): ?>
        <section class="admin-draft">
            <h2>Dine indtastninger</h2>
            <dl>
                <?php foreach ($fields as $name => $field): ?>
                    <dt><?= htmlspecialchars($field['label']) ?></dt>
                    <dd><?= htmlspecialchars($field['options'][$draft[$name]] ?? ($draft[$name] === '' ? '—' : $draft[$name])) ?></dd>
                <?php endforeach; ?>
            </dl>
        </section>
    <?php endif; ?>
    <form class="admin-event-form" method="post" enctype="multipart/form-data"
          action="<?= htmlspecialchars($formUrl) ?>">
        <?php if ($draft !== null): ?>
            <h2>Aktuel version</h2>
        <?php endif; ?>
        <?php if ($editing): ?>
            <input type="hidden" name="version" value="<?= htmlspecialchars($currentVersion) ?>">
        <?php endif; ?>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(adminCsrfToken()) ?>">
        <?php foreach ($fields as $name => $field): ?>
            <?php
            $value = htmlspecialchars($input[$name]);
            $required = !empty($field['required']) ? ' required' : '';
            $errorAttributes = isset($errors[$name]) ? ' aria-invalid="true" aria-describedby="' . $name . '-error"' : '';
            ?>
            <div class="admin-event-field">
                <label for="<?= $name ?>"><?= htmlspecialchars($field['label']) ?></label>
                <?php if (isset($field['options'])): ?>
                    <select id="<?= $name ?>" name="<?= $name ?>"<?= $required . $errorAttributes ?>>
                        <option value=""><?= htmlspecialchars($field['placeholder']) ?></option>
                        <?php foreach ($field['options'] as $id => $label): ?>
                            <option value="<?= htmlspecialchars((string) $id) ?>"<?= (string) $id === $input[$name] ? ' selected' : '' ?>><?= htmlspecialchars($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php elseif ($name === 'description'): ?>
                    <textarea id="<?= $name ?>" name="<?= $name ?>" rows="4"<?= $errorAttributes ?>><?= "\n" . $value ?></textarea>
                <?php else: ?>
                    <input id="<?= $name ?>" name="<?= $name ?>" type="<?= $field['type'] ?? 'text' ?>" value="<?= $value ?>"
                        <?= $required . $errorAttributes ?>
                        <?= isset($field['maxlength']) ? ' maxlength="' . $field['maxlength'] . '"' : '' ?>
                        <?= isset($field['inputmode']) ? ' inputmode="' . $field['inputmode'] . '"' : '' ?>
                        <?= isset($field['type']) ? ' step="1"' : '' ?>>
                <?php endif; ?>
                <?php if (isset($errors[$name])): ?>
                    <p class="admin-error" id="<?= $name ?>-error"><?= htmlspecialchars($errors[$name]) ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        <div class="admin-event-field">
            <?php if ($currentImage !== null): ?>
                <img class="admin-current-image" src="/<?= htmlspecialchars($currentImage) ?>" alt="Arrangementets nuværende billede">
            <?php endif; ?>
            <label for="image"><?= $currentImage !== null ? 'Udskift billede (valgfri)' : 'Billede' ?></label>
            <input id="image" name="image" type="file"
                   accept="<?= htmlspecialchars(implode(',', array_column(CMS_EVENT_IMAGE_FORMATS, 'mime'))) ?>"<?= $currentImage === null ? ' required' : '' ?>
                   data-max-bytes="<?= EVENT_UPLOAD_MAX_BYTES ?>"
                   aria-describedby="image-help<?= isset($errors['image']) ? ' image-error' : '' ?>"
                   <?= isset($errors['image']) ? 'aria-invalid="true"' : '' ?>>
            <p id="image-help"><?= htmlspecialchars(implode(', ', array_column(CMS_EVENT_IMAGE_FORMATS, 'label'))) ?>. Højst 5 MB,
                <?= number_format(EVENT_UPLOAD_MAX_PIXELS / 1_000_000, 0, ',', '.') ?> megapixel og
                <?= number_format(EVENT_UPLOAD_MAX_SIDE, 0, ',', '.') ?> pixel på hver led.
                Store animationer kan også overskride grænsen for billedbehandling.
                <?php if ($editing && $currentImage === null): ?> Det nuværende billede mangler eller er ugyldigt. Vælg et nyt billede.<?php endif; ?>
                <?php if ($reselectImage): ?> Vælg filen igen, hvis du vil bruge den.<?php endif; ?>
            </p>
            <?php if (isset($errors['image'])): ?>
                <p class="admin-error" id="image-error"><?= htmlspecialchars($errors['image']) ?></p>
            <?php endif; ?>
        </div>
        <button class="admin-button" type="submit">Gem arrangement</button>
    </form>
    </div>
    <script src="/admin/event-upload.js" defer></script>
<?php require __DIR__ . '/layout-end.php'; ?>
