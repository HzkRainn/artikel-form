<?php
// db.php
$host     = "localhost";
$user     = "root";
$password = "";       // sesuaikan
$dbname   = "artikel_form";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>