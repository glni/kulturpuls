<?php

declare(strict_types=1);

require __DIR__ . '/../public/database.php';
require __DIR__ . '/username.php';

function readHiddenPassword(string $prompt): string
{
    // Bash read -s handles terminal echo. The value travels only through the pipe.
    $process = proc_open(
        ['bash', '-c', 'IFS= read -rsp "$1" password && printf "%s" "$password"', 'read-password', $prompt],
        [STDIN, ['pipe', 'w'], STDERR],
        $pipes,
    );
    if ($process === false) {
        throw new RuntimeException('Skjult indtastning kunne ikke startes.');
    }

    $password = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    $status = proc_close($process);
    fwrite(STDERR, PHP_EOL);
    if ($status !== 0 || $password === false) {
        throw new RuntimeException('Indtastningen blev afbrudt.');
    }

    return $password;
}

function readNewPassword(): string
{
    $password = readHiddenPassword('Adgangskode: ');
    $confirmation = readHiddenPassword('Gentag adgangskode: ');
    if (preg_match('/\A.{10,}\z/us', $password) !== 1) {
        throw new RuntimeException('Adgangskoden skal have mindst 10 tegn.');
    }
    if ($password !== $confirmation) {
        throw new RuntimeException('Adgangskoderne er forskellige.');
    }

    return $password;
}

$action = $argc === 2 ? 'create' : ($argv[1] ?? '');
if (!stream_isatty(STDIN) || !($argc === 2 || $argc === 3)
    || !in_array($action, ['create', 'reset-password', 'remove'], true)) {
    fwrite(STDERR, "Brug en interaktiv terminal: php admin/create-user.php [create|reset-password|remove] brugernavn\n");
    exit(1);
}

$username = trim($argv[$argc - 1]);
if (!isValidAdminUsername($username)) {
    fwrite(STDERR, "Brugernavnet skal have 1–80 tegn uden kontroltegn.\n");
    exit(1);
}

try {
    $database = connectToDatabase();
    switch ($action) {
        case 'create':
            $passwordHash = password_hash(readNewPassword(), PASSWORD_ARGON2ID);
            $insert = $database->prepare('INSERT INTO admin_users (username, password_hash) VALUES (?, ?)');
            $insert->execute([$username, $passwordHash]);
            fwrite(STDOUT, "Administratoren blev oprettet.\n");
            break;
        case 'reset-password':
            // Target the same account even if the username is reused while the operator types.
            $query = $database->prepare('SELECT id FROM admin_users WHERE username = ?');
            $query->execute([$username]);
            $adminId = $query->fetchColumn();
            if ($adminId === false) {
                throw new RuntimeException('Administratoren blev ikke fundet.');
            }

            $passwordHash = password_hash(readNewPassword(), PASSWORD_ARGON2ID);
            $update = $database->prepare('UPDATE admin_users SET password_hash = ? WHERE id = ?');
            $update->execute([$passwordHash, $adminId]);
            if ($update->rowCount() === 0) {
                throw new RuntimeException('Administratoren blev ikke fundet.');
            }
            fwrite(STDOUT, "Adgangskoden blev nulstillet.\n");
            break;
        case 'remove':
            $delete = $database->prepare('DELETE FROM admin_users WHERE username = ?');
            $delete->execute([$username]);
            if ($delete->rowCount() === 0) {
                throw new RuntimeException('Administratoren blev ikke fundet.');
            }
            fwrite(STDOUT, "Administratoren blev fjernet.\n");
            break;
    }
} catch (PDOException $error) {
    $message = ($error->errorInfo[1] ?? null) === 1062
        ? 'Brugernavnet er allerede i brug.'
        : 'Handlingen kunne ikke gennemføres. Kontrollér databaseforbindelsen og migrationen.';
    fwrite(STDERR, $message . PHP_EOL);
    exit(1);
} catch (RuntimeException $error) {
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}
