<?php
session_start();

/* =====================================================
   VIDEO STREAMING (RANGE SUPPORT)
===================================================== */
if (isset($_GET['stream'])) {

    $file = "C:/xampp/htdocs" . urldecode($_GET['stream']);

    if (strpos($file, '..') !== false || !file_exists($file)) {
        http_response_code(404);
        exit;
    }

    $size  = filesize($file);
    $start = 0;
    $end   = $size - 1;

    header("Content-Type: video/mp4");
    header("Accept-Ranges: bytes");

    if (isset($_SERVER['HTTP_RANGE'])) {
        preg_match('/bytes=(\d+)-(\d*)/', $_SERVER['HTTP_RANGE'], $m);
        $start = (int)$m[1];
        if ($m[2] !== '') $end = (int)$m[2];
        http_response_code(206);
        header("Content-Range: bytes $start-$end/$size");
    }

    header("Content-Length: " . ($end - $start + 1));

    $fp = fopen($file, 'rb');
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
$conn = new mysqli("localhost", "root", "", "stream");
if ($conn->connect_error) die("Database connection failed");

/* =====================================================
   ADMIN AUTH
===================================================== */
if (!isset($_SESSION['user']['id']) || $_SESSION['user']['role'] !== 'admin') {
    die("Access denied");
}

$admin_id = (int)$_SESSION['user']['id'];
$msg = "";

/* =====================================================
   ACTIONS
===================================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['approve'])) {
        $id = (int)$_POST['approve'];
        $stmt = $conn->prepare(
            "UPDATE videos SET status='approved', approved_by=?, denied_by=NULL WHERE id=?"
        );
        $stmt->bind_param("ii", $admin_id, $id);
        $stmt->execute();
        $msg = "✅ Video approved";
    }

    if (isset($_POST['deny'])) {
        $id = (int)$_POST['deny'];
        $stmt = $conn->prepare(
            "UPDATE videos SET status='denied', denied_by=?, approved_by=NULL WHERE id=?"
        );
        $stmt->bind_param("ii", $admin_id, $id);
        $stmt->execute();
        $msg = "❌ Video denied";
    }

    if (isset($_POST['delete'])) {
        $id = (int)$_POST['delete'];
        $row = $conn->query("SELECT file_url FROM videos WHERE id=$id")->fetch_assoc();
        if ($row && file_exists("C:/xampp/htdocs" . $row['file_url'])) {
            unlink("C:/xampp/htdocs" . $row['file_url']);
        }
        $conn->query("DELETE FROM videos WHERE id=$id");
        $msg = "🗑 Video deleted";
    }
}

/* =====================================================
   FETCH VIDEOS
===================================================== */
$videos = $conn->query("
    SELECT v.*, u.name AS uploader
    FROM videos v
    LEFT JOIN users u ON u.id = v.uploaded_by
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

/* LAYOUT */
.admin-layout{display:flex;min-height:100vh}

/* SIDEBAR */
.sidebar{
    width:240px;
    background:#0f172a;
    color:#e0f2fe;
    padding:25px 18px;
}
.sidebar h2{text-align:center;margin-bottom:30px}
.sidebar a{
    display:block;
    padding:12px 14px;
    margin-bottom:8px;
    color:#bae6fd;
    text-decoration:none;
    border-radius:8px;
    font-weight:bold
}
.sidebar a:hover,.sidebar a.active{
    background:#1e293b;
    color:#ffffff
}
.sidebar .logout{
    background:#b91c1c;
    color:#fff;
    margin-top:20px
}

/* MAIN */
.main{flex:1}

/* HEADER */
.header{
    background:#1e88e5;
    color:#e0f2fe;
    padding:16px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    font-size:18px;
    font-weight:bold
}

/* TOOLBAR */
.toolbar{
    background:#ffffff;
    padding:14px 30px;
    display:flex;
    gap:15px;
    border-bottom:1px solid #ddd
}
.toolbar input,.toolbar select{
    padding:8px 12px;
    border-radius:6px;
    border:1px solid #ccc;
    max-width:260px;
    width:100%
}
.toolbar input:focus,
.toolbar select:focus{
    border-color:#06b6d4;
    outline:none
}

/* CONTENT */
.container{padding:30px}
.msg{
    background:#e8f5e9;
    color:#065f46;
    padding:12px;
    border-radius:6px;
    margin-bottom:20px;
    border-left:4px solid #10b981
}

/* TABLE */
.table-card{
    background:#ffffff;
    border-radius:10px;
    overflow:hidden
}
table{width:100%;border-collapse:collapse}
th{
    background:#f5f7fa;
    color:#334155;
    padding:14px;
    text-align:center
}
td{
    padding:14px;
    text-align:center;
    color:#475569;
    border-bottom:1px solid #ddd
}

/* STATUS BADGES */
.badge{
    padding:5px 12px;
    border-radius:4px;
    font-size:12px;
    color:#fff
}
.pending{background:#f59e0b;color:#1f2937}
.approved{background:#10b981}
.denied{background:#f43f5e}

/* ACTIONS */
.actions{display:flex;gap:6px;justify-content:center;flex-wrap:wrap}
.actions button{
    border:none;
    padding:6px 10px;
    border-radius:4px;
    cursor:pointer;
    color:#fff;
    font-weight:bold
}
.view{background:#06b6d4}
.approve{background:#22c55e}
.deny{background:#ef4444}
.delete{background:#64748b}
.actions button:hover{opacity:.85}

/* PAGINATION */
.pagination{
    margin:20px 0;
    display:flex;
    justify-content:center;
    gap:6px
}
.pagination button{
    padding:8px 14px;
    border:none;
    border-radius:6px;
    background:#e0e0e0;
    cursor:pointer;
    font-weight:bold;
    color:#334155
}
.pagination button.active{
    background:#06b6d4;
    color:#fff
}

/* MODAL */
.modal{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.7);
    justify-content:center;
    align-items:center
}
.modal-box{
    background:#000;
    padding:10px;
    width:90%;
    max-width:900px
}
video{width:100%}
</style>
</head>

<body>

<div class="admin-layout">

    <aside class="sidebar">
        <h2>🎬 Admin</h2>
        <a class="active" href="#">Moderation</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="../login.php" class="logout">🚪 Logout</a>
    </aside>

    <div class="main">

        <div class="header">Video Moderation Panel</div>

        <div class="toolbar">
            <input type="text" id="search" placeholder="Search...">
            <select id="sort">
                <option value="">Sort by</option>
                <option value="title">Title</option>
                <option value="uploader">Uploader</option>
                <option value="status">Status</option>
            </select>
        </div>

        <div class="container">

            <?php if($msg): ?><div class="msg"><?= $msg ?></div><?php endif; ?>

            <div class="table-card">
                <table id="videoTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Uploader</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $i=1; while($v=$videos->fetch_assoc()): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($v['title']) ?></td>
                            <td><?= htmlspecialchars($v['uploader']) ?></td>
                            <td><span class="badge <?= $v['status'] ?>"><?= ucfirst($v['status']) ?></span></td>
                            <td class="actions">
                                <button class="view" onclick="openVideo('<?= $v['file_url'] ?>')">View</button>

                                <?php if($v['status']=='pending'): ?>
                                <form method="POST">
                                    <input type="hidden" name="approve" value="<?= $v['id'] ?>">
                                    <button class="approve">✔</button>
                                </form>
                                <form method="POST">
                                    <input type="hidden" name="deny" value="<?= $v['id'] ?>">
                                    <button class="deny">✖</button>
                                </form>
                                <?php endif; ?>

                                <form method="POST">
                                    <input type="hidden" name="delete" value="<?= $v['id'] ?>">
                                    <button class="delete">🗑</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div class="pagination" id="pagination"></div>

        </div>
    </div>
</div>

<div class="modal" id="modal" onclick="closeVideo()">
<div class="modal-box" onclick="event.stopPropagation()">
<video id="player" controls autoplay muted>
<source id="videoSource" type="video/mp4">
</video>
</div>
</div>

<script>
function openVideo(file){
    videoSource.src="approve.php?stream="+encodeURI(file);
    player.load();
    modal.style.display="flex";
}
function closeVideo(){ modal.style.display="none"; }

const table=document.getElementById("videoTable");
const rows=[...table.querySelectorAll("tbody tr")];

search.onkeyup=()=>{
    const v=search.value.toLowerCase();
    rows.forEach(r=>r.style.display=r.innerText.toLowerCase().includes(v)?"":"none");
};

sort.onchange=()=>{
    const i={title:1,uploader:2,status:3}[sort.value];
    if(!i) return;
    rows.sort((a,b)=>a.cells[i].innerText.localeCompare(b.cells[i].innerText));
    rows.forEach(r=>table.querySelector("tbody").appendChild(r));
};

const perPage=10;
const pages=Math.ceil(rows.length/perPage);
const pagination=document.getElementById("pagination");

function showPage(p){
    rows.forEach((r,i)=>{
        r.style.display=(i>=(p-1)*perPage && i<p*perPage)?"":"none";
    });
    [...pagination.children].forEach(b=>b.classList.remove("active"));
    pagination.children[p-1].classList.add("active");
}

for(let i=1;i<=pages;i++){
    const b=document.createElement("button");
    b.textContent=i;
    b.onclick=()=>showPage(i);
    pagination.appendChild(b);
}
if(pages) showPage(1);
</script>

</body>
</html>
