<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "restoran";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Bağlantı başarısız: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>