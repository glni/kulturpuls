<!doctype html>
<html lang="da">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?> | KULTURPULS</title>
    <link rel="stylesheet" href="/style.css">
    <link rel="stylesheet" href="/admin/style.css">
</head>
<body>
<main class="page admin-page">
    <header class="site-header">
        <p class="brand"><img src="/assets/puls.svg" alt="">KULTURPULS</p>
        <div class="admin-heading">
            <h1><?= htmlspecialchars($title) ?></h1>
            <?php if (isset($administrator)): ?>
                <form method="post" action="/admin/logout.php">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(adminCsrfToken()) ?>">
                    <button class="admin-button" type="submit">Log ud</button>
                </form>
            <?php endif; ?>
        </div>
    </header>
