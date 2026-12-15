<?php

function memoEffectFieldsFromInput(array $input): array
{
    $effectType = $input['effect_type'] ?? 'indefinite';
    if (!is_string($effectType) || !in_array($effectType, ['indefinite', 'dated', 'none'], true)) {
        throw new InvalidArgumentException('Choose a valid effect type.');
    }

    if ($effectType !== 'dated') {
        return [
            'effect_type' => $effectType,
            'effect_start' => null,
            'effect_end' => null,
        ];
    }

    $start = memoEffectDateTimeFromInput($input['effect_start'] ?? null);
    $end = memoEffectDateTimeFromInput($input['effect_end'] ?? null);
    if ($start === null || $end === null) {
        throw new InvalidArgumentException('Enter valid start and end dates for the date range.');
    }
    if ($start > $end) {
        throw new InvalidArgumentException('The end date must be on or after the start date.');
    }

    return [
        'effect_type' => 'dated',
        'effect_start' => $start->format('Y-m-d H:i:s'),
        'effect_end' => $end->format('Y-m-d H:i:s'),
    ];
}

function memoEffectDateTimeFromInput($value): ?DateTimeImmutable
{
    if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/D', $value)) {
        return null;
    }

    $dateTime = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $value);
    $errors = DateTimeImmutable::getLastErrors();
    if (
        $dateTime === false
        || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
        || $dateTime->format('Y-m-d\TH:i') !== $value
    ) {
        return null;
    }

    return $dateTime;
}
