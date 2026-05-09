<?php
include("../config/db.php");

if ($_POST) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, phone, address, password)
            VALUES ('$name','$phone','$address','$password')";

    $conn->query($sql);
    echo "Kayıt başarılı!";
}
?>