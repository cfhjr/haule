<?php
session_start();

/* ===== DATABASE ===== */
$conn = new mysqli("localhost","root","","stream");
if($conn->connect_error) die("DB Error");

/* ===== FETCH APPROVED VIDEOS ===== */
$videos = $conn->query("
    SELECT v.*, u.name 
    FROM videos v
    JOIN users u ON u.id = v.uploaded_by
    WHERE v.status='approved'
    ORDER BY v.created_at DESC
    LIMIT 12
");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>StreamFlow | Watch Videos</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Segoe UI,Arial}

/* ===== BODY ===== */
body{
    background:#0b0f1a;
    color:#fff;
}

/* ===== HEADER ===== */
header{
    position:fixed;
    top:0;
    width:100%;
    z-index:1000;
    background:rgba(11,15,26,.85);
    backdrop-filter:blur(10px);
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 50px;
}
.logo{
    font-size:28px;
    font-weight:800;
    color:#4fc3f7;
}
nav a{
    margin-left:22px;
    text-decoration:none;
    color:#fff;
    font-weight:600;
}
nav a:hover{color:#4fc3f7}

/* ===== HERO ===== */
.hero{
    height:85vh;
    background:
      linear-gradient(to right,#0b0f1a,rgba(0,0,0,.3)),
      url("https://images.unsplash.com/photo-1524985069026-dd778a71c7b4") center/cover;
    display:flex;
    align-items:center;
    padding:0 70px;
}
.hero-box{
    max-width:620px;
}
.hero-box h1{
    font-size:52px;
    margin-bottom:18px;
}
.hero-box p{
    font-size:18px;
    color:#c7d2fe;
}
.hero-actions{
    margin-top:30px;
}
.hero-actions a{
    padding:14px 34px;
    border-radius:30px;
    text-decoration:none;
    font-weight:bold;
    margin-right:15px;
}
.btn-primary{
    background:#4fc3f7;
    color:#000;
}
.btn-outline{
    border:2px solid #4fc3f7;
    color:#4fc3f7;
}
.btn-primary:hover{background:#29b6f6}
.btn-outline:hover{background:#4fc3f7;color:#000}

/* ===== CONTENT ===== */
section{
    padding:90px 50px 50px;
}
section h2{
    font-size:28px;
    margin-bottom:25px;
}

/* ===== GRID ===== */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
    gap:25px;
}

/* ===== VIDEO CARD ===== */
.card{
    background:#020617;
    border-radius:16px;
    overflow:hidden;
    transition:.35s;
    cursor:pointer;
}
.card:hover{
    transform:translateY(-6px);
    box-shadow:0 30px 45px rgba(0,0,0,.7);
}
.thumb{
    height:160px;
    background:linear-gradient(135deg,#000,#111);
    position:relative;
}
.thumb::after{
    content:"▶";
    position:absolute;
    inset:0;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:42px;
    color:white;
    opacity:.9;
}
.info{
    padding:14px;
}
.info h4{
    font-size:15px;
    margin-bottom:6px;
}
.info span{
    font-size:12px;
    color:#94a3b8;
}

/* ===== FOOTER ===== */
footer{
    margin-top:50px;
    padding:30px;
    text-align:center;
    background:#020617;
    color:#94a3b8;
}

/* ===== PLAYER MODAL ===== */
.modal{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.85);
    z-index:2000;
    justify-content:center;
    align-items:center;
}
.modal-box{
    width:85%;
    max-width:900px;
}
video{
    width:100%;
    border-radius:14px;
    background:#000;
}
.close{
    text-align:right;
    font-size:24px;
    cursor:pointer;
    margin-bottom:10px;
}

/* ===== MOBILE ===== */
@media(max-width:768px){
    header{padding:15px 25px}
    .hero{padding:0 30px}
    .hero-box h1{font-size:36px}
}
</style>
</head>

<body>

<header>
    <div class="logo">▶ StreamFlow</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </nav>
</header>

<!-- HERO -->
<div class="hero">
    <div class="hero-box">
        <h1>Stream Videos Without Limits</h1>
        <p>Discover trending content, follow creators, and enjoy seamless streaming anytime.</p>
        <div class="hero-actions">
            <a href="login.php" class="btn-primary">Watch Now</a>
            <a href="register.php" class="btn-outline">Become a Creator</a>
        </div>
    </div>
</div>

<!-- VIDEOS -->
<section>
<h2>🔥 Featured Videos</h2>

<div class="grid">
<?php if($videos && $videos->num_rows): ?>
<?php while($v=$videos->fetch_assoc()): ?>
<div class="card" onclick="playVideo('<?= $v['file_url'] ?>')">
    <div class="thumb"></div>
    <div class="info">
        <h4><?= htmlspecialchars($v['title']) ?></h4>
        <span>By <?= htmlspecialchars($v['name']) ?></span>
    </div>
</div>
<?php endwhile; ?>
<?php else: ?>
<p>No videos available</p>
<?php endif; ?>
</div>
</section>

<footer>
© <?= date("Y") ?> StreamFlow · Built for creators 🎥
</footer>

<!-- PLAYER -->
<div id="playerModal" class="modal">
<div class="modal-box">
<div class="close" onclick="closePlayer()">✖</div>
<video id="player" controls></video>
</div>
</div>

<script>
function playVideo(src){
    const p=document.getElementById("player");
    p.src=src;
    document.getElementById("playerModal").style.display="flex";
}
function closePlayer(){
    const p=document.getElementById("player");
    p.pause();
    document.getElementById("playerModal").style.display="none";
}
</script>

</body>
</html>
