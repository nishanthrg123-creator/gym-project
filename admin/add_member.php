<?php
require "../includes/auth.php";
require "../config/db.php";

if($_POST){

    $plan = $_POST['plan_id'];
    $duration = $pdo->query("SELECT duration FROM plans WHERE id=$plan")->fetchColumn();
    $expiry = date("Y-m-d", strtotime("+$duration months"));

    $stmt = $pdo->prepare("INSERT INTO members
    (name,phone,email,address,plan_id,join_date,expiry_date)
    VALUES(?,?,?,?,?,CURDATE(),?)");

    $stmt->execute([
        $_POST['name'],
        $_POST['phone'],
        $_POST['email'],
        $_POST['address'],
        $plan,
        $expiry
    ]);

    $lastId = $pdo->lastInsertId();
    $memberCode = 1649 + $lastId;

    $pdo->prepare("UPDATE members SET member_code=? WHERE id=?")
        ->execute([$memberCode, $lastId]);

    header("Location: members.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Add Member</title>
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
        <h1>Add New Member</h1>
        <a href="members.php" class="btn-back">← Back</a>
    </div>

    <div class="form-card">
        <form method="POST" class="form-grid">

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email">
            </div>

            <div class="form-group">
                <label>Address</label>
                <textarea name="address"></textarea>
            </div>

            <div class="form-group">
                <label>Membership Plan</label>
                <select name="plan_id" required>
                    <?php
                    $plans=$pdo->query("SELECT * FROM plans");
                    foreach($plans as $p){
                        echo "<option value='{$p['id']}'>{$p['plan_name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit">Add Member</button>
            </div>

        </form>
    </div>

</div>

</body>
</html>
