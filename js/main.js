/*	** Version 1.0 
	start: 
	by: Luis Alberto Aguilar para Schott de Mexico
*/

function setDate(){
	n =  new Date();
	y = n.getFullYear();
	m = n.getMonth() + 1;
	d = n.getDate();

	if(m <10){
		m = "0"+m;
	}

	if(d < 10){
		d = "0"+d;
	}

	

	return y + "-" + m + "-" + d;
	
	//document.getElementById("solicitud-final").value = y + "-" + m + "-" + d;
}


//funcion para saber la quincena en la que se encuentra
function getFortnight(){
	let fecha = new Date();
	var mes = fecha.getMonth() + 1;
	var dia = fecha.getDate();
	var quincena;
	console.log ("mes" + mes);
	console.log("dia " + dia)
	if(mes <= 9){
		quincena = ((mes - 1) * 2) + 6;
	}else{
		quincena = ((mes - 1) * 2) - 18;
	}
	if (dia <= 15 ){
	  quincena = quincena + 1;
	} else {
	  quincena = quincena + 2;
	}
	
	return quincena;
  }

//
function clickaction( b ){
	var nameI = b.id.substring(5)
	showHideInterface(nameI);
}

//
function showHideInterface(id){
	elementos = document.getElementsByClassName('section-container');
	for(var i=0; i < elementos.length; i++){
	  $("#"+elementos[i].getAttribute("id")).hide("fade");   
	}
	//mostrar nueva interface
	 setTimeout(() =>{
	  $("#section-"+id).fadeToggle();
	},400); 
   
  }

  // Esta nueva funcion trata de factoriza la funcion showHideInterfaces
// function closeOpenInterfaces(){
// 	interfaces = document.getElementsByClassName('section-container');
// 	for (let index = 0; index < interfaces.length; index++) {
// 		elemento = interfaces[index].id;
// 	}
// }

$('#cerrar-sesion').click(function (){
	//e.preventDefault();
	$.ajax({
		url: 'controlador/login_controller.php',
		type: 'POST',
		data: "close-session",
		success: function(response){
			console.log(response);
		}
	})
});

// Función para cerrar la sesión PHP después de un período de inactividad
function checkSessionTimeout(timeoutMinutes) {
    // Convertir minutos a milisegundos
    var timeoutMilliseconds = timeoutMinutes * 60 * 1000;

    // Función para redirigir a la página de cierre de sesión
    function redirectLogout() {
        window.location.href = "servidor/logout.php"; 
    }

    // Restablecer el temporizador al hacer clic o al interactuar con la página
    function resetTimer() {
        clearTimeout(timer);
		console.log("Se ha restablecido el timer");
        timer = setTimeout(redirectLogout, timeoutMilliseconds);
    }

    // Asignar eventos de clic e interacción de página para restablecer el temporizador
    document.addEventListener("click", resetTimer);
    document.addEventListener("mousemove", resetTimer);
    document.addEventListener("keypress", resetTimer);

    // Iniciar el temporizador
    var timer = setTimeout(redirectLogout, timeoutMilliseconds);
}

