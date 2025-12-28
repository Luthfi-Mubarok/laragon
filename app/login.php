<?php
include 'config/database.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $q = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    $u = mysqli_fetch_assoc($q);

    if($u && password_verify($pass, $u['password'])){
        $_SESSION['user'] = $u;
        header("Location: customer/dashboard.php");
    }
}
?>

<form method="POST">
Email: <input name="email"><br>
Password: <input type="password" name="password"><br>
<button name="login">Login</button>
</form>
