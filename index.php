<?php
    session_start();

	if (isset($_SESSION['user'])) {
         header('location: principal.php');
	}	
?>
<script>
let Saludos = ["Bienvenido", "Willkommen", "Welcome", "ようこそ", "欢迎光临", "Bem-vindo"];

var id_sal;
var temp;

function saluda(){
    id_sal = Math.floor(Math.random() * Saludos.length);
    temp = id_sal;
    do{
        id_sal = Math.floor(Math.random() * Saludos.length);
    }while(id_sal === temp);
    console.log(id_sal); 
    console.log("itera");
    document.getElementById('saludo').innerHTML = '<div class="animate__animated animate__fadeInDown">' + Saludos[id_sal] + '</div>';
}

timer = setInterval("saluda()", 10000);
document.write(timer)
</script>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schott Pharma - 5S's Audits</title>

    <link rel="stylesheet" href="css/bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/estilos/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

     <!-- Fontawesome -->
     <script src="https://kit.fontawesome.com/4b3853dcd1.js" crossorigin="anonymous"></script>   

    <!-- favicon -->
	<link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">
</head>
<body>
    <div class="container-fluid">
        <div id="login">
            <div class="login-wrapper">
                <div class="login-logo-wrapper">
                    <img src="img/schott_logo_web.jpg" alt="" class="login-logo">
                </div>
                <h6 class=" display-4 text-center pt-1 mb-3" name = "saludo" id = "saludo">Bienvenido</h6>
                <div class="text-center title-company">
                    <p><span class="" id="span-title-e">5S's AUDITS</span></p>
                </div>
                <form action="" id="form-login">
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" id="basic-addon3"><i class="fas fa-user"></i></span>
                        </div>
                        <input type="text" class="form-control" id="usuario" placeholder="Usuario">
                    </div>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" id="basic-addon3"><i class="fas fa-key"></i></span>
                        </div>
                        <input type="password" class="form-control" id="password" placeholder="Contraseña">
                    </div>
                    <button id="btn-login" class="btn btn-block">Iniciar sesion</button>
                </form>
            </div>
        </div>
    </div>
    <script src="js/jquery/jquery-3.3.1.min.js"></script>
    <script src="js/sweetalert/sweetalert.js"></script>
    <script src="js/frontend/login.js"></script>
</body>
</html>