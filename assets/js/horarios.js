function guardarHorario(){

let dia=document.getElementById("dia").value
let inicio=document.getElementById("inicio").value
let fin=document.getElementById("fin").value

let form=new FormData()

form.append("barberia",1)
form.append("dia",dia)
form.append("inicio",inicio)
form.append("fin",fin)

fetch("/urbanbarber/api/guardar_horario.php",{

method:"POST",
body:form

})
.then(res=>res.json())
.then(data=>{

alert("Horario guardado")

})

}