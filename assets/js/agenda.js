let barberia_id = 1

function cargarAgenda(){

let fecha = document.getElementById("fecha").value

fetch("/urbanbarber/api/obtener_turnos.php?barberia_id="+barberia_id+"&fecha="+fecha)

.then(res=>res.json())

.then(data=>{

let agenda = document.getElementById("agenda")

agenda.innerHTML=""

data.forEach(turno=>{

let fila=document.createElement("tr")

fila.innerHTML=`

<td>${turno.cliente}</td>
<td>${turno.hora}</td>
<td>${turno.estado}</td>

`

agenda.appendChild(fila)

})

})

}