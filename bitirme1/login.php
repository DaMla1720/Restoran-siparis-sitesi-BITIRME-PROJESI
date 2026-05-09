<?php
session_start();
include("../config/db.php");

if ($_POST) {
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE phone='$phone'");
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        header("Location: ../user/index.php");
    } else {
        echo "Hatalı giriş!";
    }
}
?>