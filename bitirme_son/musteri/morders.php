<?php
session_start();
// Bir üst klasördeki config/db.php'ye ulaşıyoruz
include(__DIR__ . "/../config/db.php");

// Giriş kontrolü: Giriş yapmamışsa mlogin.php'ye yönlendir
if (!isset($_SESSION['user_id'])) {
    header("Location: mlogin.php");
    exit();
}

// Oturumdaki kullanıcı adını alıyoruz (Siparişleri bu isme göre filtreleyeceğiz)
$user_name = $_SESSION['user_name'];

// Veritabanından sadece bu müşteriye ait olan siparişleri ID'ye göre tersten (en yeni en üstte) çekiyoruz
$siparisler = $conn->query("SELECT * FROM siparisler WHERE musteri_ad = '$user_name' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Siparişlerim - GLAZ Restoran</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="navbar">
    <h3><i class="fas fa-utensils"></i> GLAZ Restoran</h3>
    <div>
        <a href="index.php">Menüye Dön</a>
        <a href="cart.php">Sepetim</a>
        <a href="logout.php">Çıkış Yap</a>
    </div>
</div>

<div class="dashboard">
    <div class="card">
        <h2 style="color: #ed6313; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px;">
            <i class="fas fa-list-check"></i> Sipariş Geçmişim
        </h2>

        <table width="100%" style="border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: #fafafa; border-bottom: 2px solid #ed6313;">
                    
                    <th style="padding:15px;">İçerik</th>
                    <th style="padding:15px; text-align: center;">Durum</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($siparisler && $siparisler->num_rows > 0): ?>
                    <?php while($row = $siparisler->fetch_assoc()): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                        
                            <td style="padding:15px; font-size: 14px; color: #333;">
                                <?php echo $row['siparis_icerik']; ?>
                            </td>
                            <td style="padding:15px; text-align: center;">
                                <?php 
                                    // Duruma göre renk belirleme
                                    $durum = $row['durum'];
                                    $bg_color = "#ed6313"; // Onay Bekliyor (Varsayılan Turuncu)
                                    
                                    if($durum == "Hazırlanıyor") $bg_color = "#17a2b8"; // Mavi
                                    if($durum == "Yola Çıktı") $bg_color = "#007bff";   // Koyu Mavi
                                    if($durum == "Teslim Edildi") $bg_color = "#28a745"; // Yeşil
                                ?>
                                <span style="background: <?php echo $bg_color; ?>; color: white; padding: 6px 15px; border-radius: 20px; font-size: 11px; font-weight: bold; display: inline-block;">
                                    <i class="fas fa-circle-dot"></i> <?php echo $durum; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="padding:50px; text-align:center; color:#999;">
                            <i class="fas fa-box-open" style="font-size: 40px; margin-bottom: 15px; display: block;"></i>
                            Henüz bir sipariş vermemişsiniz.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>