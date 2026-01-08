<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>YouStream – Home</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
    /* ===== ORIGINAL LOGO (ENLARGED) ===== */
.logo{
    display:flex;
    align-items:center;
    gap:18px;
    cursor:pointer;
}

.logo-mark{
    position:relative;
    width:64px;
    height:64px;
}

.logo-core{
    width:26px;
    height:26px;
    background:#e50914;
    border-radius:50%;
    position:absolute;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    box-shadow:0 0 28px rgba(229,9,20,0.9);
}

.wave{
    position:absolute;
    border:3px solid #e50914;
    border-radius:50%;
    opacity:0.6;
    animation:wave 2.5s infinite;
}

.wave.one{
    width:42px;
    height:42px;
    top:11px;
    left:11px;
}

.wave.two{
    width:58px;
    height:58px;
    top:3px;
    left:3px;
    animation-delay:0.5s;
}

.logo-text{
    font-size:36px;
    font-weight:900;
    letter-spacing:1px;
    background:linear-gradient(90deg,#fff,#e50914);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
}

body{
    background: radial-gradient(circle at top, #141414, #000);
    color:#fff;
    min-height:100vh;
}

/* ===== HEADER ===== */
header{
    padding:20px 60px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:rgba(0,0,0,0.4);
}

/* ===== ORIGINAL LOGO ===== */
.logo{
    display:flex;
    align-items:center;
    gap:14px;
    cursor:pointer;
}

.logo-mark{
    position:relative;
    width:44px;
    height:44px;
}

.logo-core{
    width:18px;
    height:18px;
    background:#e50914;
    border-radius:50%;
    position:absolute;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    box-shadow:0 0 20px rgba(229,9,20,0.8);
}

.wave{
    position:absolute;
    border:2px solid #e50914;
    border-radius:50%;
    opacity:0.6;
    animation:wave 2.5s infinite;
}

.wave.one{
    width:28px;
    height:28px;
    top:8px;
    left:8px;
}

.wave.two{
    width:38px;
    height:38px;
    top:3px;
    left:3px;
    animation-delay:0.5s;
}

@keyframes wave{
    0%{ opacity:0.7; transform:scale(0.9); }
    50%{ opacity:0.3; transform:scale(1.1); }
    100%{ opacity:0.7; transform:scale(0.9); }
}

.logo-text{
    font-size:28px;
    font-weight:900;
    letter-spacing:0.5px;
    background:linear-gradient(90deg,#fff,#e50914);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

/* ===== NAV ===== */
nav a{
    color:#fff;
    margin-left:25px;
    text-decoration:none;
    font-size:15px;
}

nav a:hover{
    color:#e50914;
}

/* ===== HERO ===== */
.hero{
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    padding:120px 20px;
}

.hero-content{
    max-width:800px;
}

.hero h1{
    font-size:48px;
    margin-bottom:20px;
}

.hero p{
    font-size:18px;
    color:#bbb;
    margin-bottom:40px;
    line-height:1.6;
}

/* ===== BUTTONS ===== */
.hero-buttons a{
    display:inline-block;
    padding:14px 32px;
    border-radius:30px;
    margin:10px;
    text-decoration:none;
    font-size:16px;
    transition:0.3s;
}

.btn-primary{
    background:#e50914;
    color:#fff;
}

.btn-primary:hover{
    background:#f6121d;
}

.btn-outline{
    border:2px solid #e50914;
    color:#e50914;
}

.btn-outline:hover{
    background:#e50914;
    color:#fff;
}

/* ===== FOOTER ===== */
footer{
    text-align:center;
    padding:25px;
    color:#666;
    font-size:14px;
}
</style>
</head>

<body>

<header>
    <div class="logo">
        <div class="logo-mark">
            <div class="logo-core"></div>
            <div class="wave one"></div>
            <div class="wave two"></div>
        </div>
        <div class="logo-text">CfH_Stream</div>
    </div>

    
</header>

<section class="hero">
    <div class="hero-content">
        <h1>Welcome to YouStream</h1>
        <p>
            A modern video streaming platform where creators upload and viewers enjoy content.
            Videos will appear here once uploads are approved.
        </p>

        <div class="hero-buttons">
            <a href="login.php" class="btn-primary">Get Started</a>
            <a href="register.php" class="btn-outline">Become a Creator</a>
        </div>
    </div>
</section>

<footer>
    © <?php echo date("Y"); ?> YouStream. All rights reserved.
</footer>

</body>
</html>
