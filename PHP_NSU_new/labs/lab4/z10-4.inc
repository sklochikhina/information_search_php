<?php

$host = "localhost";
$user = "root";
$password = "root";
$db = "study";

$conn = mysqli_connect($host, $user, $password, $db);
if (!$conn) {
    die("Ошибка соединения с БД: " . mysqli_connect_error());
}

?>
