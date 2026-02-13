<?php
require "config/db.php";
session_start();

if($_POST){
    $user=$_POST['username'];
    $pass=md5($_POST['password']);

    $stmt=$pdo->prepare("SELECT * FROM admins WHERE username=? AND password=?");
    $stmt->execute([$user,$pass]);

    if($stmt->rowCount()){
        $_SESSION['admin']=$user;
        header("Location: admin/dashboard.php");
        exit();
    } else {
        $error = "Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Login - Welcare Fitness</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/login.css">
</head>

<body>
<div class="brand">
    NEW WELCARE <span>FITNESS</span>
</div>

<div class="glow glow1"></div>
<div class="glow glow2"></div>

<div class="login-container">
    <h2>Admin Login</h2>

    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
