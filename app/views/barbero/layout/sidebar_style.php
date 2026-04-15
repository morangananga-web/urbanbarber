<style>
.sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 2000;
    background: linear-gradient(180deg,#111827,#0f172a);
    color: white;
    padding: 20px;
    overflow-y: auto;
    transition: transform 0.3s ease;
}

/* HEADER */
.sidebar h2 {
    margin-bottom: 20px;
    color:#3b82f6;
    font-size:18px;
}

.profile {
    margin-bottom: 20px;
    font-size: 14px;
    background:#0b1220;
    padding:15px;
    border-radius:12px;
    text-align:center;
}

/* LINKS */
.sidebar a {
    display:block;
    color:#cbd5f5;
    padding:12px;
    margin-bottom:8px;
    border-radius:8px;
    text-decoration:none;
    transition:0.2s;
    font-size:14px;
}

.sidebar a:hover {
    background:#3b82f6;
    color:white;
}

.sidebar a.active {
    background:#22c55e;
    color:black;
}

/* BOTÓN TOGGLE */
.toggle-btn {
    display:none;
    position:fixed;
    top:10px;
    left:10px;
    z-index:3000;
    background:#3b82f6;
    color:white;
    border:none;
    padding:10px;
    border-radius:8px;
}

/* 🔥 OVERLAY MOBILE */
.sidebar-overlay {
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.5);
    z-index:1999;
}

/* MOBILE */
@media(max-width:768px){

    .sidebar {
        transform: translateX(-100%);
    }

    .sidebar.show {
        transform: translateX(0);
    }

    .toggle-btn {
        display:block;
    }

    .sidebar-overlay.show {
        display:block;
    }
}
</style>

<button class="toggle-btn" onclick="toggleSidebar()">☰</button>
<div class="sidebar-overlay" id="overlay" onclick="toggleSidebar()"></div>

<script>
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('show');
    document.getElementById('overlay').classList.toggle('show');
}
</script>