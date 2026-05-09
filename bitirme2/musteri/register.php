<?php
include(__DIR__ . "/config/db.php");

if ($_POST) {
    $ad_soyad = $_POST['ad_soyad'];
    $telefon = $_POST['telefon'];
    $adres = $_POST['adres'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Doğrudan kayıt işlemi
    $sql = "INSERT INTO musteriler (ad_soyad, telefon, adres, username, password) 
            VALUES ('$ad_soyad', '$telefon', '$adres', '$username', '$password')";
    
    if ($conn->query($sql)) {
        header("Location: customer_login.php?status=success");
    } else {
        $error = "Kayıt sırasında bir hata oluştu.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kayıt Ol - GLAZ Restoran</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <div class="login-box" style="width: 400px;">
        <h2>Müşteri Kayıt</h2>
        <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="ad_soyad" placeholder="Ad Soyad" required>
            <input type="text" name="telefon" placeholder="Telefon Numarası" required>
            <textarea name="adres" placeholder="Teslimat Adresi" required style="width:100%; padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ccc;"></textarea>
            <input type="text" name="username" placeholder="Kullanıcı Adı" required>
            <input type="password" name="password" placeholder="Şifre" required>
            <button type="submit">Kayıt Ol</button>
        </form>
        <p style="margin-top:15px;">Zaten hesabınız var mı? <a href="customer_login.php">Giriş Yap</a></p>
    </div>
</div>
</body>
</html>