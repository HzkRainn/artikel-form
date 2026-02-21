<?php
// csrf.php
// Proteksi CSRF hanya untuk SECURE MODE

require_once 'session_secure.php';
require_once 'security_mode.php';

function get_csrf_token(): string {
    global $SECURITY_MODE;

    // Di mode vulnerable → CSRF dimatikan (untuk keperluan eksploitasi modul)
    if ($SECURITY_MODE !== 'secure') {
        return '';
    }

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function validate_csrf_token(?string $token): bool {
    global $SECURITY_MODE;

    // Di mode vulnerable → token selalu dianggap valid
    if ($SECURITY_MODE !== 'secure') {
        return true;
    }

    if (!$token || empty($_SESSION['csrf_token'])) {
        return false;
    }

    return hash_equals($_SESSION['csrf_token'], $token);
}