<?php

declare(strict_types=1);

require __DIR__ . '/../../admin/session.php';
require __DIR__ . '/../../admin/event-input.php';
require __DIR__ . '/../../admin/event-upload.php';

startAdminSession();
$administrator = requireAdmin();
$method = $_SERVER['REQUEST_METHOD'];
if ($method !== 'GET' && $method !== 'POST') {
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

$database = connectToDatabase();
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
$input = array_fill_keys(array_keys($fields), '');
$errors = [];
$saveError = null;
if ($method === 'POST') {
    if ($_POST === [] && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > EVENT_UPLOAD_MAX_BYTES) {
        http_response_code(413);
        $errors['image'] = 'Uploaden fylder for meget. Billedet må højst fylde 5 MB.';
    } else {
        requirePostWithAdminCsrfToken();
        foreach ($input as $name => $default) {
            $value = $_POST[$name] ?? $default;
            if (is_string($value)) {
                $input[$name] = $value;
            } else {
                $errors[$name] = 'Indtast én gyldig værdi.';
            }
        }
        $event = validateEventInput($input, $categories, $stages, $errors);
        $upload = validateEventUpload($_FILES['image'] ?? null, $errors);
        if ($errors !== []) {
            http_response_code(422);
        } else {
            try {
                createEventWithUpload($database, $event, $upload);
                $_SESSION['admin_event_created'] = true;
                adminRedirect($overviewUrl);
            } catch (RuntimeException $error) {
                error_log($error->getMessage());
                http_response_code(500);
                $saveError = 'Gemningen kunne ikke bekræftes. Kontrollér oversigten, før du prøver igen.';
            }
        }
    }
}

$title = 'Opret arrangement';
require __DIR__ . '/../../admin/layout-start.php';
?>
    <p><a class="admin-program-link" href="<?= htmlspecialchars($overviewUrl) ?>">Tilbage til oversigten</a></p>
    <?php if ($saveError !== null): ?>
        <p class="admin-error" role="alert"><?= htmlspecialchars($saveError) ?></p>
    <?php elseif ($errors !== []): ?>
        <p class="admin-error" role="alert">Kontrollér felterne med fejl.</p>
    <?php endif; ?>

    <form class="admin-event-form" method="post" enctype="multipart/form-data"
          action="/admin/opret.php?<?= htmlspecialchars($returnQuery) ?>">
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
            <label for="image">Billede</label>
            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" required
                   data-max-bytes="<?= EVENT_UPLOAD_MAX_BYTES ?>"
                   aria-describedby="image-help<?= isset($errors['image']) ? ' image-error' : '' ?>"
                   <?= isset($errors['image']) ? 'aria-invalid="true"' : '' ?>>
            <p id="image-help">JPEG, PNG eller WebP. Højst 5 MB pr. fil.
                <?php if ($method === 'POST'): ?> Vælg billedfilen igen, før du gemmer.<?php endif; ?>
            </p>
            <?php if (isset($errors['image'])): ?>
                <p class="admin-error" id="image-error"><?= htmlspecialchars($errors['image']) ?></p>
            <?php endif; ?>
        </div>
        <button class="admin-button" type="submit">Gem arrangement</button>
    </form>
    <script src="/admin/event-upload.js" defer></script>
<?php require __DIR__ . '/../../admin/layout-end.php'; ?>
