const API = "/urbanbarber/api";

const barberiaSelect = document.getElementById("barberia");
const barberoSelect = document.getElementById("barbero");
const servicioSelect = document.getElementById("servicio");
const fechaInput = document.getElementById("fecha");
const horariosDiv = document.getElementById("horarios");

/* =========================
   BARBEROS
========================= */
barberiaSelect.addEventListener("change", () => {

if (!barberiaSelect.value) return;

fetch(`${API}/barberos/index.php?barberia_id=${barberiaSelect.value}`)
.then(res => res.json())
.then(data => {

barberoSelect.innerHTML = '<option value="">Seleccionar</option>';

data.forEach(b => {
barberoSelect.innerHTML += `<option value="${b.id}">${b.nombre}</option>`;
});

});

});

/* =========================
   SERVICIOS
========================= */
barberoSelect.addEventListener("change", () => {

if (!barberoSelect.value) return;

fetch(`${API}/servicios/index.php?barbero_id=${barberoSelect.value}`)
.then(res => res.json())
.then(data => {

servicioSelect.innerHTML = '<option value="">Seleccionar</option>';

data.forEach(s => {
servicioSelect.innerHTML += `
<option value="${s.id}">
${s.nombre} - $${s.precio}
</option>`;
});

});

});

/* =========================
   HORARIOS
========================= */
fechaInput.addEventListener("change", cargarHorarios);
servicioSelect.addEventListener("change", cargarHorarios);

function cargarHorarios() {

if (!barberoSelect.value || !fechaInput.value || !servicioSelect.value) return;

fetch(`${API}/turnos/disponibilidad.php?barbero_id=${barberoSelect.value}&fecha=${fechaInput.value}&servicio_id=${servicioSelect.value}`)
.then(res => res.json())
.then(data => {

horariosDiv.innerHTML = "";

if (!data.ok || !data.horarios || data.horarios.length === 0) {
horariosDiv.innerHTML = "Sin horarios disponibles";
return;
}

data.horarios.forEach(h => {

const btn = document.createElement("button");
btn.classList.add("hora");
btn.innerText = h;

btn.addEventListener("click", () => reservarTurno(h));

horariosDiv.appendChild(btn);
});

});

}

/* =========================
   RESERVA TURNO
========================= */
function reservarTurno(hora) {

if (!barberiaSelect.value || !barberoSelect.value || !servicioSelect.value || !fechaInput.value) {
alert("Completá todos los campos");
return;
}

fetch(`${API}/turnos/reservar.php`, {
method: "POST",
headers: {
"Content-Type": "application/x-www-form-urlencoded"
},
body: new URLSearchParams({
barberia_id: barberiaSelect.value,
barbero_id: barberoSelect.value,
servicio_id: servicioSelect.value,
fecha: fechaInput.value,
hora: hora
})
})
.then(res => res.json())
.then(data => {

console.log("RESPUESTA RESERVA:", data);

if (data.ok) {
showSuccess(data.mensaje);
cargarHorarios();
} else {
showError(data.mensaje);
}

})
.catch(err => {
console.error("ERROR FETCH:", err);
showError("Error de conexión");
});

}

/* =========================
   UX PRO (CHECK + ERROR)
========================= */
function showSuccess(msg) {

let box = document.createElement("div");
box.className = "toast-success";
box.innerHTML = `✔ ${msg}`;

document.body.appendChild(box);

setTimeout(() => {
box.remove();
}, 2500);
}

function showError(msg) {

let box = document.createElement("div");
box.className = "toast-error";
box.innerHTML = `✖ ${msg}`;

document.body.appendChild(box);

setTimeout(() => {
box.remove();
}, 2500);
}