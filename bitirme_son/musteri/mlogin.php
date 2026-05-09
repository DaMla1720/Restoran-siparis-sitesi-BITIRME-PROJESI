<?php
session_start();
// Bir üst klasördeki config dizinine çıkıyoruz
include(__DIR__ . "/../config/db.php");

if ($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Senin istediğin doğrudan sorgu yapısı
    $result = $conn->query("SELECT * FROM musteriler WHERE username='$username' AND password='$password'");

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Oturum bilgilerini kaydediyoruz
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['ad_soyad'];
        
        // Giriş başarılıysa menü sayfasına (index.php) yönlendir
        header("Location: index.php");
        exit();
    } else {
        $error = "Hatalı kullanıcı adı veya şifre!";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Müşteri Girişi - GLAZ</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
    <div class="login-box">
        <h2>Müşteri Girişi</h2>
        <p style="margin-bottom: 20px; color: #666;">Lezzete ulaşmak için giriş yapın.</p>

        <?php if (isset($_GET['durum']) && $_GET['durum'] == 'kayit_basarili'): ?>
            <p style="color: green; margin-bottom: 15px;">Kayıt başarılı! Şimdi giriş yapabilirsiniz.</p>
        <?php endif; ?>

        <?php if (isset($error)) echo "<p style='color:red; margin-bottom: 15px;'>$error</p>"; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Kullanıcı Adı" required>
            <input type="password" name="password" placeholder="Şifre" required>
            <button type="submit">Giriş Yap</button>
        </form>

        <p style="margin-top:20px; font-size: 14px;">
            Hesabınız yok mu? <a href="register.php" style="color: #ed6313; text-decoration: none; font-weight: bold;">Hemen Kaydolun</a>
        </p>
    </div>
</div>

</body>
</html>