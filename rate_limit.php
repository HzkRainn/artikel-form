<?php
// rate_limit.php
require_once 'session_secure.php';

if (!isset($_SESSION['rate_limit'])) {
    $_SESSION['rate_limit'] = [
        "count" => 0,
        "last_attempt" => time()
    ];
}

function check_rate_limit(int $maxAttempts = 5, int $cooldown = 60) {
    $now = time();
    $count = $_SESSION['rate_limit']['count'];
    $last  = $_SESSION['rate_limit']['last_attempt'];

    // Jika melewati cooldown, reset limit
    if ($now - $last > $cooldown) {
        $_SESSION['rate_limit']['count'] = 0;
        $_SESSION['rate_limit']['last_attempt'] = $now;
        return;
    }

    // Jika mencapai batas
    if ($count >= $maxAttempts) {
        http_response_code(429);
        die("<div style='padding:20px;font-family:sans-serif;color:#b91c1c'>
                <h3>429 Too Many Attempts</h3>
                Anda telah gagal login terlalu banyak. Coba lagi dalam 1 menit.
             </div>");
    }
}

function record_failed_attempt() {
    $_SESSION['rate_limit']['count']++;
    $_SESSION['rate_limit']['last_attempt'] = time();
}

function reset_rate_limit() {
    $_SESSION['rate_limit']['count'] = 0;
    $_SESSION['rate_limit']['last_attempt'] = time();
}