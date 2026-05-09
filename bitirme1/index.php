<?php
include("../config/db.php");

$result = $conn->query("SELECT * FROM products");

while ($row = $result->fetch_assoc()) {
    echo $row['name'] . " - " . $row['price'] . " TL";
    echo "<a href='cart.php?id=".$row['id']."'>Sepete Ekle</a><br>";
}
?>