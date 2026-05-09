<?php
session_start();
include(__DIR__ . "/../config/db.php");

if ($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM admin WHERE username='$username' AND password='$password'");

    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        $_SESSION['admin_id'] = $admin['id'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Hatalı giriş!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Giriş</title>

    
    <link rel="stylesheet" href="../assets/style.css">

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    
    
</head>
<body>

<div class="container">
    <div class="login-box">
        <h2>
            <i class="fas fa-hamburger burger-icon"></i>
            GLAZ Restoran Sahibi Giriş
        </h2>

        <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Kullanıcı Adı" required>
            <input type="password" name="password" placeholder="Şifre" required>
            <button type="submit">Giriş Yap</button>
        </form>
    </div>
</div>

</body>
</html>