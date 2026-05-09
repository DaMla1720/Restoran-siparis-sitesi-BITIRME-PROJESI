<?php
session_start();

if (isset($_GET['id'])) {
    $p_id = $_GET['id'];

    // Eğer ürün sepette varsa sil
    if (isset($_SESSION['cart'][$p_id])) {
        unset($_SESSION['cart'][$p_id]);
    }
}

// Tekrar sepet sayfasına yönlendir
header("Location: cart.php?durum=silindi");
exit();
?>