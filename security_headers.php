<?php
// SECURITY HEADERS – sesuai modul SQLi PDF

header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self'; script-src 'self'");
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: no-referrer");

// Jika nanti pakai HTTPS:
// header("Strict-Transport-Security: max-age=63072000; includeSubDomains; preload");
?>