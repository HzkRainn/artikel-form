<?php
require_once 'session_secure.php';

// kosongkan array session
$_SESSION = [];

// hapus cookie session di browser (supaya bersih di semua tab)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// hancurkan session di server
session_destroy();

// redirect ke login
header("Location: login.php");
exit;