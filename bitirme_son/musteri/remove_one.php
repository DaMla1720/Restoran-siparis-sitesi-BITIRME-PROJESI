<?php
session_start();

if (isset($_GET['id'])) {
    $p_id = $_GET['id'];

    // Eğer ürün sepette varsa kontrol et
    if (isset($_SESSION['cart'][$p_id])) {
        if ($_SESSION['cart'][$p_id] > 1) {
            // Adet 1'den büyükse bir azalt
            $_SESSION['cart'][$p_id]--;
        } else {
            // Adet 1 ise ürünü sepetten tamamen sil
            unset($_SESSION['cart'][$p_id]);
        }
    }
}

// İşlem bitince sepet sayfasına geri dön
header("Location: cart.php");
exit();
?>