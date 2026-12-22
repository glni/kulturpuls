<?php

declare(strict_types=1);

const FESTIVAL_TIMEZONE = 'Europe/Copenhagen';
const CURRENT_EVENT_CONDITION = <<<'SQL'
    ((events.ends_at IS NOT NULL AND events.ends_at > :now)
        OR (events.ends_at IS NULL AND events.starts_at >= :today))
    SQL;

function eventDateParameters(): array
{
    $now = new DateTimeImmutable('now', new DateTimeZone(FESTIVAL_TIMEZONE));

    return [
        'now' => $now->format('Y-m-d H:i:s'),
        'today' => $now->format('Y-m-d 00:00:00'),
    ];
}

function eventTime(string $value): string
{
    $date = new DateTimeImmutable($value, new DateTimeZone(FESTIVAL_TIMEZONE));
    return '<time datetime="' . $date->format('Y-m-d\TH:i') . '">'
        . $date->format('j.n.Y') . ' kl. ' . $date->format('H.i') . '</time>';
}
