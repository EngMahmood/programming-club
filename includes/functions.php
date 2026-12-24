<?php
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function selected(string $current, string $option): string
{
    return $current === $option ? ' selected' : '';
}

function checked(string $current, string $option): string
{
    return $current === $option ? ' checked' : '';
}

function checkedInArray(string $item, array $items): string
{
    return in_array($item, $items, true) ? ' checked' : '';
}

function fieldError(string $field, array $errors): string
{
    if (empty($errors[$field])) {
        return '';
    }
    return '<span class="field-error">' . e($errors[$field]) . '</span>';
}

function invalidAttr(string $field, array $errors): string
{
    if (empty($errors[$field])) {
        return '';
    }
    return ' class="is-invalid" aria-invalid="true"';
}
