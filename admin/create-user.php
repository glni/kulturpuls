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

function readNewPasswordHash(?string $currentHash = null): string
{
    $password = readHiddenPassword('Adgangskode: ');
    $confirmation = readHiddenPassword('Gentag adgangskode: ');
    if (preg_match('/\A.{10,}\z/us', $password) !== 1) {
        throw new RuntimeException('Adgangskoden skal have mindst 10 tegn.');
    }
    if ($password !== $confirmation) {
        throw new RuntimeException('Adgangskoderne er forskellige.');
    }
    if ($currentHash !== null && password_verify($password, $currentHash)) {
        throw new RuntimeException('Den nye adgangskode skal være forskellig fra den nuværende.');
    }

    return password_hash($password, PASSWORD_ARGON2ID);
}

$actions = ['create', 'reset-password', 'remove'];
$firstArgument = $argv[1] ?? '';
$legacyCreate = $argc === 2 && !in_array($firstArgument, $actions, true);
$explicitAction = $argc === 3 && in_array($firstArgument, $actions, true);
if (!stream_isatty(STDIN) || !($legacyCreate || $explicitAction)) {
    $usage = implode('|', $actions);
    fwrite(STDERR, "Brug en interaktiv terminal: php admin/create-user.php [$usage] brugernavn\n");
    exit(1);
}

$action = $legacyCreate ? 'create' : $firstArgument;
$username = trim($argv[$argc - 1]);
if (!isValidAdminUsername($username)) {
    fwrite(STDERR, "Brugernavnet skal have 1–80 tegn uden kontroltegn.\n");
    exit(1);
}

try {
    $database = connectToDatabase();
    switch ($action) {
        case 'create':
            $passwordHash = readNewPasswordHash();
            $insert = $database->prepare('INSERT INTO admin_users (username, password_hash) VALUES (?, ?)');
            $insert->execute([$username, $passwordHash]);
            fwrite(STDOUT, "Administratoren blev oprettet.\n");
            break;
        case 'reset-password':
            $query = $database->prepare('SELECT id, password_hash FROM admin_users WHERE username = ?');
            $query->execute([$username]);
            $account = $query->fetch(PDO::FETCH_ASSOC);
            if ($account === false) {
                throw new RuntimeException('Administratoren blev ikke fundet.');
            }

            $passwordHash = readNewPasswordHash($account['password_hash']);
            // Apply the reset only if the account and its password stayed the same during input.
            $update = $database->prepare(
                'UPDATE admin_users SET password_hash = ? WHERE id = ? AND CAST(password_hash AS BINARY) = ?',
            );
            $update->execute([$passwordHash, $account['id'], $account['password_hash']]);
            if ($update->rowCount() === 0) {
                throw new RuntimeException('Kontoen er ændret eller fjernet under indtastningen. Start forfra.');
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
