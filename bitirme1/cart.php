<?php
session_start();

$id = $_GET['id'];

$_SESSION['cart'][] = $id;

echo "Ürün sepete eklendi!";
?>