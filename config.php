<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    // Cookies: HTTP-only, SameSite Lax. Secure flag is conditional so the dev server works too.
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Constant salt used only for hashing IPs before storing them on feedback rows.
if (!defined('APP_SALT')) {
    define('APP_SALT', 'tw-salt-rotate-in-production');
}

// Resolve the base URL once (e.g. http://localhost:8000) so share links are real.
if (!function_exists('base_url')) {
    function base_url(): string
    {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return $scheme . '://' . $host;
    }
}

require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/classes/Feedback.php';
