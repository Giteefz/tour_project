<?php

$env = parse_ini_file(__DIR__ . '/.env');

$server = $env['DB_SERVER'];
$user = $env['DB_USER'];
$pass = $env['DB_PASSWORD'];
$dbname = $env['DB_NAME'];

$conn = new mysqli($server, $user, $pass, $dbname);

// bağlantı kontrolü
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>