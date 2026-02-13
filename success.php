<?php
require "config/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$planId = $_POST['plan_id'];
$name   = $_POST['name'];
$phone  = $_POST['phone'];
$email  = $_POST['email'];
$address= $_POST['address'];

/* Get plan */
$stmt = $pdo->prepare("SELECT * FROM plans WHERE id=?");
$stmt->execute([$planId]);
$plan = $stmt->fetch();

if(!$plan){
    die("Invalid plan");
}

/* Prevent duplicate */
$check = $pdo->prepare("SELECT id FROM members WHERE phone=?");
$check->execute([$phone]);
if($check->rowCount()){
    die("Phone already registered.");
}

/* Calculate expiry */
$expiry = date("Y-m-d", strtotime("+{$plan['duration']} months"));

/* Insert member */
$stmt = $pdo->prepare("
INSERT INTO members
(name, phone, email, address, plan_id, join_date, expiry_date, status)
VALUES (?, ?, ?, ?, ?, CURDATE(), ?, 'Active')
");

$stmt->execute([
    $name,
    $phone,
    $email,
    $address,
    $planId,
    $expiry
]);

/* Get inserted ID */
$lastId = $pdo->lastInsertId();

/* Generate next member code */
$lastCode = $pdo->query("
    SELECT member_code FROM members 
    ORDER BY member_code DESC 
    LIMIT 1
")->fetchColumn();

if(!$lastCode){
    $memberCode = 1650;
}else{
    $memberCode = $lastCode + 1;
}

/* Update member code */
$pdo->prepare("UPDATE members SET member_code=? WHERE id=?")
    ->execute([$memberCode, $lastId]);

/* Save payment */
$pdo->prepare("
INSERT INTO payments (member_id, amount, payment_date)
VALUES (?, ?, CURDATE())
")->execute([
    $lastId,
    $plan['price']
]);

/* Redirect to receipt */
header("Location: receipt.php?id=".$lastId);
exit();
