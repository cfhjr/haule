<?php
session_start();

/* ================= DATABASE ================= */
$conn = new mysqli("localhost","root","","stream");
if($conn->connect_error) die("Database connection failed");

if(!isset($_SESSION['user'])) die("Login required");

$user    = $_SESSION['user'];
$user_id = (int)$user['id'];

$uploadSuccess  = false;
$passwordPopup  = false;
$profileMsg     = "";

/* ================= PAGINATION ================= */
$limit  = 8;
$page   = isset($_GET['page']) && is_numeric($_GET['page']) ? max(1,(int)$_GET['page']) : 1;
$offset = ($page-1)*$limit;

$totalRow = $conn->query(
    "SELECT COUNT(*) t FROM videos WHERE uploaded_by = $user_id"
)->fetch_assoc();

$total  = (int)$totalRow['t'];
$pages  = max(1, ceil($total/$limit));

/* ================= UPLOAD ================= */
if(isset($_POST['upload_video'])){
    $title = trim($_POST['title']);
    $desc  = trim($_POST['description']);
    $file  = $_FILES['video'];

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if(in_array($ext, ['mp4','webm','ogg'])){

        if(!is_dir("haule/uploads/videos")){
            mkdir("haule/uploads/videos", 0777, true);
        }

        $filename = uniqid().".".$ext;
        $dbPath   = "haule/uploads/videos/".$filename;

        move_uploaded_file(
            $file['tmp_name'],
            $_SERVER['DOCUMENT_ROOT']."/".$dbPath
        );

        $stmt = $conn->prepare(
            "INSERT INTO videos
             (title, description, file_url, status, uploaded_by, created_at)
             VALUES (?,?,?,'approved',?,NOW())"
        );
        $stmt->bind_param("sssi", $title, $desc, $dbPath, $user_id);
        $stmt->execute();

        $uploadSuccess = true;
    }
}

/* ================= PROFILE PASSWORD ================= */
if(isset($_POST['change_password'])){
    $current = $_POST['current_password'];
    $new     = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if($new !== $confirm){
        $profileMsg = "❌ Passwords do not match";
    }else{
        $row = $conn->query(
            "SELECT password FROM users WHERE id = $user_id"
        )->fetch_assoc();

        if(password_verify($current, $row['password'])){
            $hash = password_hash($new, PASSWORD_DEFAULT);
            $conn->query(
                "UPDATE users SET password='$hash' WHERE id=$user_id"
            );
            $passwordPopup = true;
        }else{
            $profileMsg = "❌ Current password incorrect";
        }
    }
}

/* ================= VIDEOS (ONLY USER VIDEOS) ================= */
$videos = $conn->query(
"SELECT v.*, u.name
 FROM videos v
 JOIN users u ON u.id = v.uploaded_by
 WHERE v.uploaded_by = $user_id
 ORDER BY v.created_at DESC
 LIMIT $limit OFFSET $offset"
);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>

