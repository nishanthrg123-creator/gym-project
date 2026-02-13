<?php
require "../includes/auth.php";
require "../config/db.php";

$plans = $pdo->query("SELECT * FROM plans ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Plans</title>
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
        <h1>Plans</h1>
        <a href="add_plan.php" class="btn-add">+ Add Plan</a>
    </div>

    <table class="table">
        <tr>
            <th>Name</th>
            <th>Duration</th>
            <th>Price</th>
        </tr>

        <?php foreach($plans as $p): ?>
        <tr>
            <td><?= $p['plan_name'] ?></td>
            <td><?= $p['duration'] ?> Months</td>
            <td>₹<?= $p['price'] ?></td>
        </tr>
        <?php endforeach; ?>

    </table>

</div>

</body>
</html>
