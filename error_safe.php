<?php
require_once 'session_secure.php';
require_once 'security_mode.php';

// =============================
// MODE VULNERABLE
// =============================
if ($SECURITY_MODE === 'vulnerable') {
    // Sesuai modul — versi rentan boleh menampilkan error asli
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    return;
}

// =============================
// MODE SECURE
// =============================
ini_set('display_errors', 0);        // Jangan tampilkan error ke user
ini_set('display_startup_errors', 0);
ini_set('log_errors', 1);            // Catat error ke log
ini_set('error_log', __DIR__ . '/error.log');
error_reporting(E_ALL);

// CUSTOM ERROR HANDLER
set_exception_handler(function ($e) {
    error_log("[EXCEPTION] " . $e->getMessage() . " in " . $e->getFile() . " Line " . $e->getLine());
    echo "<div style='padding:20px;color:#b91c1c;font-family:sans-serif'>
            <h3>Terjadi Kesalahan Sistem</h3>
            <p>Silakan coba beberapa saat lagi.</p>
          </div>";
    exit;
});

set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    error_log("[ERROR] $errstr in $errfile Line $errline");

    echo "<div style='padding:20px;color:#b91c1c;font-family:sans-serif'>
            <h3>Terjadi Kesalahan</h3>
            <p>Kami sedang memperbaikinya.</p>
          </div>";
    exit;
});