<?php
session_start();

include(__DIR__ . "/../config/db.php");

// Giriş kontrolü
if (!isset($_SESSION['user_id'])) {
    header("Location: mlogin.php");
    exit();
}

$total_price = 0;
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sepetim - GLAZ Restoran</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="navbar">
    <h3><i class="fas fa-shopping-basket"></i> Sepetim</h3>
    <div>
        <a href="index.php">Menüye Dön</a>
        <a href="logout.php">Çıkış</a>
    </div>
</div>

<div class="dashboard">
    <div class="card">
        <h2 style="color: #ed6313; border-bottom: 2px solid #eee; padding-bottom: 10px;">Sipariş Detayları</h2>
        
        <table width="100%" style="margin-top:20px; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: #fafafa; border-bottom: 2px solid #ed6313;">
                    <th style="padding:15px;">Ürün</th>
                    <th style="padding:15px; text-align:center;">Adet</th>
                    <th style="padding:15px;">Birim Fiyat</th>
                    <th style="padding:15px;">Toplam</th>
                    <th style="padding:15px;">İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (!empty($_SESSION['cart'])) {
                    foreach ($_SESSION['cart'] as $id => $quantity) {
                        // Ürün bilgilerini çekiyoruz
                        $res = $conn->query("SELECT * FROM urunler WHERE id=$id");
                        if ($res && $res->num_rows > 0) {
                            $item = $res->fetch_assoc();
                            $subtotal = $item['fiyat'] * $quantity;
                            $total_price += $subtotal;
                            ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding:15px;"><strong><?php echo $item['ad']; ?></strong></td>
                                <td style="padding:15px; text-align:center;">
                                    <div style="display: flex; align-items: center; justify-content: center; gap: 15px;">
                                        <a href="remove_one.php?id=<?php echo $id; ?>" style="text-decoration:none; color:#ed6313; font-size:22px; font-weight:bold;">-</a>
                                        
                                        <span style="background:#f0f0f0; padding:5px 15px; border-radius:5px; min-width:30px; text-align:center;"><?php echo $quantity; ?></span>
                                        
                                        <a href="add_to_cart_alt.php?id=<?php echo $id; ?>" style="text-decoration:none; color:#28a745; font-size:20px; font-weight:bold;">+</a>
                                    </div>
                                </td>
                                <td style="padding:15px;"><?php echo $item['fiyat']; ?> TL</td>
                                <td style="padding:15px; font-weight:bold; color:#333;"><?php echo $subtotal; ?> TL</td>
                                <td style="padding:15px;">
                                    <a href="remove_from_cart.php?id=<?php echo $id; ?>" style="color: #ff0000; text-decoration: none; font-size:13px;">
                                        <i class="fas fa-trash-alt"></i> Hepsini Kaldır
                                    </a>
                                </td>
                            </tr>
                            <?php
                        }
                    }
                } else {
                    echo "<tr><td colspan='5' style='padding:50px; text-align:center; color:#999;'>Sepetinizde ürün bulunmamaktadır.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <?php if ($total_price > 0): ?>
            <div style="margin-top:30px; text-align: right; border-top: 2px solid #eee; padding-top: 20px;">
                <h3 style="font-size: 24px; color: #333;">Genel Toplam: <span style="color: #ed6313;"><?php echo $total_price; ?> TL</span></h3>
                <br>
                <a href="checkout.php" style="display:inline-block; padding:15px 35px; background:#28a745; color:white; text-decoration:none; border-radius:8px; font-weight:bold; font-size: 18px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <i class="fas fa-credit-card"></i> Ödemeye Geç
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>