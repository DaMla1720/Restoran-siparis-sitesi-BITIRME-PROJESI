<?php
session_start();

if (isset($_GET['id'])) {
    $p_id = $_GET['id'];

    // Sepette bu ürün varsa adedini bir artır
    if (isset($_SESSION['cart'][$p_id])) {
        $_SESSION['cart'][$p_id]++;
    } else {
        // Eğer sepette yoksa (doğrudan linkle gelindiyse) 1 adet olarak ekle
        $_SESSION['cart'][$p_id] = 1;
    }
}

// İşlem bitince sepet sayfasına geri dön
header("Location: cart.php");
exit();
?>