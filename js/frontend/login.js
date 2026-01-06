$(document).ready(function (){
	
});

$('#btn-login').click(function (e){
	e.preventDefault();
	validarCampos();
});

function validarCampos(){
	var usuario 	= document.getElementById('usuario'),
	    password 	= document.getElementById('password');

	   if(usuario.value != ""){
	   		usuario = usuario.value.trim();
	   		if(password.value != ""){
	   			password = password.value.trim(); 	
	   			iniciarSesion(usuario,password);
	   		}else{
	   			campoVacio('password');
	   		}
	   }else{
	   		campoVacio('usuario');
	   }
}

function campoVacio(input){
	var campo = document.getElementById(input);
	campo.style.border="2px solid #facea8";
	Swal.fire({
		title : "Revisa campo: " + input,
		text: input + " vacio",
		icon: "warning",
		position: "top-end",
		showConfirmButton: false,
		timer: 1500,
		timerProgressBar: true,
		toast: true //
	});
	setTimeout(()=>{campo.removeAttribute("style")},1500)
}

function iniciarSesion(usuario,password){
	frmData = new FormData();
	frmData.append('usuario',usuario);
	frmData.append('password',password);

	$.ajax({
		url: "servidor/login.php",
		type: "POST",
		data: frmData,
		processData: false,
		contentType: false,
		cache: false,
		success: function (response){
			var r = JSON.parse(response)
			if(r.usuario){
				Swal.fire({
					title : "Bienvenido: " + r.usuario,
					//text: ,
					icon: "success",
					position: "top-end",
					showConfirmButton: false,
					timer: 1500,
					timerProgressBar: true,
					toast: true //
				});
				setTimeout(()=>{window.location = "principal.php"},1500);
			}else{
				Swal.fire({
					title : "Error",
					text: r.message,
					icon: "error",
					position: "top-end",
					showConfirmButton: false,
					timer: 1500,
					timerProgressBar: true,
					toast: true 
				});
			}
		}	
	});
}