<?php
session_start();

/* =====================================================
   VIDEO STREAMING (RANGE SUPPORT)
===================================================== */
if (isset($_GET['stream'])) {

    $stream = urldecode($_GET['stream']);
    $baseDir = realpath("C:/xampp/htdocs/haule/uploads/videos");
    $file = realpath("C:/xampp/htdocs/" . $stream);

    if (!$file || strpos($file, $baseDir) !== 0 || !file_exists($file)) {
        http_response_code(404);
        exit;
    }

    $size = filesize($file);
    $start = 0;
    $end = $size - 1;

    if (isset($_SERVER['HTTP_RANGE'])) {
        if (preg_match('/bytes=(\d+)-(\d*)/', $_SERVER['HTTP_RANGE'], $m)) {
            $start = (int)$m[1];
            if ($m[2] !== '') $end = (int)$m[2];
            header("HTTP/1.1 206 Partial Content");
            header("Content-Range: bytes $start-$end/$size");
        }
    }

    header("Content-Type: video/mp4");
    header("Content-Length: " . ($end - $start + 1));
    header("Accept-Ranges: bytes");
    header("Cache-Control: no-cache");

    if (ob_get_level()) ob_end_clean();

    $fp = fopen($file, "rb");
    fseek($fp, $start);
    while (!feof($fp) && ftell($fp) <= $end) {
        echo fread($fp, 8192);
        flush();
    }
    fclose($fp);
    exit;
}

/* =====================================================
   DATABASE
===================================================== */
$conn = new mysqli("localhost","root","","stream");
if ($conn->connect_error) die("DB Error");

