<?php
// auth_check.php
require_once 'session_secure.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}