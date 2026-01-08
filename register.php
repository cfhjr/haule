<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>StreamX | Register</title>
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

/* ========== REGISTER CARD ========== */
.register-card{
    width:380px;
    background:rgba(15,15,26,.85);
    backdrop-filter:blur(10px);
    padding:30px;
    border-radius:12px;
    box-shadow:0 20px 40px rgba(0,0,0,.6)
}

/* ========== HEADER ========== */
.register-card h2{
    text-align:center;
    margin-bottom:10px;
    font-size:26px;
    color:#ff3d00
}
.register-card p.subtitle{
    text-align:center;
    font-size:14px;
    color:#bbb;
    margin-bottom:20px
}

/* ========== FORM INPUTS ========== */
.register-card input,
.register-card select{
    width:100%;
    padding:12px;
    margin-bottom:14px;
    border-radius:6px;
    border:none;
    outline:none;
    background:#1b1b2f;
    color:#fff
}
.register-card input::placeholder{
    color:#aaa
}
.register-card select{
    color:#ddd
}

/* ========== BUTTON ========== */
.register-card button{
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
.register-card button:hover{
    background:#e63600
}

/* ========== MESSAGE ========== */
#msg{
    margin-top:12px;
    text-align:center;
    font-size:14px
}

/* ========== FOOTER LINK ========== */
.register-footer{
    margin-top:18px;
    text-align:center;
    font-size:14px
}
.register-footer a{
    color:#ff3d00;
    text-decoration:none;
    font-weight:bold
}
.register-footer a:hover{
    text-decoration:underline
}

/* ========== RESPONSIVE ========== */
@media(max-width:420px){
    .register-card{
        width:90%
    }
}
</style>
</head>

<body>

<div class="register-card">
    <h2>🎬 StreamX</h2>
    <p class="subtitle">Create your streaming account</p>

    <input type="text" id="name" placeholder="Full Name" required>
    <input type="email" id="email" placeholder="Email address" required>
    <input type="password" id="password" placeholder="Password" required>

    <select id="role">
        <option value="viewer">Viewer</option>
        <option value="user">Content Creator</option>
    </select>

    <button onclick="register()">Create Account</button>

    <div id="msg"></div>

    <div class="register-footer">
        Already have an account?
        <a href="login.php">Login</a>
    </div>
</div>

<script>
async function register(){
    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;
    const role = document.getElementById("role").value;
    const msg = document.getElementById("msg");

    if(!name || !email || !password){
        msg.style.color = "#ff6b6b";
        msg.innerText = "All fields are required";
        return;
    }

    const res = await fetch("api/auth.php?action=register", {
        method: "POST",
        headers: {"Content-Type":"application/json"},
        body: JSON.stringify({
            name,
            email,
            password,
            role
        })
    });

    const data = await res.json();

    if(data.success){
        msg.style.color = "#4caf50";
        msg.innerText = "Registration successful ✔ Redirecting...";
        setTimeout(() => location.href = "login.php", 1500);
    }else{
        msg.style.color = "#ff6b6b";
        msg.innerText = data.message || "Registration failed";
    }
}
</script>

</body>
</html>
