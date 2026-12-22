<?php

declare(strict_types=1);

require __DIR__ . '/../../admin/session.php';

startAdminSession();
requireAdminPost();
requireAdmin();
endAdminSession();
adminRedirect('/admin/');