<style>
*{box-sizing:border-box}
body{margin:0;font-family:Segoe UI,Arial;background:#f1f5f9}
header{
    background:linear-gradient(90deg,darkcyan,#0f766e);
    color:#fff;
    padding:20px 32px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.layout{display:flex;min-height:calc(100vh - 80px)}
.sidebar{
    width:260px;
    background:darkcyan;
    padding:30px;
}
.sidebar a{
    display:block;
    color:#eaffff;
    padding:14px 18px;
    margin-bottom:14px;
    border-radius:14px;
    text-decoration:none;
    font-weight:700;
}
.sidebar a:hover{background:#006666}
.main{flex:1;padding:30px}
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
    gap:26px;
}
.card{
    background:#fff;
    border-radius:22px;
    box-shadow:0 14px 30px rgba(0,0,0,.15);
    cursor:pointer;
    overflow:hidden;
}
.thumb{
    height:160px;
    background:linear-gradient(135deg,darkcyan,#0f766e);
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
    font-size:44px;
}
.info{padding:18px}
.pagination{text-align:center;margin-top:30px}
.pagination a{
    padding:10px 16px;
    background:darkcyan;
    color:#fff;
    border-radius:12px;
    text-decoration:none;
    margin:0 4px;
}
.modal{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.75);
    justify-content:center;
    align-items:center;
    z-index:999;
}
.box{
    background:#fff;
    padding:26px;
    border-radius:22px;
    width:480px;
}
.close{float:right;cursor:pointer;font-weight:900}
input,textarea,button{
    width:100%;
    margin-top:12px;
    padding:12px;
    border-radius:12px;
    border:1px solid #ccc;
}
button{
    background:darkcyan;
    color:#fff;
    font-weight:800;
    border:none;
}
.success{text-align:center;font-weight:800;color:#16a34a}
.error{text-align:center;font-weight:800;color:#dc2626}
</style>
</head>

<body>

<header>
    <div>👋 Welcome, <?= htmlspecialchars($user['name']) ?></div>
    <div>User Dashboard</div>
</header>

<div class="layout">

<aside class="sidebar">
    <a href="#">📹 My Videos</a>
    <a href="#" onclick="openModal('uploadModal')">⬆ Upload Video</a>
    <a href="#" onclick="openModal('profileModal')">👤 Profile</a>
    <a href="../index.php">🚪 Logout</a>
</aside>

<main class="main">

<div class="grid">
<?php while($v = $videos->fetch_assoc()): ?>
<div class="card" onclick="playVideo('/<?= $v['file_url'] ?>')">
    <div class="thumb">▶</div>
    <div class="info">
        <b><?= htmlspecialchars($v['title']) ?></b><br>
        <small>By <?= htmlspecialchars($v['name']) ?></small>
    </div>
</div>
<?php endwhile; ?>
</div>

<div class="pagination">
<?php for($i=1;$i<=$pages;$i++): ?>
<a href="?page=<?= $i ?>"><?= $i ?></a>
<?php endfor; ?>
</div>

</main>
</div>

<!-- PLAYER -->
<div id="playerModal" class="modal">
<div class="box">
<span class="close" onclick="closeModal('playerModal')">✖</span>
<video id="player" controls style="width:100%"></video>
</div>
</div>

<!-- UPLOAD -->
<div id="uploadModal" class="modal">
<div class="box">
<span class="close" onclick="closeModal('uploadModal')">✖</span>
<form method="POST" enctype="multipart/form-data">
<input name="title" placeholder="Title" required>
<textarea name="description"></textarea>
<input type="file" name="video" accept="video/*" required onchange="previewVideo(this)">
<video id="uploadPreview" controls style="width:50%;margin-top:12px;display:none"></video>
<button name="upload_video">Upload</button>
</form>
</div>
</div>

<!-- PROFILE -->
<div id="profileModal" class="modal">
<div class="box">
<span class="close" onclick="closeModal('profileModal')">✖</span>
<form method="POST">
<input type="password" name="current_password" placeholder="Current password" required>
<input type="password" name="new_password" placeholder="New password" required>
<input type="password" name="confirm_password" placeholder="Confirm new password" required>
<button name="change_password">Change Password</button>
</form>
<?php if($profileMsg): ?>
<div class="error"><?= $profileMsg ?></div>
<?php endif; ?>
</div>
</div>

<?php if($uploadSuccess): ?>
<div class="modal" style="display:flex">
<div class="box">
<div class="success">✅ Video uploaded successfully</div>
<button onclick="this.parentElement.parentElement.style.display='none'">OK</button>
</div>
</div>
<?php endif; ?>

<?php if($passwordPopup): ?>
<div class="modal" style="display:flex">
<div class="box">
<div class="success">✅ Password updated successfully</div>
<button onclick="this.parentElement.parentElement.style.display='none'">OK</button>
</div>
</div>
<?php endif; ?>

<script>
function openModal(id){
    document.getElementById(id).style.display="flex";
}
function closeModal(id){
    document.getElementById(id).style.display="none";
    if(id==="playerModal"){
        const p=document.getElementById("player");
        p.pause(); p.src="";
    }
}
function playVideo(src){
    const p=document.getElementById("player");
    p.src = src;
    p.load();
    openModal("playerModal");
}
function previewVideo(input){
    const file = input.files[0];
    if(file){
        const url = URL.createObjectURL(file);
        const v = document.getElementById("uploadPreview");
        v.src = url;
        v.style.display = "block";
        v.load();
    }
}
</script>

</body>
</html>