/* =====================================================
   AUTH
===================================================== */
if (!isset($_SESSION['user']['id']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../index.php");
exit;

}

$admin_id = (int)$_SESSION['user']['id'];
$msg = "";

/* =====================================================
   ACTIONS
===================================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['approve'])) {
        $id = (int)$_POST['approve'];
        $stmt = $conn->prepare("UPDATE videos SET status='approved', approved_by=?, denied_by=NULL WHERE id=?");
        $stmt->bind_param("ii",$admin_id,$id);
        $stmt->execute();
        $msg = "✅ Video approved";
    }

    if (isset($_POST['deny'])) {
        $id = (int)$_POST['deny'];
        $stmt = $conn->prepare("UPDATE videos SET status='denied', denied_by=?, approved_by=NULL WHERE id=?");
        $stmt->bind_param("ii",$admin_id,$id);
        $stmt->execute();
        $msg = "❌ Video denied";
    }

    if (isset($_POST['delete'])) {
        $id = (int)$_POST['delete'];
        $row = $conn->query("SELECT file_url FROM videos WHERE id=$id")->fetch_assoc();
        if ($row) {
            $fp = realpath("C:/xampp/htdocs/".$row['file_url']);
            if ($fp && file_exists($fp)) unlink($fp);
        }
        $conn->query("DELETE FROM videos WHERE id=$id");
        $msg = "🗑 Video deleted";
    }
}

/* =====================================================
   FETCH
===================================================== */
$videos = $conn->query("
    SELECT v.*, u.name uploader
    FROM videos v
    LEFT JOIN users u ON u.id=v.uploaded_by
    ORDER BY v.id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin | Video Moderation</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
body{background:#f2f4f7}
.admin-layout{display:flex;min-height:100vh}
.sidebar{width:240px;background:#0f172a;color:#e0f2fe;padding:25px}
.sidebar a{display:block;padding:12px;margin-bottom:8px;color:#bae6fd;text-decoration:none;border-radius:8px;font-weight:bold}
.sidebar a.active,.sidebar a:hover{background:#1e293b;color:#fff}
.sidebar .logout{background:#b91c1c}
.main{flex:1}
.header{background:#1e88e5;color:#fff;padding:16px 30px;font-size:18px;font-weight:bold}
.container{padding:30px}
.msg{background:#e8f5e9;color:#065f46;padding:12px;border-radius:6px;margin-bottom:20px}

.toolbar{
    display:flex;
    justify-content:space-between;
    margin-bottom:15px;
    gap:10px
}
.toolbar input,.toolbar select{
    padding:8px 12px;
    border:1px solid #ccc;
    border-radius:6px;
    max-width:250px;
    width:100%
}

table{width:100%;background:#fff;border-collapse:collapse}
th,td{padding:14px;text-align:center;border-bottom:1px solid #ddd}
.badge{padding:5px 12px;border-radius:4px;color:#fff;font-size:12px}
.pending{background:#f59e0b}
.approved{background:#10b981}
.denied{background:#ef4444}
.actions{display:flex;gap:6px;justify-content:center;flex-wrap:wrap}
.actions button{border:none;padding:6px 10px;border-radius:4px;color:#fff;font-weight:bold;cursor:pointer}
.view{background:#06b6d4}
.approve{background:#22c55e}
.deny{background:#ef4444}
.delete{background:#64748b}

.pagination{margin-top:20px;display:flex;justify-content:center;gap:6px}
.pagination button{padding:8px 14px;border:none;border-radius:6px;background:#e0e0e0;font-weight:bold;cursor:pointer}
.pagination button.active{background:#06b6d4;color:#fff}

.modal{display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);justify-content:center;align-items:center}
.modal-box{width:900px;height:506px;background:#000}
video{width:100%;height:100%;object-fit:contain}
</style>
</head>
<body>

<div class="admin-layout">
<aside class="sidebar">
<a class="active">Moderation</a>
<a href="dashboard.php">Dashboard</a>
<a href="../index.php" class="logout">Logout</a>
</aside>

<div class="main">
<div class="header">Video Moderation Panel</div>
<div class="container">

<?php if($msg): ?><div class="msg"><?= $msg ?></div><?php endif; ?>

<div class="toolbar">
<input type="text" id="search" placeholder="Search videos...">
<select id="limit">
<option value="5">5</option>
<option value="10" selected>10</option>
<option value="25">25</option>
<option value="50">50</option>
<option value="100">100</option>
<option value="all">ALL</option>
</select>
</div>

<table id="videoTable">
<tr>
<th>#</th><th>Title</th><th>Uploader</th><th>Status</th><th>Actions</th>
</tr>

<?php $i=1; while($v=$videos->fetch_assoc()): ?>
<tr>
<td><?= $i++ ?></td>
<td><?= htmlspecialchars($v['title']) ?></td>
<td><?= htmlspecialchars($v['uploader']) ?></td>
<td><span class="badge <?= $v['status'] ?>"><?= ucfirst($v['status']) ?></span></td>
<td class="actions">
<button class="view" onclick="openVideo('<?= $v['file_url'] ?>')">View</button>
<form method="POST"><button class="approve" name="approve" value="<?= $v['id'] ?>">✔</button></form>
<form method="POST"><button class="deny" name="deny" value="<?= $v['id'] ?>">✖</button></form>
<form method="POST"><button class="delete" name="delete" value="<?= $v['id'] ?>">🗑</button></form>
</td>
</tr>
<?php endwhile; ?>
</table>

<div class="pagination" id="pagination"></div>

</div>
</div>
</div>

<div class="modal" id="modal" onclick="closeVideo()">
<div class="modal-box" onclick="event.stopPropagation()">
<video id="player" controls autoplay>
<source id="src" type="video/mp4">
</video>
</div>
</div>

<script>
const modal=document.getElementById("modal");
const player=document.getElementById("player");
const src=document.getElementById("src");
const search=document.getElementById("search");
const limit=document.getElementById("limit");
const rows=[...document.querySelectorAll("#videoTable tr")].slice(1);
const pagination=document.getElementById("pagination");
let perPage=10;
let filtered=[...rows];

function openVideo(f){
    src.src="approve.php?stream="+encodeURIComponent(f);
    player.load();
    modal.style.display="flex";
}
function closeVideo(){
    player.pause();
    modal.style.display="none";
}

function paginate(){
    pagination.innerHTML="";
    const pages=perPage==="all"?1:Math.ceil(filtered.length/perPage);
    filtered.forEach((r,i)=>{
        r.style.display=(perPage==="all"||i<perPage)?"":"none";
    });
    if(perPage==="all") return;

    for(let i=1;i<=pages;i++){
        const b=document.createElement("button");
        b.textContent=i;
        b.onclick=()=>{
            filtered.forEach((r,ix)=>{
                r.style.display=(ix>=(i-1)*perPage && ix<i*perPage)?"":"none";
            });
            [...pagination.children].forEach(x=>x.classList.remove("active"));
            b.classList.add("active");
        };
        pagination.appendChild(b);
    }
    if(pagination.firstChild) pagination.firstChild.classList.add("active");
}

search.onkeyup=()=>{
    const v=search.value.toLowerCase();
    filtered=rows.filter(r=>r.innerText.toLowerCase().includes(v));
    rows.forEach(r=>r.style.display="none");
    paginate();
};

limit.onchange=()=>{
    perPage=limit.value==="all"?"all":parseInt(limit.value);
    paginate();
};

paginate();
</script>

</body>
</html>
