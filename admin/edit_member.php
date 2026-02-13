<?php
require "../includes/auth.php";
require "../config/db.php";

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM members WHERE id=?");
$stmt->execute([$id]);
$member = $stmt->fetch();

if(!$member){
    die("Member not found");
}

if($_POST){
    $stmt = $pdo->prepare("
        UPDATE members 
        SET name=?, phone=?, email=?, address=?, status=? 
        WHERE id=?
    ");
    $stmt->execute([
        $_POST['name'],
        $_POST['phone'],
        $_POST['email'],
        $_POST['address'],
        $_POST['status'],
        $id
    ]);

    header("Location: members.php");
    exit();
}
?>

<h2>Edit Member</h2>

<form method="POST">
    <input name="name" value="<?= htmlspecialchars($member['name']) ?>" required>
    <input name="phone" value="<?= htmlspecialchars($member['phone']) ?>" required>
    <input name="email" value="<?= htmlspecialchars($member['email']) ?>">
    <textarea name="address"><?= htmlspecialchars($member['address']) ?></textarea>

    <select name="status">
        <option <?= $member['status']=="Active"?"selected":"" ?>>Active</option>
        <option <?= $member['status']=="Expired"?"selected":"" ?>>Expired</option>
    </select>

    <button>Update</button>
</form>
