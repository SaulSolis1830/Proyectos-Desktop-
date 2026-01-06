<?php
    session_start();
    include_once "clases/interfaz.php";

    if (!isset($_SESSION['usuario'])) {
        header('location: index.php');
    }else{
        if ($tipo != "supervisor") {
            header('location: principal.php');
        }
    }
   
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schott Pharma - EHS Deviations</title>

    <link rel="stylesheet" href="css/bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/estilos/principal.css">
    <link rel="stylesheet" href="css/estilos/seguimiento.css">
    
    <!-- Grid Js -->
	<link href="https://cdn.jsdelivr.net/npm/gridjs/dist/theme/mermaid.min.css" rel="stylesheet" />

    <!-- Fontawesome -->
    <link rel="stylesheet" href="css/fontawesome/css/all.css">    

    <!-- favicon -->
	<link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">
</head>
<body>
    <nav class="navbar navbar-light bg-light">
        <a class="navbar-brand" href="control.php">
            <img src="img/schott_logo_web.jpg" class="d-inline-block align-top" alt="" id="img-logo">

            <span class="text-header text-header-nav-span"> <span>EHS</span> <span id="subtitle-deviation">Deviations</span></span>
        </a>

        <ul class="nav justify-content-end">
            <?php echo $menu; ?>
        </ul>
    </nav>
    
    <section class="main-section">
        <div class="container-secondary" id="search-section">
            <!-- <div class="row">
                <div class="col-lg-2">
                    <label for="">Buscar por folio:</label>
                    <div class="input-group">
                        <input type="text" class="form-control" name="buscar-folio" id="buscar-folio">
                    </div>
                </div> 
            </div> -->
            <div class="row">
                <div class="col-lg-2">
                    <input type="checkbox" class="" id="checkbox-estado"> <label for="">Buscar por estado:</label>
                    <div class="input-group">
                        <select class="form-control" name="buscar-estado" id="buscar-estado" disabled>
                            <option value="0">Seleccione una opcion.</option>
                            <option value="Abierto">Abierto</option>
                            <option value="Cerrado">Cerrado</option>
                            <option value="Cancelado">Cancelado</option>
                        </select>
                    </div>
                </div> 
                <div class="col-lg-6">
                    <div class="group-header_search">
                        <input type="checkbox" class="" id="checkbox-fecha"> <label for="">Buscar por fecha:</label>
                    </div>
                    <div class="group-bottom_search">
                        <input type="date" class="form-control col-md-5" name="buscar-fecha-inicio" id="buscar-fecha-inicio" disabled> - 
                        <input type="date" class="form-control col-md-5" name="buscar-fecha-fin" id="buscar-fecha-fin" disabled>
                    </div>
                </div>
                <div class="col-lg-2">
                    <input type="checkbox" class="" id="checkbox-empleado"> <label for="">Buscar por colaborador:</label>
                    <div class="input-group">
                        <select class="form-control" name="buscar-empleado" id="buscar-empleado" disabled>
                            <option value="0">Seleccione una opcion.</option>
                        </select>
                    </div>
                </div> 
                <div class="col-lg-2 d-flex align-items-end">
                    <button class="btn btn-primary btn-block" id="btn-buscar" onclick="crearFiltro();">buscar</button>
                </div>
            </div>
        </div>
        <div class="container-secondary" id="table-section">
            <!-- <div id="table-desviaciones_departamento"></div> -->
            <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th class="col-1">#</th>
                        <th class="col-1">Fecha Reporte</th>
                        <th class="col-2">Observador</th>
                        <th class="col-1">Departamento</th>
                        <th class="col-3">Descripcion</th>
                        <th class="col-2">Responsable</th>
                        <th class="col-1">Estatus</th>
                    </tr>
                </thead>
                <tbody id="table-department"></tbody>
            </table>
        </div>
    </section>

    <script src="js/jquery/jquery-3.3.1.min.js"></script>
    <script src="js/popper/popper.min.js"></script>
    <script src="js/bootstrap/bootstrap.js"></script>
    <script src="js/sweetalert/sweetalert.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gridjs/dist/gridjs.umd.js"></script>
    <script src="js/main.js"></script>
    <script src="js/frontend/desviaciones.js"></script>
    <script src="js/frontend/seguimiento.js"></script>

    <script>
        $(document).ready(function(){
            var fecha = setDate();
            document.getElementById('buscar-fecha-inicio').value = fecha;
            document.getElementById('buscar-fecha-fin').value = fecha;

            getUsuarios();
            getAllDeviationsByDepartment();
        })
    </script>
</body>
</html>