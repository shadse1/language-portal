<?php
$host = 'localhost';
$user = 'root';
$pass = '123456';
$dbname = 'language_school';

$conn = new mysqli($host, $user, $pass, $dbname);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Ошибка подключения к базе данных: " . $conn->connect_error);
}
?>
