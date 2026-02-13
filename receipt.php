<?php
require "config/db.php";

$id = $_GET['id'] ?? null;

if(!$id){
    die("Invalid receipt");
}


$stmt = $pdo->prepare("
SELECT m.*, p.plan_name, p.price 
FROM members m
JOIN plans p ON m.plan_id = p.id
WHERE m.id=?
");
$stmt->execute([$id]);
$member = $stmt->fetch();

if(!$member){
    die("Member not found");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Membership Receipt</title>
<style>
body{
    font-family:Poppins;
    background:#fff;
    padding:40px;
}
.receipt{
    max-width:600px;
    margin:auto;
    border:1px solid #ccc;
    padding:30px;
}
h2{
    text-align:center;
}
.info{
    margin:10px 0;
}
.print-btn{
    margin-top:20px;
    text-align:center;
}
button{
    padding:10px 20px;
    border:none;
    background:#e50914;
    color:#fff;
    border-radius:5px;
}
</style>
</head>
<body>

<div class="receipt">
    <h2>Welcare Fitness</h2>
    <hr>

    <div class="info"><strong>Member Name:</strong> <?= htmlspecialchars($member['name']) ?></div>
    <div class="info"><strong>Member ID:</strong> <?= htmlspecialchars($member['member_code']) ?></div>
    <div class="info"><strong>Plan:</strong> <?= htmlspecialchars($member['plan_name']) ?></div>
    <div class="info"><strong>Amount Paid:</strong> ₹<?= htmlspecialchars($member['price']) ?></div>
    <div class="info"><strong>Join Date:</strong> <?= htmlspecialchars($member['join_date']) ?></div>
    <div class="info"><strong>Expiry Date:</strong> <?= htmlspecialchars($member['expiry_date']) ?></div>

    <div class="print-btn">
        <button onclick="window.print()">Download / Print Receipt</button>
    </div>
</div>

</body>
</html>
