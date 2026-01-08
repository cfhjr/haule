<?php
session_start();

/* 🔒 Protect page */
if (!isset($_SESSION["user"])) {
    header("Location: ../login.php");
    exit;
}

$user = $_SESSION["user"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>YouStream – Viewer</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="../assets/js/app.js"></script>

<style>
*{margin:0;padding:0;box-sizing:border-box}

html,body{
    width:100%;
    height:100%;
}

body{
    font-family:"Inter",Arial,sans-serif;
    background:linear-gradient(135deg,#f8fafc,#eef2ff);
    display:flex;
    overflow:hidden;
}

/* ===== SIDEBAR ===== */
.sidebar{
    width:240px;
    background:#ffffff;
    border-right:1px solid #e5e7eb;
    padding:22px 18px;
    display:flex;
    flex-direction:column;
    gap:18px;
}
.brand{
    font-size:22px;
    font-weight:900;
    color:#2563eb;
    text-align:center;
}
.welcome{
    text-align:center;
    padding:14px;
    background:#f1f5ff;
    border-radius:12px;
}
.welcome small{font-size:12px;color:#6b7280}
.welcome b{display:block;color:#1e40af;font-weight:800}

.logout{
    margin-top:auto;
    background:#2563eb;
    color:#fff;
    border:none;
    padding:12px;
    border-radius:10px;
    cursor:pointer;
    font-weight:600;
}
.logout:hover{background:#1d4ed8}

/* ===== MAIN ===== */
.main{
    flex:1;
    min-height:100vh;
    display:flex;
    flex-direction:column;
    padding:12px;
    overflow:hidden;
}

/* ===== SCROLL BARS ===== */
.scroll-top,.scroll-bottom{
    background:linear-gradient(135deg,#2563eb,#60a5fa);
    color:#fff;
    padding:10px 0;
    border-radius:14px;
    overflow:hidden;
    font-weight:700;
}
.scroll-top{margin-bottom:10px}
.scroll-bottom{margin-top:10px}

.scroll-text{
    white-space:nowrap;
    display:inline-block;
    padding-left:100%;
    animation:scroll-x 18s linear infinite;
}
@keyframes scroll-x{
    from{transform:translateX(0)}
    to{transform:translateX(-100%)}
}

/* ===== VIDEO AREA ===== */
.video-wrap{
    position:relative;
    flex:1;
    padding:36px 52px;
    overflow:hidden;
}

/* LEFT & RIGHT SCROLL */
.scroll-left,.scroll-right{
    position:absolute;
    top:0;
    bottom:0;
    width:34px;
    background:linear-gradient(180deg,#2563eb,#60a5fa);
    border-radius:14px;
    color:#fff;
    font-weight:700;
    display:flex;
    justify-content:center;
    overflow:hidden;
}
.scroll-left{left:0}
.scroll-right{right:0}

.scroll-vertical{
    writing-mode:vertical-rl;
    text-orientation:mixed;
    white-space:nowrap;
    animation:scroll-y 14s linear infinite;
}
@keyframes scroll-y{
    from{transform:translateY(100%)}
    to{transform:translateY(-100%)}
}

/* ===== GRID ===== */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
    gap:24px;
    height:100%;
}

/* ===== CARD ===== */
.card{
    background:#ffffff;
    border-radius:16px;
    padding:12px;
    cursor:pointer;
    box-shadow:0 12px 30px rgba(0,0,0,.08);
    transition:.25s;
}
.card:hover{
    transform:translateY(-6px);
    box-shadow:0 20px 45px rgba(0,0,0,.12);
}
.thumb{
    height:150px;
    border-radius:12px;
    background:linear-gradient(135deg,#1e40af,#60a5fa);
    position:relative;
}
.thumb::after{
    content:"▶";
    position:absolute;
    inset:0;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:44px;
    color:#fff;
}
.title{margin-top:10px;font-weight:700}
.desc{font-size:13px;color:#6b7280}

/* ===== EMPTY ===== */
#empty{text-align:center;margin-top:40px;color:#6b7280}

/* ===== PAGINATION ===== */
.pagination{
    margin-top:12px;
    display:flex;
    justify-content:center;
    gap:10px;
    flex-wrap:wrap;
}
.pagination button{
    padding:8px 14px;
    border:none;
    border-radius:10px;
    background:#e5e7eb;
    font-weight:600;
    cursor:pointer;
}
.pagination button.active{
    background:#2563eb;
    color:#fff;
}

/* ===== MODAL ===== */
.modal{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(15,23,42,.9);
    z-index:999;
    align-items:center;
    justify-content:center;
}
.modal-box{
    background:#fff;
    max-width:960px;
    width:96%;
    border-radius:18px;
    padding:20px;
    position:relative;
}
.close{
    position:absolute;
    top:12px;
    right:16px;
    cursor:pointer;
    font-size:22px;
}
video{
    width:100%;
    aspect-ratio:16/9;
    background:#000;
    border-radius:14px;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="brand">▶ YouStream</div>
    <div class="welcome">
        <small>Welcome</small>
        <b><?= htmlspecialchars($user["name"]) ?></b>
    </div>
    <form method="POST" action="../index.php">
        <button class="logout">Logout</button>
    </form>
</aside>

<!-- MAIN -->
<main class="main">

    <div class="scroll-top">
        <div class="scroll-text">
            🎬 Trending • HD Streaming • Click Any Video • YouStream 🚀
        </div>
    </div>

    <div class="video-wrap">

        <div class="scroll-left">
            <div class="scroll-vertical">NEW • HOT • LIVE •</div>
        </div>

        <div class="scroll-right">
            <div class="scroll-vertical">WATCH • ENJOY • SHARE •</div>
        </div>

        <div id="videos" class="grid"></div>
        <p id="empty" style="display:none;">No videos available</p>
    </div>

    <div class="scroll-bottom">
        <div class="scroll-text">
            📢 New uploads daily • Smooth playback • Enjoy 💙
        </div>
    </div>

    <div id="pagination" class="pagination"></div>
</main>

<!-- MODAL -->
<div id="modal" class="modal">
    <div class="modal-box">
        <span class="close" onclick="closeModal()">✖</span>
        <video id="player" controls>
            <source id="playerSrc" src="" type="video/mp4">
        </video>
        <h3 id="mTitle"></h3>
        <p id="mDesc"></p>
    </div>
</div>

<script>
const videosDiv=document.getElementById("videos");
const emptyMsg=document.getElementById("empty");
const paginationDiv=document.getElementById("pagination");

const modal=document.getElementById("modal");
const player=document.getElementById("player");
const playerSrc=document.getElementById("playerSrc");
const mTitle=document.getElementById("mTitle");
const mDesc=document.getElementById("mDesc");

const perPage=15;
let currentPage=1;
let allVideos=[];

api("../api/videos.php").then(data=>{
    if(!data||data.length===0){
        emptyMsg.style.display="block";
        return;
    }
    allVideos=data;
    renderPage(1);
    renderPagination();
});

function renderPage(page){
    currentPage=page;
    videosDiv.innerHTML="";
    const start=(page-1)*perPage;
    const end=start+perPage;

    allVideos.slice(start,end).forEach(v=>{
        videosDiv.innerHTML+=`
        <div class="card" onclick="openModal(
            '${esc(v.title)}',
            '${v.file_url}',
            '${esc(v.description||"")}'
        )">
            <div class="thumb"></div>
            <div class="title">${esc(v.title)}</div>
            <div class="desc">${esc(v.description||"No description")}</div>
        </div>`;
    });
}

function renderPagination(){
    paginationDiv.innerHTML="";
    const pages=Math.ceil(allVideos.length/perPage);
    for(let i=1;i<=pages;i++){
        const btn=document.createElement("button");
        btn.innerText=i;
        if(i===currentPage) btn.classList.add("active");
        btn.onclick=()=>{renderPage(i);renderPagination()};
        paginationDiv.appendChild(btn);
    }
}

function openModal(title,url,desc){
    mTitle.innerText=title;
    mDesc.innerText=desc;
    playerSrc.src=url;
    player.load();
    modal.style.display="flex";
}
function closeModal(){
    player.pause();
    playerSrc.src="";
    modal.style.display="none";
}
window.onclick=e=>{if(e.target===modal)closeModal()}

function esc(t){
    return t.replace(/[&<>"']/g,m=>({
        '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
    }[m]));
}
</script>

</body>
</html>
