<?php

declare(strict_types=1);

require_once __DIR__ . '/../public/database.php';

const ADMIN_IDLE_TIMEOUT = 30 * 60;
const ADMIN_SESSION_TIMEOUT = 8 * 60 * 60;

function startAdminSession(): void
{
    session_name('kulturpuls_admin');
    session_set_cookie_params([
        'path' => '/admin/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    if (!session_start([
        'use_strict_mode' => 1,
        'use_only_cookies' => 1,
        'save_path' => '/var/lib/kulturpuls-admin/sessions',
        'gc_maxlifetime' => ADMIN_IDLE_TIMEOUT,
    ])) {
        throw new RuntimeException('Administrationssessionen kunne ikke startes.');
    }

    header('Cache-Control: no-store');
}

function adminRedirect(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}

function currentAdmin(): ?array
{
    if (!isset($_SESSION['admin_id'])) {
        return null;
    }

    $now = time();
    if ($now - $_SESSION['admin_last_seen'] < ADMIN_IDLE_TIMEOUT
        && $now - $_SESSION['admin_signed_in_at'] < ADMIN_SESSION_TIMEOUT) {
        $query = connectToDatabase()->prepare('SELECT id, username, password_hash FROM admin_users WHERE id = ?');
        $query->execute([$_SESSION['admin_id']]);
        $account = $query->fetch(PDO::FETCH_ASSOC);
        if ($account && hash_equals($_SESSION['admin_credential'], hash('sha256', $account['password_hash']))) {
            $_SESSION['admin_last_seen'] = $now;
            return ['id' => $account['id'], 'username' => $account['username']];
        }
    }

    endAdminSession();
    adminRedirect('/admin/');
}

function requireAdmin(): array
{
    return currentAdmin() ?? adminRedirect('/admin/');
}

function beginAdminLogin(array $account): void
{
    if (!session_regenerate_id(true)) {
        throw new RuntimeException('Sessions-id kunne ikke fornyes.');
    }

    $now = time();
    $_SESSION = [
        'admin_id' => $account['id'],
        'admin_credential' => hash('sha256', $account['password_hash']),
        'admin_last_seen' => $now,
        'admin_signed_in_at' => $now,
    ];
}

function endAdminSession(): void
{
    $_SESSION = [];
    $cookie = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 3600,
        'path' => $cookie['path'],
        'secure' => $cookie['secure'],
        'httponly' => $cookie['httponly'],
        'samesite' => $cookie['samesite'],
    ]);
    session_destroy();
}

function adminCsrfToken(): string
{
    return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
}

function requireAdminPost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit;
    }

    $token = $_POST['csrf_token'] ?? null;
    if (!isset($_SESSION['csrf_token']) || !is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Formularen er udløbet. Genindlæs siden, og prøv igen.');
    }
}
