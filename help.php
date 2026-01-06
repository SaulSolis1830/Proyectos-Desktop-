<?php
    session_start();
    include_once "clases/interfaz.php";

    if (!isset($_SESSION['user'])) {
        header('location: index.php');
    }

    

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ayuda</title>

    <link rel="stylesheet" href="css/bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/estilos/principal.css">
    
    <!-- Fontawesome -->
    <link rel="stylesheet" href="css/fontawesome/css/all.css">    

    <!-- favicon -->
	<link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">
</head>
<body>
        <nav class="navbar navbar-light bg-light">
            <a class="navbar-brand" href="principal.php">
                <img src="img/schott_logo_web.jpg" class="d-inline-block align-top" alt="" id="img-logo">

                <span class="text-header text-header-nav-span"> <span>LEAN</span> <span id="subtitle-deviation">5S's Audits</span></span>
            </a>

            <ul class="nav justify-content-end">
                <?php echo $menu; ?>
            </ul>
        </nav>
    
        <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
        <ol class="carousel-indicators" id="car-index">

        </ol>
        <div class="carousel-inner" id="car-inner">

        </div>
        <button class="carousel-control-prev" style = "opacity: 0; !important" type="button" data-target="#carouselExampleIndicators" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </button>
        <button class="carousel-control-next" style = "opacity: 0; !important" type="button" data-target="#carouselExampleIndicators" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </button>
        </div>

        <div style='border-style: 0px solid #005abb;'></div>
        <script src="js/jquery/jquery-3.3.1.min.js"></script>
        <script src="js/bootstrap/bootstrap.js"></script>
        <script src="js/sweetalert/sweetalert.js"></script>
        <script src="js/main.js"></script>
        <script src="js/frontend/help.js"></script>

        <script>
            function getParameterByName(paramName) {
            const params = new URLSearchParams(window.location.search);
            return params.get(paramName); // Devuelve el valor del parámetro o null si no existe
            }

            const id = getParameterByName('area');

             $(document).ready(function(){
                generateCarouselIndicators(id);
             });
        </script>
</body>
</html>