
<div style="
    min-height:100vh;
    background:#0f172a;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
    color:white;
">

    <div style="
        max-width:500px;
        width:100%;
        background:#1e293b;
        padding:30px;
        border-radius:16px;
        box-shadow:0 0 20px rgba(0,0,0,0.4);
        text-align:center;
    ">

        <h2 style="margin-bottom:20px;">📝 Crear cuenta</h2>

        <form action="api/registro.php" method="POST" style="display:flex;flex-direction:column;gap:15px;">

            <!-- Nombre -->
            <input type="text" name="nombre" placeholder="Nombre" required style="
                padding:12px;
                border-radius:10px;
                border:none;
                background:#0f172a;
                color:white;
            ">

            <!-- Email -->
            <input type="email" name="email" placeholder="Email" required style="
                padding:12px;
                border-radius:10px;
                border:none;
                background:#0f172a;
                color:white;
            ">

            <!-- Contraseña -->
            <input type="password" name="password" placeholder="Contraseña" required style="
                padding:12px;
                border-radius:10px;
                border:none;
                background:#0f172a;
                color:white;
            ">

            <!-- Teléfono -->
            <input type="text" name="telefono" placeholder="Teléfono" required style="
                padding:12px;
                border-radius:10px;
                border:none;
                background:#0f172a;
                color:white;
            ">

            <!-- Tipo de cuenta -->
            <label style="color:#94a3b8;text-align:left;">Tipo de cuenta</label>
            <select name="rol" id="tipo_usuario" required style="
                padding:12px;
                border-radius:10px;
                border:none;
                background:#0f172a;
                color:white;
            ">
                <option value="">Seleccionar</option>
                <option value="cliente">Cliente</option>
                <option value="owner">Dueño de barbería</option>
            </select>

            <!-- Datos del barbero -->
            <div id="datos_barbero" style="display:none;text-align:left;margin-top:10px;">

                <h3 style="margin-bottom:10px;">💈 Configuración del servicio</h3>

                <!-- Tipo de servicio -->
                <label style="color:#94a3b8;">Tipo de servicio</label>
                <select name="tipo_servicio" id="tipo_servicio" style="
                    width:100%;
                    padding:10px;
                    border-radius:10px;
                    border:none;
                    background:#0f172a;
                    color:white;
                    margin-bottom:10px;
                ">
                    <option value="local">Barbería / Local</option>
                    <option value="domicilio">A domicilio</option>
                </select>

                <!-- Nombre del negocio -->
                <input type="text" name="nombre_barberia" placeholder="Nombre del negocio" style="
                    width:100%;
                    padding:12px;
                    border-radius:10px;
                    border:none;
                    background:#0f172a;
                    color:white;
                    margin-bottom:10px;
                ">

                <!-- Dirección -->
                <input type="text" name="direccion" id="direccion" placeholder="Dirección (solo si tiene local)" style="
                    width:100%;
                    padding:12px;
                    border-radius:10px;
                    border:none;
                    background:#0f172a;
                    color:white;
                    margin-bottom:10px;
                ">

                <!-- Localidad -->
                <input type="text" name="localidad" id="localidad" placeholder="Localidad" style="
                    width:100%;
                    padding:12px;
                    border-radius:10px;
                    border:none;
                    background:#0f172a;
                    color:white;
                    margin-bottom:10px;
                ">

            </div>

            <button type="submit" style="
                background:#22c55e;
                color:white;
                padding:12px;
                border-radius:10px;
                border:none;
                font-weight:bold;
                cursor:pointer;
                transition:0.3s;
            "
            onmouseover="this.style.background='#16a34a'"
            onmouseout="this.style.background='#22c55e'">
                🚀 Registrarse
            </button>

        </form>

        <p style="margin-top:20px;color:#94a3b8;font-size:14px;">
            ¿Ya tienes cuenta? 
            <a href="login.php" style="color:#3b82f6;text-decoration:none;">Inicia sesión</a>
        </p>

    </div>

</div>

<script>
const tipoUsuario = document.getElementById("tipo_usuario");
const datosBarbero = document.getElementById("datos_barbero");

const tipoServicio = document.getElementById("tipo_servicio");
const direccion = document.getElementById("direccion");
const localidad = document.getElementById("localidad");
const nombreBarberia = document.querySelector('input[name="nombre_barberia"]');

// Mostrar/ocultar bloque barbero
function toggleBarbero() {
    if (tipoUsuario.value === "barbero") {
        datosBarbero.style.display = "block";
        nombreBarberia.required = true;
    } else {
        datosBarbero.style.display = "none";
        nombreBarberia.required = false;
        direccion.required = false;
        localidad.required = false;
    }
}

// Validar según tipo de servicio
function toggleServicio() {
    if (tipoServicio.value === "local") {
        direccion.required = true;
        localidad.required = true;
    } else {
        direccion.required = false;
        localidad.required = false;
    }
}

tipoUsuario.addEventListener("change", toggleBarbero);
tipoServicio.addEventListener("change", toggleServicio);

// Ejecutar al cargar
window.addEventListener("load", () => {
    toggleBarbero();
    toggleServicio();
});
</script>
