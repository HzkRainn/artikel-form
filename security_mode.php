<?php
// security_mode.php
require_once 'session_secure.php';

// Ganti mode lewat ?mode=secure / ?mode=vulnerable
if (isset($_GET['mode']) && in_array($_GET['mode'], ['secure', 'vulnerable'], true)) {
    $_SESSION['security_mode'] = $_GET['mode'];
}

// default secure
if (empty($_SESSION['security_mode'])) {
    $_SESSION['security_mode'] = 'secure';
}

$SECURITY_MODE = $_SESSION['security_mode'];