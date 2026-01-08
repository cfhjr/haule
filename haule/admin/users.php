<?php
session_start();

/* ================= DATABASE ================= */
$conn = new mysqli("localhost", "root", "", "stream");
if ($conn->connect_error) die("Database connection failed");

/* ================= ADMIN ACCESS ================= */
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Access denied");
}

$popupMessage = "";

/* ================= ADD USER ================= */
if (isset($_POST['add_user'])) {
    $stmt = $conn->prepare(
        "INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)"
    );
    $stmt->bind_param(
        "ssss",
        $_POST['name'],
        $_POST['email'],
        password_hash($_POST['password'], PASSWORD_DEFAULT),
        $_POST['role']
    );
    $stmt->execute();
    $popupMessage = "✅ User added successfully";
}

/* ================= UPDATE USER ================= */
if (isset($_POST['edit_user'])) {
    $stmt = $conn->prepare(
        "UPDATE users SET name=?, email=?, role=? WHERE id=?"
    );
    $stmt->bind_param(
        "sssi",
        $_POST['edit_name'],
        $_POST['edit_email'],
        $_POST['edit_role'],
        $_POST['edit_id']
    );
    $stmt->execute();
    $popupMessage = "✏️ User updated successfully";
}

/* ================= DELETE USER ================= */
if (isset($_POST['delete_user'])) {
    if ((int)$_POST['user_id'] === (int)$_SESSION['user']['id']) {
        $popupMessage = "❌ You cannot delete your own account";
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
        $stmt->bind_param("i", $_POST['user_id']);
        $stmt->execute();
        $popupMessage = "🗑 User deleted successfully";
    }
}

/* ================= LIMIT ================= */
$limitOptions = [5,10,25,50,100];
$limit = $_GET['limit'] ?? 10;
if ($limit !== 'all' && !in_array((int)$limit,$limitOptions)) $limit = 10;

/* ================= PAGINATION ================= */
$page = max(1,(int)($_GET['page'] ?? 1));
$offset = ($limit==='all') ? 0 : ($page-1)*$limit;

$total = $conn->query("SELECT COUNT(*) t FROM users")->fetch_assoc()['t'];
$totalPages = ($limit==='all') ? 1 : ceil($total/$limit);

/* ================= FETCH USERS ================= */
$sql="SELECT * FROM users ORDER BY id DESC";
if($limit!=='all') $sql.=" LIMIT $offset,$limit";
$users=$conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin | User Management</title>

