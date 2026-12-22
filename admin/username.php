<?php

declare(strict_types=1);

function isValidAdminUsername(string $username): bool
{
    return preg_match('/\A[^\p{C}]{1,80}\z/u', $username) === 1;
}
