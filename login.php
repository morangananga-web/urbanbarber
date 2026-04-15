<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>UrbanBarber - Login</title>

<style>
body{
    margin:0;
    font-family:system-ui;
    background:linear-gradient(135deg,#020617,#0f172a);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    color:white;
}

.container{
    width:100%;
    max-width:380px;
    background:rgba(30,41,59,0.9);
    backdrop-filter:blur(10px);
    padding:35px;
    border-radius:18px;
    box-shadow:0 20px 50px rgba(0,0,0,0.6);
    text-align:center;
}

input{
    width:100%;
    padding:13px;
    margin-bottom:15px;
    border:none;
    border-radius:12px;
    background:#020617;
    color:white;
}

button{
    width:100%;
    padding:13px;
    background:#22c55e;
    border:none;
    border-radius:12px;
    color:white;
    font-weight:bold;
    cursor:pointer;
}

.link{
    margin-top:12px;
    display:block;
    color:#3b82f6;
    cursor:pointer;
    font-size:14px;
}

.msg{
    margin-bottom:15px;
    padding:10px;
    border-radius:10px;
    display:none;
}

.error{background:#ef4444;}
.success{background:#22c55e;}

.loader{
    display:none;
    margin-top:10px;
    color:#94a3b8;
}

.modal{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.7);
    display:none;
    justify-content:center;
    align-items:center;
}

.modal-box{
    background:#1e293b;
    padding:30px;
    border-radius:16px;
    width:90%;
    max-width:350px;
}

.close{
    float:right;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="container">

    <h2>🔑 Iniciar sesión</h2>

    <div id="msg" class="msg"></div>

    <form id="loginForm">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Entrar</button>
    </form>

    <span class="link" onclick="abrirModal()">¿Olvidaste tu contraseña?</span>

    <div class="loader" id="loader">⏳ Verificando...</div>

    <p style="margin-top:20px;color:#94a3b8;">
        ¿No tienes cuenta? 
        <a href="registro.php" style="color:#3b82f6;">Regístrate</a>
    </p>

</div>

<!-- MODAL RESET -->
<div class="modal" id="modal">
    <div class="modal-box">
        <span class="close" onclick="cerrarModal()">✖</span>

        <h3>Recuperar contraseña</h3>

        <form id="resetForm">
            <input type="email" name="email" placeholder="Tu email" required>
            <button type="submit">Enviar link</button>
        </form>
    </div>
</div>

<script>
const msg = document.getElementById('msg');
const loader = document.getElementById('loader');
const modal = document.getElementById('modal');

/* MODAL */
function abrirModal(){ modal.style.display = "flex"; }
function cerrarModal(){ modal.style.display = "none"; }

/* LOGIN SAAS */
document.getElementById('loginForm').addEventListener('submit', async (e)=>{
    e.preventDefault();

    msg.style.display = "none";
    loader.style.display = "block";

    const formData = new FormData(e.target);

    try{
        const res = await fetch('/urbanbarber/api/login.php',{
            method:'POST',
            body:formData
        });

        const data = await res.json();

        loader.style.display = "none";

        if(!data.success){
            throw new Error(data.message || "Error de login");
        }

        msg.className = "msg success";
        msg.innerHTML = "Bienvenido 👌";
        msg.style.display = "block";

        setTimeout(()=>{

            /* 🔥 RESERVA PENDIENTE */
            const reserva = localStorage.getItem("reserva_pendiente");

            if(reserva){
                localStorage.removeItem("reserva_pendiente");
                window.location.href = "/urbanbarber/reservar_auto.php";
                return;
            }

            /* 🚀 REDIRECCIÓN SAAS CORRECTA */
            const user = data.user;

            const rutas = {
                super_admin: "/urbanbarber/app/views/admin_global/dashboard.php",
                owner: "/urbanbarber/app/views/admin/dashboard.php",
                chain_owner: "/urbanbarber/app/views/admin/dashboard.php",
                staff: "/urbanbarber/app/views/barbero/dashboard.php",
                cliente: "/urbanbarber/app/views/cliente/dashboard.php"
            };

            window.location.href = rutas[user.rol] || rutas.cliente;

        }, 500);

    }catch(err){
        loader.style.display = "none";
        msg.className = "msg error";
        msg.innerHTML = "❌ " + err.message;
        msg.style.display = "block";
    }
});

/* RESET PASSWORD */
document.getElementById('resetForm').addEventListener('submit', async (e)=>{
    e.preventDefault();

    const formData = new FormData(e.target);

    await fetch('/urbanbarber/enviar_reset.php',{
        method:'POST',
        body:formData
    });

    cerrarModal();

    msg.className = "msg success";
    msg.innerHTML = "📩 Revisá tu email";
    msg.style.display = "block";

    e.target.reset();
});
</script>

</body>
</html>