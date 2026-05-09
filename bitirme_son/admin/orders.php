<?php
session_start();
include(__DIR__ . "/../config/db.php");

// 1. GİRİŞ KONTROLÜ
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// 2. DURUM GÜNCELLEME İŞLEMİ
if (isset($_POST['durum_guncelle'])) {
    $siparis_id = $_POST['siparis_id'];
    $yeni_durum = $_POST['yeni_durum'];
    $conn->query("UPDATE siparisler SET durum='$yeni_durum' WHERE id=$siparis_id");
    header("Location: orders.php");
}

// 3. SİPARİŞLERİ ÇEK (En yeni en üstte)
$siparisler = $conn->query("SELECT * FROM siparisler ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sipariş Yönetimi - GLAZ Admin</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="navbar">
    <h3><i class="fas fa-shopping-bag"></i> Sipariş Yönetimi</h3>
    <div>
        <a href="dashboard.php">Panel</a>
        <a href="products.php">Ürünler</a>
        <a href="logout.php">Çıkış</a>
    </div>
</div>

<div class="dashboard">
    <div class="card">
        <h2>Gelen Siparişler</h2>
        <p style="color: #666; margin-bottom: 20px;">Müşterilerinizin verdiği siparişleri buradan yönetebilirsiniz.</p>

        <table width="100%" style="border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: #f4f4f4; border-bottom: 2px solid #ed6313;">
                    <th style="padding:12px;">No</th>
                    <th style="padding:12px;">Müşteri & İletişim</th>
                    <th style="padding:12px;">Sipariş İçeriği</th>
                    <th style="padding:12px; background: #fffde7;">Müşteri Notu</th> <th style="padding:12px;">Durum</th>
                    <th style="padding:12px;">İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $siparisler->fetch_assoc()): ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding:12px; font-weight: bold;">#<?php echo $row['id']; ?></td>
                    <td style="padding:12px;">
                        <strong><?php echo $row['musteri_ad']; ?></strong><br>
                        <small><?php echo $row['musteri_tel']; ?></small><br>
                        <small style="color: #777;"><?php echo $row['musteri_adres']; ?></small>
                    </td>
                    <td style="padding:12px; font-size: 13px;"><?php echo $row['siparis_icerik']; ?></td>
                    
                    <td style="padding:12px; background: #fffde7;">
                        <?php if(!empty($row['siparis_notu'])): ?>
                            <div style="color: #d32f2f; font-size: 12px; font-weight: bold;">
                                <i class="fas fa-comment-dots"></i> <?php echo $row['siparis_notu']; ?>
                            </div>
                        <?php else: ?>
                            <span style="color: #ccc; font-size: 12px;">Not yok</span>
                        <?php endif; ?>
                    </td>

                    <td style="padding:12px;">
                        <span style="padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; background: #eee; color: #333;">
                            <?php echo $row['durum']; ?>
                        </span>
                    </td>
                    <td style="padding:12px;">
                        <form method="POST" style="display: flex; gap: 5px; margin: 0;">
                            <input type="hidden" name="siparis_id" value="<?php echo $row['id']; ?>">
                            <select name="yeni_durum" style="padding: 5px; font-size: 12px; border-radius: 4px;">
                                <option value="Onay Bekliyor" <?php if($row['durum'] == 'Onay Bekliyor') echo 'selected'; ?>>Onay Bekliyor</option>
                                <option value="Hazırlanıyor" <?php if($row['durum'] == 'Hazırlanıyor') echo 'selected'; ?>>Hazırlanıyor</option>
                                <option value="Yola Çıktı" <?php if($row['durum'] == 'Yola Çıktı') echo 'selected'; ?>>Yola Çıktı</option>
                                <option value="Teslim Edildi" <?php if($row['durum'] == 'Teslim Edildi') echo 'selected'; ?>>Teslim Edildi</option>
                            </select>
                            <button type="submit" name="durum_guncelle" style="width: auto; padding: 5px 10px; background: #28a745; font-size: 12px;">
                                <i class="fas fa-sync-alt"></i>
                            </button>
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