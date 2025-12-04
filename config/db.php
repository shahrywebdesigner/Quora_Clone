<?php
// config/db.php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'quora_clone';

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    die("DB connection failed: " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");
