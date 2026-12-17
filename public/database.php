<?php

declare(strict_types=1);

function connectToDatabase(): PDO
{
    $database = getenv('MYSQL_DATABASE');

    return new PDO(
        "mysql:host=mysql;dbname={$database};charset=utf8mb4",
        getenv('MYSQL_USER'),
        getenv('MYSQL_PASSWORD'),
        [PDO::ATTR_EMULATE_PREPARES => false],
    );
}
