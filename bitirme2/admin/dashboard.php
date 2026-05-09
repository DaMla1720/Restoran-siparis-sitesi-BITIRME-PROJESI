<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="navbar">
    <h3>Admin Panel</h3>
    <div>
        <a href="products.php">Ürünler</a>
        <a href="orders.php">Siparişler</a>
        <a href="logout.php">Çıkış</a>
    </div>
</div>
<div class="dashboard">
    <div class="card">
        <h2>Hoşgeldin!</h2>
        <p>Admin paneline başarıyla giriş yaptın.</p>
    </div>
</div>
</body>
</html>