<?php

declare(strict_types=1);

require_once __DIR__ . '/session.php';
require_once __DIR__ . '/username.php';

const ADMIN_LOGIN_LIMIT = 5;
const ADMIN_LOGIN_WINDOW = 15 * 60;
// Unknown usernames still go through the same password verification.
const ADMIN_DUMMY_HASH = '$argon2id$v=19$m=65536,t=4,p=1$eEpQQzFRYjVvU2xaTm80TA$eLnsGVtqeOFQLEegYBbMyp31XChWkGJnMQV+gamY5Ek';

function verifyAdminLogin(string $username, #[SensitiveParameter] string $password): ?array
{
    // REMOTE_ADDR is set by Apache. Forwarded headers supplied by clients are ignored.
    $source = hash('sha256', $_SERVER['REMOTE_ADDR']);
    $attempts = fopen('/var/lib/kulturpuls-admin/login-attempts/' . $source, 'c+');
    if ($attempts === false) {
        throw new RuntimeException('Loginforsøg kunne ikke registreres.');
    }

    try {
        if (!flock($attempts, LOCK_EX)) {
            throw new RuntimeException('Loginforsøg kunne ikke låses.');
        }

        [$expires, $failures] = sscanf(fgets($attempts) ?: '0 0', '%d %d');
        $now = time();
        if ($now >= $expires) {
            $expires = $now + ADMIN_LOGIN_WINDOW;
            $failures = 0;
        }
        if ($failures >= ADMIN_LOGIN_LIMIT) {
            return null;
        }

        $account = false;
        if (isValidAdminUsername($username)) {
            $query = connectToDatabase()->prepare('SELECT id, password_hash FROM admin_users WHERE username = ?');
            $query->execute([$username]);
            $account = $query->fetch(PDO::FETCH_ASSOC);
        }
        $valid = password_verify($password, $account['password_hash'] ?? ADMIN_DUMMY_HASH);
        $failures = $valid && $account ? 0 : $failures + 1;

        rewind($attempts);
        $record = "$expires $failures\n";
        if (!ftruncate($attempts, 0) || fwrite($attempts, $record) !== strlen($record) || !fflush($attempts)) {
            throw new RuntimeException('Loginforsøg kunne ikke gemmes.');
        }

        return $valid && $account ? $account : null;
    } finally {
        fclose($attempts);
    }
}
