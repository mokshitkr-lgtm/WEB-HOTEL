<?php
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';   // Your MySQL password
$DB_NAME = 'web_hotel';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_error) {
    die('Database connection error: ' . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');
?>
