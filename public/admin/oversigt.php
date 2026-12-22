<?php

declare(strict_types=1);

require __DIR__ . '/../../admin/session.php';

startAdminSession();
$administrator = requireAdmin();
$title = 'Administration';
require __DIR__ . '/../../admin/layout-start.php';
?>
    <p class="admin-status">Du er logget ind som <?= htmlspecialchars($administrator['username']) ?>.</p>
    <a class="admin-program-link" href="/">Til festivalprogrammet</a>
</main>
</body>
</html>
