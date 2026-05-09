<?php

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "restoran";

// Bağlantı oluştur
$conn = new mysqli($servername, $username, $password, $dbname);

// Bağlantıyı kontrol et
if ($conn->connect_error) {
    die("Bağlantı başarısız: " . $conn->connect_error);
}

// Türkçe karakter sorunu olmaması için
$conn->set_charset("utf8");

?>