<?php
session_start();
include("../config/db.php");

$user_id = $_SESSION['user_id'];

$conn->query("INSERT INTO orders (user_id, status) VALUES ($user_id, 'Hazırlanıyor')");
$order_id = $conn->insert_id;

foreach ($_SESSION['cart'] as $product_id) {
    $conn->query("INSERT INTO order_details (order_id, product_id, quantity)
                  VALUES ($order_id, $product_id, 1)");
}

unset($_SESSION['cart']);

echo "Sipariş oluşturuldu!";
?>