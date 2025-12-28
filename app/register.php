<?php
include 'config/database.php';

if(isset($_POST['register'])){
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn,"INSERT INTO users (name,email,password)
    VALUES ('$name','$email','$pass')");

    header("Location: login.php");
}
?>

<form method="POST">
Nama: <input name="name"><br>
Email: <input name="email"><br>
Password: <input type="password" name="password"><br>
<button name="register">Register</button>
</form>
