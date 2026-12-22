<?php

declare(strict_types=1);

function eventOverviewParameters(array $query): array
{
    $search = $query['q'] ?? '';

    return [
        'q' => is_string($search) ? $search : '',
        'status' => ($query['status'] ?? '') === 'afsluttede' ? 'afsluttede' : 'aktuelle',
    ];
}
