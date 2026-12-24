<?php

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function money(string|int|float $value): string
{
    return number_format((float) $value, 2);
}

function postString(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? $value : '';
}

function postInt(string $key): int
{
    $value = $_POST[$key] ?? null;
    if (!is_string($value) && !is_int($value)) {
        return 0;
    }

    $parsed = filter_var($value, FILTER_VALIDATE_INT);
    return $parsed === false ? 0 : $parsed;
}
