<?php
declare(strict_types=1);

use EbookLibrary\Models\User;

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function current_user(): ?User
{
    return isset($_SESSION['user']) && is_array($_SESSION['user'])
        ? User::fromArray($_SESSION['user'])
        : null;
}

function require_login(): User
{
    $user = current_user();
    if ($user === null) {
        flash('error', 'Silakan masuk terlebih dahulu untuk melanjutkan.');
        redirect('login.php');
    }
    return $user;
}

function require_admin(): User
{
    $user = require_login();
    if (!$user->isAdmin()) {
        http_response_code(403);
        exit('Akses ditolak. Halaman ini hanya untuk admin.');
    }
    return $user;
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return is_string($value) ? $value : null;
}

function csrf_token(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Sesi formulir tidak valid. Muat ulang halaman dan coba kembali.');
    }
}

function money(int $amount): string
{
    return 'Rp' . number_format($amount, 0, ',', '.');
}
