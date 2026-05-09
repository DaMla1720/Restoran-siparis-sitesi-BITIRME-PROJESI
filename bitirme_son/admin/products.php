<?php
session_start();
include(__DIR__ . "/../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// 1. ÜRÜN EKLEME VEYA GÜNCELLEME İŞLEMİ
if (isset($_POST['urun_kaydet'])) {
    $ad = $_POST['urun_ad'];
    $icerik = $_POST['urun_icerik'];
    $fiyat = $_POST['urun_fiyat'];
    $kategori = $_POST['urun_kategori']; 
    $id = $_POST['urun_id']; 

    if ($id != "") {
        // GÜNCELLE (Kategori eklendi)
        $conn->query("UPDATE urunler SET ad='$ad', icerik='$icerik', fiyat='$fiyat', kategori='$kategori' WHERE id=$id");
    } else {
        // YENİ EKLE (Kategori eklendi)
        $conn->query("INSERT INTO urunler (ad, icerik, fiyat, kategori) VALUES ('$ad', '$icerik', '$fiyat', '$kategori')");
    }
    header("Location: products.php");
}

// 2. SİLME İŞLEMİ
if (isset($_GET['sil'])) {
    $id = $_GET['sil'];
    $conn->query("DELETE FROM urunler WHERE id=$id");
    header("Location: products.php");
}

// 3. DÜZENLENECEK ÜRÜNÜN BİLGİLERİNİ ÇEKME
$duzenle_ad = ""; $duzenle_icerik = ""; $duzenle_fiyat = ""; $duzenle_kategori = ""; $duzenle_id = "";
if (isset($_GET['duzenle'])) {
    $id = $_GET['duzenle'];
    $res = $conn->query("SELECT * FROM urunler WHERE id=$id");
    $item = $res->fetch_assoc();
    $duzenle_ad = $item['ad'];
    $duzenle_icerik = $item['icerik'];
    $duzenle_fiyat = $item['fiyat'];
    $duzenle_kategori = $item['kategori'];
    $duzenle_id = $item['id'];
}

// 4. TÜM ÜRÜNLERİ LİSTELE
$urunler = $conn->query("SELECT * FROM urunler ORDER BY kategori ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ürün Yönetimi - GLAZ</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="navbar">
    <h3>GLAZ Admin - Ürünler</h3>
    <div>
        <a href="dashboard.php">Panel</a>
        <a href="orders.php">Siparişler</a>
        <a href="logout.php">Çıkış</a>
    </div>
</div>

<div class="dashboard">
    <div class="card">
        <h2><?php echo ($duzenle_id != "") ? "Ürünü Güncelle" : "Yeni Ürün Ekle"; ?></h2>
        <form method="POST" style="display: flex; flex-direction: column; gap: 10px; margin-top: 15px;">
            <input type="hidden" name="urun_id" value="<?php echo $duzenle_id; ?>">
            
            <input type="text" name="urun_ad" placeholder="Ürün Adı" value="<?php echo $duzenle_ad; ?>" required>
            
            <textarea name="urun_icerik" placeholder="Ürün İçeriği" rows="3" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc;"><?php echo $duzenle_icerik; ?></textarea>
            
            <select name="urun_kategori" required style="padding: 10px; border-radius: 5px; border: 1px solid #ccc;">
                <option value="">Kategori Seçin</option>
                <option value="Hamburgerler" <?php if($duzenle_kategori == "Hamburgerler") echo "selected"; ?>>Hamburgerler</option>
                <option value="İçecekler" <?php if($duzenle_kategori == "İçecekler") echo "selected"; ?>>İçecekler</option>
                <option value="Tatlılar" <?php if($duzenle_kategori == "Tatlılar") echo "selected"; ?>>Tatlılar</option>
            </select>

            <input type="number" step="0.01" name="urun_fiyat" placeholder="Fiyat" value="<?php echo $duzenle_fiyat; ?>" required>
            
            <button type="submit" name="urun_kaydet"><?php echo ($duzenle_id != "") ? "Bilgileri Güncelle" : "Ürünü Kaydet"; ?></button>
            
            <?php if($duzenle_id != ""): ?>
                <a href="products.php" style="text-align:center; color:gray; text-decoration:none;">Vazgeç</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <h2>Mevcut Ürünler</h2>
        <table border="1" width="100%" style="margin-top: 15px; border-collapse: collapse;">
            <thead>
                <tr style="background: #eee;">
                    <th style="padding: 10px;">Kategori</th>
                    <th style="padding: 10px;">Ürün Adı</th>
                    <th style="padding: 10px;">Fiyat</th>
                    <th style="padding: 10px;">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $urunler->fetch_assoc()): ?>
                <tr>
                    <td style="padding: 10px;"><span style="background: #ed6313; color: white; padding: 2px 8px; border-radius: 10px; font-size: 11px;"><?php echo $row['kategori']; ?></span></td>
                    <td style="padding: 10px;"><strong><?php echo $row['ad']; ?></strong><br><small style="color: #666;"><?php echo $row['icerik']; ?></small></td>
                    <td style="padding: 10px;"><b><?php echo $row['fiyat']; ?> TL</b></td>
                    <td style="padding: 10px;">
                        <a href="products.php?duzenle=<?php echo $row['id']; ?>" style="color: blue; margin-right: 10px;">Düzenle</a>
                        <a href="products.php?sil=<?php echo $row['id']; ?>" onclick="return confirm('Silinsin mi?')" style="color: red;">Sil</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>