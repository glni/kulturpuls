<?php

declare(strict_types=1);

require_once __DIR__ . '/../public/event-dates.php';

function parseEventTime(string $value): ?DateTimeImmutable
{
    if (!preg_match('/\A[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}T[0-9]{2}:[0-9]{2}(?::[0-9]{2})?\z/', $value)) {
        return null;
    }

    $format = 'Y-m-d\TH:i:s';
    $value = strlen($value) === 16 ? $value . ':00' : $value;
    $wallTime = DateTimeImmutable::createFromFormat('!' . $format, $value, new DateTimeZone('UTC'));
    if (!$wallTime || $wallTime->format($format) !== $value) {
        return null;
    }

    // Find every UTC instant that maps to this local time. At a clock change there can be zero or two.
    $timezone = new DateTimeZone(FESTIVAL_TIMEZONE);
    $timestamp = $wallTime->getTimestamp();
    $matches = [];
    foreach ($timezone->getTransitions($timestamp - 86400, $timestamp + 86400) as $transition) {
        $candidate = $wallTime->setTimestamp($timestamp - $transition['offset'])->setTimezone($timezone);
        if ($candidate->format($format) === $value) {
            $matches[$candidate->getTimestamp()] = $candidate;
        }
    }

    return count($matches) === 1 ? reset($matches) : null;
}

function validateEventInput(array $input, array $categories, array $stages, array &$errors): array
{
    $values = array_map(static fn (string $value): ?string => trim($value) === '' ? null : trim($value), $input);
    foreach (['title' => 'en titel', 'location' => 'et sted'] as $name => $label) {
        if ($values[$name] === null) {
            $errors[$name] = "Indtast $label.";
        } elseif (!preg_match('/\A.{1,150}\z/us', $values[$name])) {
            $errors[$name] = 'Indtast højst 150 tegn i gyldigt tekstformat.';
        }
    }
    if ($values['description'] !== null
        && (strlen($values['description']) > 65535 || !preg_match('//u', $values['description']))) {
        $errors['description'] = 'Beskrivelsen må højst fylde 65.535 byte og skal være gyldig tekst.';
    }

    if ($values['category_id'] === null || !isset($categories[$values['category_id']])) {
        $errors['category_id'] = 'Vælg en kategori fra listen.';
    }
    if ($values['scene_id'] !== null && !isset($stages[$values['scene_id']])) {
        $errors['scene_id'] = 'Vælg en scene fra listen, eller lad feltet stå tomt.';
    }

    $start = $values['starts_at'] === null ? null : parseEventTime($values['starts_at']);
    $end = $values['ends_at'] === null ? null : parseEventTime($values['ends_at']);
    $dateError = 'Vælg dato og et entydigt lokalt klokkeslæt. Ved skift mellem sommer- og vintertid kan nogle klokkeslæt mangle eller forekomme to gange.';
    if ($start === null) {
        $errors['starts_at'] = $values['starts_at'] === null ? 'Indtast en starttid.' : $dateError;
    }
    if ($values['ends_at'] !== null && $end === null) {
        $errors['ends_at'] = $dateError;
    } elseif ($start !== null && $end !== null && $end <= $start) {
        $errors['ends_at'] = 'Sluttidspunktet skal ligge efter starttidspunktet.';
    }
    $values['starts_at'] = $start?->format('Y-m-d H:i:s');
    $values['ends_at'] = $end?->format('Y-m-d H:i:s');

    if ($values['price'] !== null) {
        if (!preg_match('/\A0*([0-9]{1,6})(?:[,.]([0-9]{1,2}))?\z/', $values['price'], $price)) {
            $errors['price'] = 'Indtast en pris mellem 0 og 999.999,99 kr. med højst to decimaler.';
        } else {
            $values['price'] = $price[1] . '.' . ($price[2] ?? '00');
        }
    }
    if ($values['minimum_age'] !== null) {
        $age = ltrim($values['minimum_age'], '0') ?: '0';
        if (!ctype_digit($values['minimum_age']) || strlen($age) > 10 || (float) $age > 2147483647) {
            $errors['minimum_age'] = 'Indtast en aldersgrænse mellem 0 og 2.147.483.647 som heltal.';
        } else {
            $values['minimum_age'] = $age;
        }
    }

    return $values;
}
