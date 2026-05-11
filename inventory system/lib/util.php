<?php
declare(strict_types=1);

function app_config(): array
{
    static $cfg = null;
    if (is_array($cfg)) {
        return $cfg;
    }
    $cfg = require __DIR__ . '/../config.php';
    return $cfg;
}

function base_path(string $path = ''): string
{
    $cfg = app_config();
    $base = rtrim((string)($cfg['app']['base_path'] ?? ''), '/');
    if ($base === '') {
        $script = (string)($_SERVER['SCRIPT_NAME'] ?? '');
        $dir = str_replace('\\', '/', dirname($script));
        $base = ($dir === '/' || $dir === '.') ? '' : $dir;
    }
    $path = ltrim($path, '/');
    return $base . ($path !== '' ? '/' . $path : '');
}

function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $to): never
{
    header('Location: ' . $to);
    exit;
}

function flash_set(string $type, string $message): void
{
    $_SESSION['_flash'] = ['type' => $type, 'message' => $message];
}

function flash_get(): ?array
{
    if (!isset($_SESSION['_flash'])) {
        return null;
    }
    $v = $_SESSION['_flash'];
    unset($_SESSION['_flash']);
    return is_array($v) ? $v : null;
}

