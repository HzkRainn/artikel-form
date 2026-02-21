<?php

// Ambil token per tab dari cookie
$tabToken = $_COOKIE['AF_TAB_TOKEN'] ?? null;

// Jika tabToken tidak ada → tab dianggap baru → gunakan mode nol-login
if (!$tabToken) {
    session_name("AF_NEWVISITOR");
} else {
    // Nama session benar-benar berbeda untuk setiap TAB
    session_name("AF_SESSID_" . $tabToken);
}

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/artikel_form',
    'secure' => false,
    'httponly' => true,
    'samesite' => 'Lax',
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}