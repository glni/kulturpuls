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

if ($argc !== 2 || !stream_isatty(STDIN)) {
    fwrite(STDERR, "Brug en interaktiv terminal: php admin/create-user.php brugernavn\n");
    exit(1);
}

$username = trim($argv[1]);
if (!isValidAdminUsername($username)) {
    fwrite(STDERR, "Brugernavnet skal have 1–80 tegn uden kontroltegn.\n");
    exit(1);
}

try {
    $password = readHiddenPassword('Adgangskode: ');
    $confirmation = readHiddenPassword('Gentag adgangskode: ');
    if (preg_match('/\A.{10,}\z/us', $password) !== 1) {
        throw new RuntimeException('Adgangskoden skal have mindst 10 tegn.');
    }
    if ($password !== $confirmation) {
        throw new RuntimeException('Adgangskoderne er forskellige.');
    }
} catch (RuntimeException $error) {
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}

try {
    $database = connectToDatabase();
    $insert = $database->prepare('INSERT INTO admin_users (username, password_hash) VALUES (?, ?)');
    $insert->execute([$username, password_hash($password, PASSWORD_ARGON2ID)]);
} catch (PDOException $error) {
    $message = ($error->errorInfo[1] ?? null) === 1062
        ? 'Brugernavnet er allerede i brug.'
        : 'Administratoren kunne ikke oprettes. Kontrollér databaseforbindelsen og migrationen.';
    fwrite(STDERR, $message . PHP_EOL);
    exit(1);
}

fwrite(STDOUT, "Administratoren blev oprettet.\n");
