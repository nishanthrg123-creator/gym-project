<?php
require "../includes/auth.php";
require "../config/db.php";

/* DELETE MEMBER */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    $stmt = $pdo->prepare("DELETE FROM members WHERE id=?");
    $stmt->execute([$id]);

    header("Location: members.php");
    exit();
}

/* SEARCH */
$search = $_GET['search'] ?? '';

if($search){
    $stmt = $pdo->prepare("
        SELECT * FROM members 
        WHERE name LIKE ? OR phone LIKE ?
        ORDER BY member_code DESC
    ");
    $stmt->execute(["%$search%","%$search%"]);
    $members = $stmt->fetchAll();
}else{
    $members = $pdo->query("
        SELECT * FROM members 
        ORDER BY member_code DESC
    ")->fetchAll();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Members</title>
<link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

<div class="admin-container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>Welcare Admin</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="members.php" class="active">Members</a>
        <a href="plans.php">Plans</a>
        <a href="payments.php">Payments</a>
        <a href="logout.php">Logout</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main">

        <div class="page-header">
            <h1>Members</h1>

            <form method="GET" class="search-form">
                <input type="text" 
                       name="search" 
                       placeholder="Search by name or phone"
                       value="<?= htmlspecialchars($search) ?>">
            </form>

            <a href="add_member.php" class="add-btn">
                + Add Member
            </a>
        </div>

        <table class="table">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php foreach($members as $m): ?>
            <tr>
                <td><?= htmlspecialchars($m['member_code']) ?></td>
                <td><?= htmlspecialchars($m['name']) ?></td>
                <td><?= htmlspecialchars($m['phone']) ?></td>

                <td>
                    <span class="status <?= strtolower($m['status']) ?>">
                        <?= htmlspecialchars($m['status']) ?>
                    </span>
                </td>

                <td>
                    <a href="edit_member.php?id=<?= $m['id'] ?>" 
                       class="edit-btn">
                       Edit
                    </a>

                    <a href="members.php?delete=<?= $m['id'] ?>" 
                       class="delete-btn"
                       onclick="return confirm('Are you sure to delete this member?')">
                       Delete
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>

        </table>

    </div>

</div>

</body>
</html>