<style>
*{box-sizing:border-box;margin:0;padding:0;font-family:Inter,Arial}
body{background:#f1f3f8}

/* ===== LAYOUT ===== */
.layout{display:grid;grid-template-columns:240px 1fr;min-height:100vh}

/* ===== SIDEBAR ===== */
.sidebar{
    background:#0f172a;
    color:#e5e7eb;
    padding:24px 18px
}
.sidebar h2{
    text-align:center;
    margin-bottom:30px;
    font-size:18px;
    letter-spacing:1px
}
.sidebar a{
    display:block;
    padding:12px 14px;
    margin-bottom:8px;
    color:#c7d2fe;
    text-decoration:none;
    border-radius:10px;
    transition:.25s
}
.sidebar a:hover,
.sidebar a.active{
    background:#1e293b;
    color:#fff
}
.sidebar .logout{
    background:#7f1d1d;
    margin-top:20px;
    text-align:center
}

/* ===== MAIN ===== */
.main{display:flex;flex-direction:column}

/* ===== HEADER ===== */
.header{
    background:#1e88e5;
    color:#fff;
    padding:18px 30px;
    font-size:20px;
    font-weight:600
}

/* ===== TOOLBAR ===== */
.toolbar{
    background:#fff;
    padding:16px 30px;
    display:grid;
    grid-template-columns:1fr 1fr 1fr;
    gap:15px;
    border-bottom:1px solid #e5e7eb
}
.toolbar input,
.toolbar select{
    width:100%;
    padding:10px 12px;
    border-radius:8px;
    border:1px solid #cbd5f5
}
.toolbar .right{text-align:right}
.toolbar button,
.toolbar a{
    padding:10px 14px;
    border-radius:8px;
    border:none;
    color:#fff;
    cursor:pointer;
    text-decoration:none;
    font-weight:600
}
.add{background:#2563eb}
.back{background:#475569}

/* ===== CONTENT ===== */
.container{padding:30px}

/* MESSAGE */
.msg{
    background:#ecfdf5;
    color:#065f46;
    padding:14px;
    border-radius:10px;
    margin-bottom:20px;
    border-left:4px solid #10b981
}

/* ===== CARD ===== */
.card{
    background:#fff;
    border-radius:14px;
    box-shadow:0 10px 25px rgba(0,0,0,.05);
    padding:10px
}

/* ===== TABLE ===== */
table{width:100%;border-collapse:collapse}
th,td{padding:14px;text-align:left}
th{
    background:#f8fafc;
    color:#475569;
    font-size:14px;
    border-bottom:1px solid #e5e7eb
}
td{
    border-bottom:1px solid #f1f5f9;
    color:#334155
}

/* ===== ROLE BADGES ===== */
.badge{
    padding:6px 12px;
    border-radius:999px;
    font-size:12px;
    font-weight:600;
    color:#fff
}
.admin{background:#7c3aed}
.user{background:#64748b}

/* ===== ACTION BUTTONS ===== */
.edit{
    background:#f59e0b;
    border:none;
    padding:8px 12px;
    border-radius:6px;
    color:#fff;
    cursor:pointer
}
.delete{
    background:#ef4444;
    border:none;
    padding:8px 12px;
    border-radius:6px;
    color:#fff;
    cursor:pointer
}

/* ===== PAGINATION ===== */
.pagination{
    margin:20px 0;
    text-align:center
}
.pagination a{
    display:inline-block;
    padding:8px 14px;
    margin:0 4px;
    border-radius:8px;
    background:#e5e7eb;
    text-decoration:none;
    color:#334155;
    font-weight:600
}
.pagination a.active{
    background:#2563eb;
    color:#fff
}

/* ===== MODAL ===== */
.modal{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.65);
    justify-content:center;
    align-items:center;
    z-index:999
}
.modal-box{
    background:#fff;
    padding:26px;
    border-radius:14px;
    width:420px
}
.modal-box input,
.modal-box select{
    width:100%;
    margin-top:14px;
    padding:12px;
    border-radius:8px;
    border:1px solid #cbd5f5
}
.close{float:right;cursor:pointer;font-weight:bold}

/* POPUP */
.popup{
    position:fixed;
    top:20px;
    right:20px;
    background:#111827;
    color:#fff;
    padding:14px 20px;
    border-radius:10px;
    font-size:14px;
    display:none
}
</style>
</head>

<body>

<div class="layout">

<!-- SIDEBAR -->
<aside class="sidebar">
    <h2>ADMIN</h2>
    <a class="active" href="#">Users</a>
    <a href="dashboard.php">Dashboard</a>
    <a href="../login.php" class="logout">🚪 Logout</a>
</aside>

<!-- MAIN -->
<div class="main">

<div class="header">👮 User Management</div>

<div class="toolbar">
    <input id="search" placeholder="Search user">
    <form>
        <select name="limit" onchange="this.form.submit()">
            <?php foreach($limitOptions as $o): ?>
            <option value="<?= $o ?>" <?= $limit==$o?'selected':'' ?>><?= $o ?></option>
            <?php endforeach; ?>
            <option value="all" <?= $limit==='all'?'selected':'' ?>>ALL</option>
        </select>
    </form>
    <div class="right">
        <button class="add" onclick="openAdd()">➕ Add User</button>
        
    </div>
</div>

<div class="container">

<?php if($popupMessage): ?><div class="msg"><?= $popupMessage ?></div><?php endif; ?>

<div class="card">
<table id="userTable">
<tr>
<th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Action</th>
</tr>

<?php $n=$offset+1; while($u=$users->fetch_assoc()): ?>
<tr>
<td><?= $n++ ?></td>
<td><?= htmlspecialchars($u['name']) ?></td>
<td><?= htmlspecialchars($u['email']) ?></td>
<td><span class="badge <?= $u['role'] ?>"><?= ucfirst($u['role']) ?></span></td>
<td>
<button class="edit"
onclick="openEdit('<?= $u['id'] ?>','<?= htmlspecialchars($u['name'],ENT_QUOTES) ?>','<?= htmlspecialchars($u['email'],ENT_QUOTES) ?>','<?= $u['role'] ?>')">
Edit
</button>

<form method="POST" style="display:inline" onsubmit="return confirm('Delete user?')">
<input type="hidden" name="user_id" value="<?= $u['id'] ?>">
<button name="delete_user" class="delete">Delete</button>
</form>
</td>
</tr>
<?php endwhile; ?>
</table>

<?php if($limit!=='all'): ?>
<div class="pagination">
<?php for($i=1;$i<=$totalPages;$i++): ?>
<a href="?page=<?= $i ?>&limit=<?= $limit ?>" class="<?= $i==$page?'active':'' ?>">
<?= $i ?>
</a>
<?php endfor; ?>
</div>
<?php endif; ?>
</div>
</div>
</div>
</div>

<!-- ADD USER MODAL -->
<div class="modal" id="addModal">
<div class="modal-box">
<span class="close" onclick="closeAdd()">✖</span>
<form method="POST">
<input name="name" placeholder="Full name" required>
<input name="email" type="email" placeholder="Email" required>
<input name="password" type="password" placeholder="Password" required>
<select name="role">
<option value="user">User</option>
<option value="admin">Admin</option>
</select>
<button name="add_user" class="add" style="width:100%;margin-top:16px">
Add User
</button>
</form>
</div>
</div>

<!-- EDIT MODAL -->
<div class="modal" id="editModal">
<div class="modal-box">
<span class="close" onclick="closeEdit()">✖</span>
<form method="POST">
<input type="hidden" name="edit_id" id="edit_id">
<input name="edit_name" id="edit_name" required>
<input name="edit_email" id="edit_email" required>
<select name="edit_role" id="edit_role">
<option value="user">User</option>
<option value="admin">Admin</option>
</select>
<button name="edit_user" class="add" style="width:100%;margin-top:16px">
Update
</button>
</form>
</div>
</div>

<div class="popup" id="popup"><?= htmlspecialchars($popupMessage) ?></div>

<script>
function openAdd(){ addModal.style.display="flex"; }
function closeAdd(){ addModal.style.display="none"; }

function openEdit(id,n,e,r){
edit_id.value=id;
edit_name.value=n;
edit_email.value=e;
edit_role.value=r;
editModal.style.display="flex";
}
function closeEdit(){ editModal.style.display="none"; }

search.onkeyup=function(){
[...userTable.rows].slice(1).forEach(r=>{
r.style.display=r.innerText.toLowerCase().includes(this.value.toLowerCase())?"":"none";
});
};

<?php if($popupMessage): ?>
popup.style.display="block";
setTimeout(()=>popup.style.display="none",3000);
<?php endif; ?>
</script>

</body>
</html>
