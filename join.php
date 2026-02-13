<?php
require "config/db.php";

if(!isset($_GET['plan'])){
    header("Location: index.php");
    exit();
}

$planId = $_GET['plan'];
$stmt = $pdo->prepare("SELECT * FROM plans WHERE id=?");
$stmt->execute([$planId]);
$plan = $stmt->fetch();

if(!$plan){
    header("Location: index.php");
    exit();
}

$error = "";

/* When form submitted */
if($_SERVER['REQUEST_METHOD'] == "POST"){

    $name   = $_POST['name'];
    $phone  = $_POST['phone'];
    $email  = $_POST['email'];
    $address= $_POST['address'];

    /* Check duplicate phone */
    $check = $pdo->prepare("SELECT id FROM members WHERE phone=?");
    $check->execute([$phone]);

    if($check->rowCount()){
        $error = "Phone number already registered!";
    } else {
        /* Safe redirect to payment */
        ?>
        <form id="autoForm" action="payment.php" method="POST">
            <input type="hidden" name="plan_id" value="<?= $planId ?>">
            <input type="hidden" name="name" value="<?= htmlspecialchars($name) ?>">
            <input type="hidden" name="phone" value="<?= htmlspecialchars($phone) ?>">
            <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
            <input type="hidden" name="address" value="<?= htmlspecialchars($address) ?>">
        </form>
        <script>
            document.getElementById("autoForm").submit();
        </script>
        <?php
        exit();
    }
}

?>


<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Join - <?= $plan['plan_name'] ?></title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<style>
    .join-card{
    animation:fadeIn 0.8s ease-in-out;
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(30px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.join-card input{
    transition:0.3s;
}

.join-card input:focus{
    transform:scale(1.03);
}

.join-container{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#000;
    padding:40px;
}

.join-card{
    background:#111;
    padding:40px;
    border-radius:20px;
    width:450px;
    box-shadow:0 20px 60px rgba(0,0,0,0.6);
}

.join-card h2{
    margin-bottom:20px;
}

.plan-info{
    background:#1a1a1a;
    padding:20px;
    border-radius:15px;
    margin-bottom:25px;
    text-align:center;
}

.plan-info h3{
    color:#e50914;
}

.join-card input,
.join-card textarea{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border-radius:10px;
    border:1px solid #222;
    background:#000;
    color:#fff;
}

.join-card input:focus,
.join-card textarea:focus{
    border:1px solid #e50914;
    outline:none;
}

.join-card button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:30px;
    background:linear-gradient(90deg,#e50914,#ff2d2d);
    color:#fff;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.join-card button:hover{
    transform:translateY(-3px);
    box-shadow:0 15px 35px rgba(229,9,20,0.6);
}
</style>
</head>

<body>

<div class="join-container">

    <div class="join-card">

        <h2>Complete Your Registration</h2>

        <div class="plan-info">
            <h3><?= $plan['plan_name'] ?></h3>
            <p>₹<?= $plan['price'] ?></p>
            <p><?= $plan['duration'] ?> Month<?= $plan['duration']>1?'s':'' ?> Access</p>
        </div>
<?php if($error): ?>
    <p style="color:#ff4d4d; margin-bottom:15px;">
        <?= $error ?>
    </p>
<?php endif; ?>

            <form method="POST" onsubmit="showLoader()">
            <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">

            <input type="text" name="name" placeholder="Full Name" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <input type="email" name="email" placeholder="Email">
            <textarea name="address" placeholder="Address"></textarea>

            <button type="submit">Proceed to Payment</button>
        </form>
<script>
function showLoader(){
    document.getElementById("loader").style.display="flex";
}
</script>

    </div>

</div>
<div id="loader" style="
display:none;
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.8);
color:#fff;
justify-content:center;
align-items:center;
font-size:22px;
z-index:9999;
">
Processing Payment...
</div>

</body>
</html>
