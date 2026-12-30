<?php
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER');
$passWord = getenv('DB_PASSWORD');
$dbName = getenv('DB_NAME');
if ($user === false || $passWord === false || $dbName === false) {
    http_response_code(500);
    exit('Database configuration required.');
}
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = new mysqli($host, $user, $passWord, $dbName);
if ($mysqli->connect_errno || !$mysqli->set_charset('utf8mb4')) {
    http_response_code(500);
    exit('Database connection failed.');
}
?>