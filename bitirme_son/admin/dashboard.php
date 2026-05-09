<?php
session_start();
include(__DIR__ . "/../config/db.php");

// 1. GİRİŞ KONTROLÜ
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// 2. İSTATİSTİKLERİ VERİTABANINDAN ÇEK
// Toplam Sipariş Sayısı
$siparis_sorgu = $conn->query("SELECT COUNT(id) as sayi FROM siparisler");
$toplam_siparis = $siparis_sorgu->fetch_assoc()['sayi'];

// Menüdeki Aktif Ürün Sayısı
$urun_sorgu = $conn->query("SELECT COUNT(id) as sayi FROM urunler");
$toplam_urun = $urun_sorgu->fetch_assoc()['sayi'];

// Bekleyen Sipariş Sayısı 
$bekleyen_sorgu = $conn->query("SELECT COUNT(id) as sayi FROM siparisler WHERE durum = 'Onay Bekliyor'");
$bekleyen_siparis = $bekleyen_sorgu->fetch_assoc()['sayi'];
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>GLAZ Admin - Panel</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="navbar">
    <h3><i class="fas fa-user-shield"></i> GLAZ Admin Panel</h3>
    <div>
        <a href="products.php"><i class="fas fa-utensils"></i> Ürün Yönetimi</a>
        <a href="orders.php"><i class="fas fa-shopping-bag"></i> Siparişler</a>
        <a href="logout.php" style="background:#c82333; padding: 5px 15px; border-radius: 5px;"><i class="fas fa-sign-out-alt"></i> Çıkış</a>
    </div>
</div>

<div class="dashboard">
    <div class="card">
        <h2>Hoş geldin, Yönetici!</h2>
        <p style="color: #666;">Restoranınızın bugünkü genel durumu aşağıdadır.</p>
    </div>

    <div style="display: flex; gap: 20px; margin-top: 20px; flex-wrap: wrap;">
        
        <div class="card" style="flex: 1; min-width: 200px; background: #ed6313; color: white; text-align: center; margin: 0;">
            <i class="fas fa-box" style="font-size: 30px; margin-bottom: 10px;"></i>
            <h2 style="font-size: 35px; margin: 0;"><?php echo $toplam_siparis; ?></h2>
            <p>Toplam Sipariş</p>
        </div>

        <div class="card" style="flex: 1; min-width: 200px; background: #dc3545; color: white; text-align: center; margin: 0;">
            <i class="fas fa-clock" style="font-size: 30px; margin-bottom: 10px;"></i>
            <h2 style="font-size: 35px; margin: 0;"><?php echo $bekleyen_siparis; ?></h2>
            <p>Bekleyen Onay</p>
        </div>

        <div class="card" style="flex: 1; min-width: 200px; background: #333; color: white; text-align: center; margin: 0;">
            <i class="fas fa-hamburger" style="font-size: 30px; margin-bottom: 10px;"></i>
            <h2 style="font-size: 35px; margin: 0;"><?php echo $toplam_urun; ?></h2>
            <p>Menüdeki Ürün</p>
        </div>

    </div>

    <div style="margin-top: 30px;">
        <h3>Hızlı İşlemler</h3>
        <div style="display: flex; gap: 15px; margin-top: 10px;">
            <a href="products.php" class="card" style="flex: 1; text-decoration: none; color: inherit; text-align: center; border-bottom: 3px solid #ed6313;">
                <i class="fas fa-plus-circle" style="color: #ed6313;"></i><br>Yeni Ürün Ekle
            </a>
            <a href="orders.php" class="card" style="flex: 1; text-decoration: none; color: inherit; text-align: center; border-bottom: 3px solid #28a745;">
                <i class="fas fa-clipboard-list" style="color: #28a745;"></i><br>Siparişleri Yönet
            </a>
        </div>
    </div>
</div>

</body>
</html>