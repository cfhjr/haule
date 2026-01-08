<?php
session_start();

/* ================= DATABASE ================= */
$conn = new mysqli("localhost", "root", "", "stream");
if ($conn->connect_error) {
    die("Database connection failed");
}

$msg = "";

/* ================= LOGIN ================= */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email    = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";

    $sql = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {
            $_SESSION["user"] = $user;

            if ($user["role"] === "admin") {
                header("Location: admin/dashboard.php");
            } elseif ($user["role"] === "user") {
                header("Location: user/dashboard.php");
            } else {
                header("Location: viewer/dashboard.php");
            }
            exit;
        } else {
            $msg = "❌ Invalid email or password";
        }
    } else {
        $msg = "❌ User not found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Login</title>

<style>
/* ===== GLOBAL ===== */
*{
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

/* ===== BACKGROUND ===== */
body{
    margin:0;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:
        radial-gradient(circle at 20% 20%, #42a5f5, transparent 40%),
        radial-gradient(circle at 80% 80%, #7e57c2, transparent 40%),
        linear-gradient(135deg, #0d47a1, #1a237e);
}

/* ===== CARD ===== */
.card{
    width:360px;
    padding:30px;
    background:rgba(255,255,255,.95);
    border-radius:12px;
    box-shadow:0 25px 60px rgba(0,0,0,.35);
    animation:fadeIn .6s ease;
}

/* ===== ANIMATION ===== */
@keyframes fadeIn{
    from{opacity:0;transform:translateY(15px)}
    to{opacity:1;transform:translateY(0)}
}

/* ===== TEXT ===== */
h2{
    text-align:center;
    margin-bottom:25px;
    color:#1a237e;
}

/* ===== INPUTS ===== */
input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border-radius:6px;
    border:1px solid #ccc;
    font-size:14px;
}

/* ===== BUTTON ===== */
button{
    width:100%;
    padding:12px;
    background:linear-gradient(135deg,#1e88e5,#3949ab);
    color:#fff;
    border:none;
    border-radius:6px;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}
button:hover{
    transform:translateY(-1px);
    box-shadow:0 6px 15px rgba(0,0,0,.25);
}

/* ===== MESSAGE ===== */
.msg{
    text-align:center;
    margin-top:12px;
    color:#d32f2f;
    font-size:14px;
}

/* ===== LINKS ===== */
p{
    text-align:center;
    margin-top:18px;
}
a{
    color:#1e88e5;
    font-weight:bold;
    text-decoration:none;
}
a:hover{
    text-decoration:underline;
}
</style>
</head>

<body>

<div class="card">
    <h2>🎬 Stream Login</h2>

    <form method="POST" autocomplete="off">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <?php if ($msg): ?>
        <div class="msg"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <p>
        Don’t have an account?
        <a href="register.php">Register</a>
    </p>
</div>

</body>
</html>
