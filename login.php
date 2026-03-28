<?php
session_start();
include 'config/db.php';

$error = '';

if(isset($_POST['login'])){

    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$user'");
    $data = mysqli_fetch_assoc($query);

    if($data && password_verify($pass, $data['password'])){
        $_SESSION['status_login'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>    
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container" style="max-width:400px; text-align:center;">

    <h2 style="margin-bottom:25px;">Login Admin</h2>

    <?php if($error != '') { ?>
        <p style="color:#ff6b6b; margin-bottom:15px;"><?= $error; ?></p>
    <?php } ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login" style="width:100%;">Login</button>
    </form>

</div>

</body>
</html>