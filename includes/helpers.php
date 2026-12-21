<?php

declare(strict_types=1);

/**
 * Shared utility helpers for escaping, validation, URL safety, CSRF, flash
 * messages, and redirects.
 */

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function textLength(string $value): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }
    if (function_exists('iconv_strlen')) {
        $length = iconv_strlen($value, 'UTF-8');
        if ($length !== false) {
            return $length;
        }
    }
    return strlen($value);
}

function safeExternalUrl(?string $url): ?string
{
    if ($url === null) {
        return null;
    }
    $trimmed = trim($url);
    if ($trimmed === '' || !filter_var($trimmed, FILTER_VALIDATE_URL)) {
        return null;
    }
    $scheme = strtolower((string) parse_url($trimmed, PHP_URL_SCHEME));
    if (!in_array($scheme, ['http', 'https'], true)) {
        return null;
    }
    return $trimmed;
}

function doiUrl(?string $doi): ?string
{
    if ($doi === null) {
        return null;
    }
    $trimmed = trim($doi);
    if ($trimmed === '') {
        return null;
    }
    $clean = preg_replace('#^https?://(?:dx\.)?doi\.org/#i', '', $trimmed);
    if ($clean === null || !preg_match('#^10\.\d{4,9}/\S+$#', $clean)) {
        return null;
    }
    return 'https://doi.org/' . str_replace('%2F', '/', rawurlencode($clean));
}

function formatDateDisplay(?string $dateString): string
{
    if ($dateString === null || trim($dateString) === '') {
        return 'Pending';
    }
    $timestamp = strtotime($dateString);
    if ($timestamp === false) {
        return $dateString;
    }
    return date('d M Y', $timestamp);
}

function getFacultyPortraitPath(): string
{
    $root = dirname(__DIR__);
    foreach (['assets/images/faculty-portrait.webp', 'assets/images/faculty-portrait.jpg', 'assets/images/faculty-portrait.png'] as $candidate) {
        if (is_file($root . '/' . $candidate)) {
            return $candidate;
        }
    }
    return 'assets/images/faculty-photo.svg';
}

function getCsrfToken(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(mixed $token): bool
{
    if (!is_string($token) || $token === '' || empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function setFlash(string $key, mixed $value): void
{
    $_SESSION['flash'][$key] = $value;
}

function getFlash(string $key, mixed $default = null): mixed
{
    if (!isset($_SESSION['flash']) || !array_key_exists($key, $_SESSION['flash'])) {
        return $default;
    }
    $value = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return $value;
}

function redirect(string $location, int $statusCode = 303): never
{
    header('Location: ' . $location, true, $statusCode);
    exit;
}

function countDigits(string $value): int
{
    return preg_match_all('/[0-9]/', $value);
}
