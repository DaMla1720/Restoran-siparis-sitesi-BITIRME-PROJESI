<?php
session_start();
include(__DIR__ . "/../config/db.php");

// 1. GİRİŞ KONTROLÜ
if (!isset($_SESSION['user_id'])) {
    header("Location: mlogin.php");
    exit();
}

// 2. SEPET KONTROLÜ
if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$total_price = 0;
$siparis_icerik = "";

// 3. SEPET ÖZETİNİ HAZIRLA
foreach ($_SESSION['cart'] as $id => $quantity) {
    $res = $conn->query("SELECT * FROM urunler WHERE id=$id");
    if ($res && $res->num_rows > 0) {
        $item = $res->fetch_assoc();
        $subtotal = $item['fiyat'] * $quantity;
        $total_price += $subtotal;
        $siparis_icerik .= $item['ad'] . " (x" . $quantity . "), ";
    }
}
$siparis_icerik = rtrim($siparis_icerik, ", ");

// 4. SİPARİŞİ ONAYLA VE KAYDET
if (isset($_POST['siparis_ver'])) {
    // Müşteri bilgilerini çek
    $user_res = $conn->query("SELECT * FROM musteriler WHERE id=$user_id");
    $user_data = $user_res->fetch_assoc();

    $musteri_ad = $user_data['ad_soyad'];
    $musteri_tel = $user_data['telefon'];
    $musteri_adres = $user_data['adres'];
    $siparis_notu = $_POST['siparis_notu']; // Yeni eklenen not alanı

    // SQL Sorgusu (siparis_notu sütunu veritabanında mevcut olmalıdır)
    $sql = "INSERT INTO siparisler (musteri_ad, musteri_tel, musteri_adres, siparis_icerik, siparis_notu, durum) 
            VALUES ('$musteri_ad', '$musteri_tel', '$musteri_adres', '$siparis_icerik', '$siparis_notu', 'Onay Bekliyor')";

    if ($conn->query($sql)) {
        unset($_SESSION['cart']); // Sepeti boşalt
        header("Location: index.php?durum=siparis_alindi");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ödeme Yap - GLAZ</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="navbar">
    <h3><i class="fas fa-lock"></i> Güvenli Ödeme</h3>
    <a href="cart.php" style="color:white;">Sepete Dön</a>
</div>

<div class="dashboard">
    <div style="display: flex; flex-direction: column; gap: 20px; align-items: center; padding-bottom: 50px;">
        
        <div class="card summary-card" style="width: 100%; max-width: 500px; border-left: 5px solid #ed6313;">
            <h3 style="color: #333;"><i class="fas fa-receipt"></i> Sipariş Özeti</h3>
            <p style="margin-top:15px; line-height: 1.6; color: #555;">
                <strong>Ürünler:</strong><br><?php echo $siparis_icerik; ?>
            </p>
            <hr style="margin:20px 0; border:0; border-top:1px solid #eee;">
            <h2 style="color: #ed6313; text-align: right;">Toplam: <?php echo $total_price; ?> TL</h2>
        </div>

        <div class="card checkout-form" style="width: 100%; max-width: 500px;">
            <h3><i class="fas fa-credit-card"></i> Ödeme Bilgileri</h3>
            <form method="POST" style="margin-top: 20px; display: flex; flex-direction: column; gap: 18px;">
                
                <div style="display: flex; flex-direction: column;">
                    <label style="font-size: 13px; color: #666; margin-bottom: 5px;">Sipariş Notu (İsteğe Bağlı)</label>
                    <textarea name="siparis_notu" placeholder="Örn: Kapıyı çalmayın, çocuk uyuyor..." 
                              style="padding: 12px; border-radius: 8px; border: 1px solid #ddd; resize: none; font-family: inherit; height: 70px;"></textarea>
                </div>

                <hr style="border: 0; border-top: 1px dashed #ccc;">

                <div style="display: flex; flex-direction: column;">
                    <label style="font-size: 13px; color: #666; margin-bottom: 5px;">Kart Üzerindeki İsim</label>
                    <input type="text" name="kart_isim" placeholder="AD SOYAD" required style="padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
                </div>

                <div style="display: flex; flex-direction: column;">
                    <label style="font-size: 13px; color: #666; margin-bottom: 5px;">Kart Numarası</label>
                    <input type="text" name="kart_no" placeholder="16 Haneli Rakam" maxlength="16" 
                           inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '');" 
                           required style="padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
                </div>

                <div style="display: flex; flex-direction: column;">
                    <label style="font-size: 13px; color: #666; margin-bottom: 5px;">Son Kullanma (Ay / Yıl)</label>
                    <input type="text" name="kart_tarih" id="kart_tarih" placeholder="AAYY (Örn: 0528)" 
                           maxlength="4" inputmode="numeric" oninput="tarihKontrol(this)" 
                           required style="padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
                    <small id="tarih_uyari" style="color: #ed6313; font-size: 11px; margin-top: 5px;"></small>
                </div>

                <div style="display: flex; flex-direction: column;">
                    <label style="font-size: 13px; color: #666; margin-bottom: 5px;">CVV</label>
                    <input type="password" name="kart_cvv" placeholder="***" maxlength="3" 
                           inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '');" 
                           required style="padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
                </div>

                <button type="submit" name="siparis_ver" class="pay-btn" 
                        style="background: #28a745; color: white; padding: 16px; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; font-size: 16px; margin-top: 10px;">
                    Siparişi Onayla ve Öde
                </button>
            </form>

            <div style="margin-top: 20px; text-align: center; color: #28a745; font-size: 13px; font-weight: bold;">
                <i class="fas fa-shield-alt"></i> 256-bit SSL Güvenli Ödeme Sertifikası
            </div>
        </div>

    </div>
</div>

<script>
function tarihKontrol(input) {
    let val = input.value.replace(/[^0-9]/g, '');
    let uyari = document.getElementById("tarih_uyari");
    uyari.innerText = "";

    if (val.length >= 2) {
        let ay = parseInt(val.substring(0, 2));
        if (ay > 12) {
            val = "12" + val.substring(2);
            uyari.innerText = "Ay 12'den büyük olamaz.";
        } else if (val.substring(0, 2) === "00") {
            val = "01" + val.substring(2);
            uyari.innerText = "Ay 01'den küçük olamaz.";
        }
    }
    
    if (val.length === 4) {
        let yil = parseInt(val.substring(2, 4));
        let suankiYil = new Date().getFullYear() % 100;
        if (yil < suankiYil) {
            uyari.innerText = "Kartın süresi dolmuş.";
        }
    }
    input.value = val;
}
</script>

</body>
</html>