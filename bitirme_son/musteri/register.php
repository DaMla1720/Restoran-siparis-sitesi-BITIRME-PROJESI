<?php
// Dosya yolunu bir üst klasöre göre ayarladık
include(__DIR__ . "/../config/db.php");

if ($_POST) {
    $ad_soyad = $_POST['ad_soyad'];
    $telefon = $_POST['telefon'];
    $adres = $_POST['adres'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    
    $sql = "INSERT INTO musteriler (ad_soyad, telefon, adres, username, password) 
            VALUES ('$ad_soyad', '$telefon', '$adres', '$username', '$password')";
    
    if ($conn->query($sql)) {
        header("Location: mlogin.php?durum=kayit_basarili");
        exit();
    } else {
        $error = "Kayıt sırasında bir hata oluştu.";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol - GLAZ Restoran</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <div class="login-box" style="width: 450px;">
        <h2>Müşteri Kayıt</h2>
        <p style="margin-bottom: 15px; color: #666;">Restoranımıza hoş geldiniz!</p>

        <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <form method="POST">
            <input type="text" name="ad_soyad" placeholder="Ad Soyad" required>
            <input type="text" name="telefon" placeholder="Telefon Numarası (05xx...)" required>
            
            <textarea name="adres" placeholder="Teslimat Adresi" required 
                      style="width:100%; padding:12px; margin:10px 0; border-radius:6px; border:1px solid #ccc; font-family:Arial; height:80px;"></textarea>
            
            <input type="text" name="username" placeholder="Kullanıcı Adı" required>
            <input type="password" name="password" placeholder="Şifre" required>
            
            <button type="submit">Kayıt İşlemini Tamamla</button>
        </form>
        
        <p style="margin-top:20px; font-size: 14px;">
            Zaten üye misiniz? <a href="mlogin.php" style="color: #ed6313; text-decoration: none; font-weight: bold;">Giriş Yapın</a>
        </p>
    </div>
</div>
</body>
</html>