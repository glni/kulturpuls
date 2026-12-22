<?php

declare(strict_types=1);

require __DIR__ . '/../../admin/login.php';

startAdminSession();
if (currentAdmin() !== null) {
    adminRedirect('/admin/oversigt.php');
}

$loginFailed = false;
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireAdminPost();
    $username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $account = verifyAdminLogin($username, $password);
    if ($account !== null) {
        beginAdminLogin($account);
        adminRedirect('/admin/oversigt.php');
    }
    $loginFailed = true;
}

$title = 'Log ind i administrationen';
require __DIR__ . '/../../admin/layout-start.php';
?>
    <form class="admin-login" method="post" action="/admin/">
        <?php if ($loginFailed): ?>
            <p class="admin-error" role="alert">Login mislykkedes. Kontrollér dine oplysninger, eller prøv igen senere.</p>
        <?php endif; ?>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(adminCsrfToken()) ?>">
        <label for="username">Brugernavn</label>
        <input id="username" name="username" autocomplete="username" maxlength="80"
               value="<?= htmlspecialchars($username) ?>" required>
        <label for="password">Adgangskode</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        <button class="admin-button" type="submit">Log ind</button>
    </form>
    <a class="admin-program-link" href="/">Til festivalprogrammet</a>
</main>
</body>
</html>
