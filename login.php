<?php
/* ================= SESSION ================= */
session_start();

/* ================= DATABASE ================= */
$conn = new mysqli("localhost", "root", "", "stream");
if ($conn->connect_error) {
    die("Database connection failed");
}

$msg = "";

/* ================= LOGIN HANDLER ================= */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            $_SESSION["user"] = [
                "id"   => $user["id"],
                "name" => $user["name"],
                "role" => $user["role"]
            ];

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
        $msg = "❌ Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>StreamX | Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* ========== RESET ========== */
*{
    margin:0;
    padding:0;
    box-sizing:border-box
}

/* ========== BODY & BACKGROUND ========== */
body{
    min-height:100vh;
    font-family:Arial, Helvetica, sans-serif;
    background:
        linear-gradient(to right, rgba(0,0,0,.85), rgba(0,0,0,.3)),
        url("https://images.unsplash.com/photo-1497032205916-ac775f0649ae");
    background-size:cover;
    background-position:center;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff
}

/* ========== LOGIN CARD ========== */
.login-card{
    width:360px;
    background:rgba(15,15,26,.85);
    backdrop-filter:blur(10px);
    padding:30px;
    border-radius:12px;
    box-shadow:0 20px 40px rgba(0,0,0,.6)
}

/* ========== HEADER ========== */
.login-card h2{
    text-align:center;
    margin-bottom:20px;
    font-size:26px;
    color:#ff3d00
}
.login-card p{
    text-align:center;
    font-size:14px;
    color:#bbb;
    margin-bottom:20px
}

/* ========== FORM ========== */
.login-card input{
    width:100%;
    padding:12px;
    margin-bottom:14px;
    border-radius:6px;
    border:none;
    outline:none;
    background:#1b1b2f;
    color:#fff
}
.login-card input::placeholder{
    color:#aaa
}

/* ========== BUTTON ========== */
.login-card button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:6px;
    background:#ff3d00;
    color:#fff;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:.3s
}
.login-card button:hover{
    background:#e63600
}

/* ========== MESSAGE ========== */
.msg{
    margin-top:12px;
    text-align:center;
    color:#ff6b6b;
    font-size:14px
}

/* ========== FOOTER LINKS ========== */
.login-footer{
    margin-top:18px;
    text-align:center;
    font-size:14px
}
.login-footer a{
    color:#ff3d00;
    text-decoration:none;
    font-weight:bold
}
.login-footer a:hover{
    text-decoration:underline
}

/* ========== RESPONSIVE ========== */
@media(max-width:420px){
    .login-card{
        width:90%
    }
}
</style>
</head>

<body>

<div class="login-card">
    <h2>🎬 StreamX</h2>
    <p>Login to continue streaming</p>

    <form method="POST">
        <input type="email" name="email" placeholder="Email address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <?php if($msg): ?>
        <div class="msg"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="login-footer">
        Don’t have an account?
        <a href="register.php">Register</a>
    </div>
</div>

</body>
</html>
