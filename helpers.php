<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Limpia y sanitiza entrada de formulario.
 */
function clean_input(?string $value): string
{
    $value = trim((string) $value);
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false);
}

/**
 * Escapa texto para mostrar en HTML de forma segura.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false);
}

function is_valid_phone(string $phone): bool
{
    return (bool) preg_match('/^\d{8}$/', $phone);
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function set_old(array $data): void
{
    $_SESSION['old'] = $data;
}

function get_old(): array
{
    if (!isset($_SESSION['old'])) {
        return [];
    }

    $old = $_SESSION['old'];
    unset($_SESSION['old']);
    return is_array($old) ? $old : [];
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}
