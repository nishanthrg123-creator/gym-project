<?php
require "../includes/auth.php";
require "../config/db.php";

$payments = $pdo->query("
    SELECT p.*, m.name, m.member_code 
    FROM payments p
    JOIN members m ON p.member_id = m.id
    ORDER BY p.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Payments</title>
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="sidebar">
    <h2>Welcare Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="members.php">Members</a>
    <a href="plans.php">Plans</a>
    <a href="payments.php">Payments</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">

    <div class="page-header">
        <h1>Payment Details</h1>
    </div>

    <table class="table">
        <tr>
            <th>Member ID</th>
            <th>Name</th>
            <th>Amount</th>
            <th>Date</th>
        </tr>

        <?php foreach($payments as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['member_code']) ?></td>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td>₹<?= htmlspecialchars($p['amount']) ?></td>
            <td><?= htmlspecialchars($p['payment_date']) ?></td>
        </tr>
        <?php endforeach; ?>

    </table>

</div>

</body>
</html>
