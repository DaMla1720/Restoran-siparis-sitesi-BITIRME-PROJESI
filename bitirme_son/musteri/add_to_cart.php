<?php
session_start();

if ($_POST && isset($_POST['product_id'])) {
    $p_id = $_POST['product_id'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    if (isset($_SESSION['cart'][$p_id])) {
        $_SESSION['cart'][$p_id]++;
    } else {
        $_SESSION['cart'][$p_id] = 1;
    }

    // Başarı mesajı için status parametresi gönderiyoruz
    header("Location: index.php?durum=eklendi");
    exit();
}
?>