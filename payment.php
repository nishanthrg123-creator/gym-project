<?php
require "config/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

if (!isset($_POST['plan_id'])) {
    header("Location: index.php");
    exit();
}

$planId = $_POST['plan_id'];
$name = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$address = $_POST['address'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM plans WHERE id=?");
$stmt->execute([$planId]);
$plan = $stmt->fetch();

if (!$plan) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Fake Payment</title>
<style>
body{
background:#000;
color:#fff;
font-family:Poppins;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}
.card{
background:#111;
padding:40px;
border-radius:20px;
text-align:center;
width:400px;
}
button{
width:100%;
padding:14px;
margin-top:20px;
border:none;
border-radius:30px;
background:#e50914;
color:#fff;
font-weight:600;
cursor:pointer;
}
</style>
</head>
<body>

<div class="card">
<h2>Fake Payment Gateway</h2>
<p><strong>Plan:</strong> <?= $plan['plan_name'] ?></p>
<p><strong>Amount:</strong> ₹<?= $plan['price'] ?></p>

<form action="success.php" method="POST">
<input type="hidden" name="plan_id" value="<?= $planId ?>">
<input type="hidden" name="name" value="<?= htmlspecialchars($name) ?>">
<input type="hidden" name="phone" value="<?= htmlspecialchars($phone) ?>">
<input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
<input type="hidden" name="address" value="<?= htmlspecialchars($address) ?>">

<button type="submit">Pay Now (Fake)</button>
</form>
</div>

</body>
</html>
