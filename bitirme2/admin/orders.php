<?php
session_start();
include(__DIR__ . "/../config/db.php");

// Oturum kontrolü
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Sipariş Durumu Güncelleme İşlemi
if (isset($_POST['durum_guncelle'])) {
    $siparis_id = $_POST['siparis_id'];
    $yeni_durum = $_POST['durum'];
    
    // Senin istediğin doğrudan sorgu yapısı
    $conn->query("UPDATE siparisler SET durum='$yeni_durum' WHERE id=$siparis_id");
    header("Location: orders.php");
}

// Siparişleri Listele (Müşteri bilgileriyle birlikte çekiyoruz)
// Raporundaki "kullanıcı bilgilerine erişebilir" maddesi için [cite: 19]
$siparisler = $conn->query("SELECT * FROM siparisler ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sipariş Yönetimi - GLAZ</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="navbar">
    <h3>GLAZ Admin - Siparişler</h3>
    <div>
        <a href="dashboard.php">Panel</a>
        <a href="products.php">Ürünler</a>
        <a href="logout.php">Çıkış</a>
    </div>
</div>

<div class="dashboard">
    <div class="card">
        <h2>Gelen Siparişler</h2>
        <table border="1" width="100%" style="margin-top: 15px; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: #eee;">
                    <th style="padding: 10px;">Sipariş No</th>
                    <th style="padding: 10px;">Müşteri Bilgileri</th>
                    <th style="padding: 10px;">Ürünler</th>
                    <th style="padding: 10px;">Durum</th>
                    <th style="padding: 10px;">İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $siparisler->fetch_assoc()): ?>
                <tr>
                    <td style="padding: 10px;">#<?php echo $row['id']; ?></td>
                    <td style="padding: 10px;">
                        <strong><?php echo $row['musteri_ad']; ?></strong><br>
                        <?php echo $row['musteri_tel']; ?><br>
                        <?php echo $row['musteri_adres']; ?>
                    </td>
                    <td style="padding: 10px;"><?php echo $row['siparis_icerik']; ?></td>
                    <td style="padding: 10px;">
                        <span style="color: orange; font-weight: bold;">
                            <?php echo $row['durum']; ?>
                        </span>
                    </td>
                    <td style="padding: 10px;">
                        <form method="POST">
                            <input type="hidden" name="siparis_id" value="<?php echo $row['id']; ?>">
                            <select name="durum" style="padding: 5px;">
                                <option value="Onay Bekliyor">Onay Bekliyor</option>
                                <option value="Hazırlanıyor">Hazırlanıyor</option>
                                <option value="Yola Çıktı">Yola Çıktı</option>
                                <option value="Teslim Edildi">Teslim Edildi</option>
                            </select>
                            <button type="submit" name="durum_guncelle" style="padding: 5px; width: auto; background: #28a745;">Güncelle</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>