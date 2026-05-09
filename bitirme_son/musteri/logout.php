<?php
session_start();

// Tüm oturum verilerini temizle
session_unset();

// Oturumu tamamen sonlandır
session_destroy();

// Müşteri giriş sayfasına yönlendir
header("Location: mlogin.php");
exit();
?>