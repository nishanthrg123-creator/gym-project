<?php
require "../includes/auth.php";
require "../config/db.php";

/* Auto expire members */
$pdo->query("UPDATE members SET status='Expired' WHERE expiry_date < CURDATE()");

/* Basic stats */
$total = $pdo->query("SELECT COUNT(*) FROM members")->fetchColumn();
$revenue = $pdo->query("SELECT SUM(amount) FROM payments")->fetchColumn();

/* New members today */
$newMembers = $pdo->query("
    SELECT COUNT(*) FROM members 
    WHERE join_date = CURDATE()
")->fetchColumn();
?>


<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

<div class="sidebar">
    <h2>Welcare Admin</h2>

    <a href="dashboard.php">Dashboard</a>

    <a href="members.php">
        Members
        <?php if($newMembers > 0): ?>
            <span class="badge-notify"><?= $newMembers ?></span>
        <?php endif; ?>
    </a>

    <a href="plans.php">Plans</a>
    <a href="payments.php">Payments</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <h1>Dashboard</h1>

    <div class="cards">
        <div class="card">
            <h3>Total Members</h3>
            <h2><?= $total ?></h2>
        </div>

        <div class="card">
            <h3>Total Revenue</h3>
            <h2>₹<?= $revenue ?: 0 ?></h2>
        </div>
    </div>
</div>

</body>
</html>
