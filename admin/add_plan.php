<?php
require "../includes/auth.php";
require "../config/db.php";

if($_POST){

    $stmt = $pdo->prepare("INSERT INTO plans (plan_name,duration,price)
                           VALUES (?,?,?)");

    $stmt->execute([
        $_POST['plan_name'],
        $_POST['duration'],
        $_POST['price']
    ]);

    header("Location: plans.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Add Plan</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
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
        <h1>Add Plan</h1>
        <a href="plans.php" class="btn-back">← Back</a>
    </div>

    <div class="form-card">
        <form method="POST" class="form-grid">

            <div class="form-group">
                <label>Plan Name</label>
                <input type="text" name="plan_name" required>
            </div>

            <div class="form-group">
                <label>Duration (Months)</label>
                <input type="number" name="duration" required>
            </div>

            <div class="form-group">
                <label>Price (₹)</label>
                <input type="number" name="price" required>
            </div>

            <div class="form-actions">
                <button type="submit">Add Plan</button>
            </div>

        </form>
    </div>

</div>

</body>
</html>
