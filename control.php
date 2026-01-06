<?php
    session_start();
    include_once "clases/interfaz.php";

    if (!isset($_SESSION['user'])) {
        header('location: index.php');
    }else{
        if ($tipo != "admin") {
            header('location: principal.php');
        }
    }
   
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schott Pharma - EHS 5S's Audits</title>

    <link rel="stylesheet" href="css/bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/estilos/principal.css">
    <link rel="stylesheet" href="css/estilos/control.css">
    <link rel="stylesheet" href="css/estilos/seguimiento.css">
    
    <!-- Fontawesome -->
    <script src="https://kit.fontawesome.com/4b3853dcd1.js" crossorigin="anonymous"></script>  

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
    <div class="container-secondary d-flex justify-content-between" id="search-section">
        <p id="desviaciones_menus">
            <button class="btn btn-primary" data-toggle="collapse" data-target="#reporte-semanal"  aria-expanded="true" aria-controls="reporte-semanal">
                Reporte semanal
            </button>
            <button class="btn btn-primary" data-toggle="collapse" data-target="#reporte-general" aria-expanded="true" aria-controls="reporte-general">
                Reporte General
            </button>
            <button class="btn btn-primary" data-toggle="collapse" data-target="#reporte-departamento" aria-expanded="true" aria-controls="reporte-departamento">
                Reporte por departamento
            </button>
        </p>
        <p id="desviaciones_totales">
            <button class="btn btn-sm btn-info"> Numero de registros: <span id="total">0</span></button>
        </p>
    </div>

    <!--  -->
    <div class="container-secondary collapse" id="reporte-departamento">
        <div class="row row-filters">
            <div class="col-lg-2">
                <label for="buscar-departamento">Departamento:</label>
                <div class="input-group">
                    <select class="form-control" name="buscar-departamento" id="buscar-departamento">
                        <option value="0">Seleccione una departamento.</option>
                        <option value="26">Ampolletas</option>
                        <option value="03">Calidad</option>
                        <option value="27">Cartuchos</option>
                        <option value="41">Gerencia de Planta</option>
                        <option value="35">Ingenieria</option>
                        <option value="22">Logistica</option>
                        <option value="31">RH</option>
                        <option value="33">TI</option>
                        <option value="36">Ventas</option>
                        <option value="28">Viales</option>
                    </select>
                </div>
            </div>
            <div class="col-lg-2">
                <input type="checkbox" id="checkbox-estado"> <label for="">Buscar por estado:</label>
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
                    <input type="checkbox" id="checkbox-fecha"> <label for="">Buscar por fecha:</label>
                </div>
                <div class="group-bottom_search">
                    <input type="date" class="form-control col-md-5" name="buscar-fecha-inicio" id="buscar-fecha-inicio" disabled> - 
                    <input type="date" class="form-control col-md-5" name="buscar-fecha-fin" id="buscar-fecha-fin" disabled>
                </div>
            </div>
            <div class="col-lg-2 d-flex align-items-end">
                <button class="btn btn-primary btn-block" id="btn-buscar" onclick="crearFiltroDepartamento();">buscar</button>
            </div>
        </div>
    </div>

    <!--  -->
    <div class="container-secondary collapse" id="reporte-general">
        <div class="row row-filters">
                <div class="col-lg-3">
                    <label for="buscar-estatus">Estatus:</label>
                    <select class="form-control" name="buscar-estatus" id="buscar-estatus">
                    <option value="">Seleccione una opción:</option>

                        <option value="*">Todas las desviaciones</option>
                        <option value="Abierto">Abiertas</option>
                        <option value="Cerrado">Cerradas</option>
                    </select>
                </div>
                <div class="col-lg-3">
                    <label for="buscar-mes">Mes:</label>
                    <select class="form-control" name="buscar-mes" id="buscar-mes">
                        <option value="">Seleccione una opción:</option>
                        <option value="*">Todos los meses</option>
                        <option value="1">Enero</option>
                        <option value="2">Febrero</option>
                        <option value="3">Marzo</option>
                        <option value="4">Abril</option>
                        <option value="5">Mayo</option>
                        <option value="6">Junio</option>
                        <option value="7">Julio</option>
                        <option value="8">Agosto</option>
                        <option value="9">Septiembre</option>
                        <option value="10">Octubre</option>
                        <option value="11">Novimbre</option>
                        <option value="12">Diciembre</option>
                    </select>
                </div>
                <div class="col-lg-3">
                    <label for="buscar-depto">Departamento:</label>
                    <select class="form-control" name="buscar-depto" id="buscar-depto">
                        <option value="">Seleccione una opción:</option>
                        <option value="*">Todos los departamentos</option>
                        <option value="Ampolletas">Ampolletas</option>
                        <option value="Calidad">Calidad</option>
                        <option value="Cartuchos">Cartuchos</option>
                        <option value="Controlling">Controlling</option>
                        <option value="Ingenieria">Ingenieria</option>
                        <option value="IT">IT</option>
                        <option value="Logistica">Logistica</option>
                        <option value="RH">Recursos Humanos</option>
                        <option value="Ventas">Ventas</option>
                        <option value="Viales">Viales</option>
                    </select>
                </div>
                <div class="col-lg-2 d-flex align-items-end">
                    <button class='btn btn-block btn-primary' id="btn-filtros">Buscar</button>
                </div>
        </div>
    </div>

    <!--  -->
    <div class="container-secondary collapse" id="reporte-semanal">
        <div class="row row-filters">
            <div class="col-lg-2">
                <label for="buscar-estado">Buscar por estado:</label>
                <div class="input-group">
                    <select class="form-control" name="buscar-estado-semanal" id="buscar-estado-semanal">
                        <option value="">Seleccione una opcion.</option>
                        <option value="*">Todas las desviaciones.</option>
                        <option value="Abierto">Abierto</option>
                        <option value="Cerrado">Cerrado</option>
                        <option value="Cancelado">Cancelado</option>
                    </select>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="group-header_search">
                  <label for="buscar-fecha-inicio-sem">Seleccione fecha de inicio y fecha final:</label>
                </div>
                <div class="group-bottom_search">
                    <input type="date" class="form-control col-md-5" name="buscar-fecha-inicio-sem" id="buscar-fecha-inicio-sem"> - 
                    <input type="date" class="form-control col-md-5" name="buscar-fecha-fin-sem" id="buscar-fecha-fin-sem">
                </div>
            </div>
            <div class="col-lg-2 d-flex align-items-end">
                <button class="btn btn-block btn-primary" onclick="crearFiltroSemanal();">Buscar</button>
            </div>
        </div>
    </div>

    <!--  -->
    <div class="container-secondary" id="table-section">
        <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                    <th scope="col">#</th>
                    <th scope="col">Observador</th>
                    <th scope="col">Departamento</th>
                    <th scope="col">Responsable</th>
                    <th scope="col">Fecha reporte</th>
                    <th scope="col">Estatus</th>
                    <th class="text-center" scope="col">visualizar</th>
                    <th class="text-center" scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody id="table-control">
                    
                </tbody>
        </table>
    </div>
    
    <div class="modal fade" id="modalDetalles" tabindex="-1" role="dialog" aria-labelledby="modalDetalles" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Desviacion : <span id="title-m-folio-m">xxxx</span></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class='fas fa-window-close'></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row d-flex justify-content-around">
                            <div class="col-lg-3">
                                <p class="title-info-dev">Fecha Apertura:</p>
                                <span class="dev-info-span" id="desv-m-fecha"></span>
                            </div>
                            <div class="col-lg-3">
                                <p class="title-info-dev">Area:</p>
                                <span class="dev-info-span" id="desv-m-area"></span>
                            </div>
                            <div class="col-lg-4">
                                <p class="title-info-dev">Observador:</p>
                                <span class="dev-info-span" id="desv-m-observador"></span>
                            </div>
                            <div class="col-lg-2">
                                 <p class="title-info-dev">Estatus:</p>
                                <span class="dev-info-span" id="desv-m-estatus"></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <p class="title-info-dev">Descripcion:</p>
                                <span class="dev-info-span" id="desv-m-descripcion"></span>
                            </div>
                            <div class="col-lg-12">
                                <p class="title-info-dev">Sugerencias:</p>
                                <span class="dev-info-span" id="desv-m-sugerencia"></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-2">
                                <p class="title-info-dev">Tipo:</p>
                                <span class="dev-info-span" id="desv-m-tipo"></span>
                            </div>
                            <div class="col-lg-3">
                                <p class="title-info-dev">Clasificacion:</p>
                                <span class="dev-info-span" id="desv-m-clasificacion"></span>
                            </div>
                            <div class="col-lg-2">
                                <p class="title-info-dev">Responsable:</p>
                                <span class="dev-info-span" id="desv-m-responsable"></span>
                            </div>
                            
                        </div>
                        <div class="row divider mydivider2"></div>
                        <div class="row">
                            <div class="col-lg-12">
                                <p class="title-info-dev">Comentarios:</p>
                                <span class="dev-info-span" id="desv-m-comentarios"></span>
                            </div>
                            <div class="col-lg-3">
                                <p class="title-info-dev">Fecha Compromiso:</p>
                                <span class="dev-info-span" id="desv-m-fechaC"></span>
                            </div>
                            <div class="col-lg-3">
                                <p class="title-info-dev">Fecha real cierre:</p>
                                <span class="dev-info-span" id="desv-m-fechaR"></span>
                            </div>
                        </div>
                        <div class="row divider mydivider"></div>
                        <div class="row">
                            <div class="col-lg-6">
                            Hallazgos:
                                <div class="content-files" id="content-files-problem">
                                    
                                </div>
                            </div>
                            <div class="col-lg-6">
                            Evidencias: 
                                <div class="content-files" id="content-files-solution">
                                    
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 d-flex justify-content-center" id="content-file-principal">
                            </div>
                        </div>
                        
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalProcesar" tabindex="-1" role="dialog" aria-labelledby="modalProcesar" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Desviacion : <span id="title-m-folio-p"></span></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class='fas fa-window-close'></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-8">
                                <div class="form-group">
                                    <label class="label" for="desviacion-comentarios">Comentarios:</label>
                                    <input type="text" class="form-control" name="desviacion-comentarios" id="desviacion-comentarios">
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label class="label" for="desviacion-archivosResponsable">Archivos:</label>
                                    <input type="file" class="form-control" name="desviacion-archivosResponsable" id="desviacion-archivosResponsable" multiple  accept="image/*">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                    <div class="loader" id="loader1"></div>
                    <button type="button" class="btn btn-primary" id="btn-closeDeviation">Cerrar desviacion</button>
                    </div>
                </div>
            </div>    
        </div>
        <!--  -->
        <div class="modal fade" id="modalCancelar" tabindex="-1" role="dialog" aria-labelledby="modalCancelar" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Desviacion : <span id="title-m-folio-c"></span></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class='fas fa-window-close'></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label class="label" for="desviacion-comentarios-cancelar">Comentarios:</label>
                                    <input type="text" class="form-control" name="desviacion-comentarios-cancelar" id="desviacion-comentarios-cancelar">
                                </div>
                            </div>
                            <!-- <div class="col-lg-4">
                                <div class="form-group">
                                    <label class="label" for="desviacion-archivosResponsable">Archivos:</label>
                                    <input type="file" class="form-control" name="desviacion-archivosResponsable" id="desviacion-archivosResponsable" multiple  accept="image/*">
                                </div>
                            </div> -->
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="loader" id="loadercancelar"></div>
                        <button type="button" class="btn btn-danger" id="btn-cancelDeviation">Cancelar</button>
                    </div>
                </div>
            </div>    
        </div>

        <!--  -->
        <div class="modal fade" id="modalFechacompromiso" tabindex="-1" role="dialog" aria-labelledby="modalFechacompromiso" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Desviacion : <span id="title-m-folio-f">xxxx</span></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class='fas fa-window-close'></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label class="label" for="desviacion-fechaCompromiso">Fecha compromiso de cierre</label>
                                    <input type="date" class="form-control" name="desviacion-fechaCompromiso" id="desviacion-fechaCompromiso">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="loader" id="loader2"></div>
                        <button type="button" class="btn btn-primary" id="btn-updateFecha">Actualizar Fecha</button>
                    </div>
                </div>
            </div>    
        </div>

        <div class="modal fade" id="modalChangeUser" tabindex="-1" role="dialog" aria-labelledby="modalChangeUser" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Desviacion : <span id="title-m-folio-c">xxxx</span></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class='fas fa-window-close'></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label class="label" for="desviacion-responsablea">Responsable actual:</label>
                                    <input type="text" class="form-control" name="desviacion-responsablea" id="desviacion-responsablea" disabled>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label class="label" for="desviacion-responsablen">Nuevo responsable:</label>
                                    <select type="text" class="form-control" name="desviacion-responsablen" id="desviacion-responsablen">
                                        <option value="" default>Seleccione un responsable</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="loader" id="loaderuser"></div>
                        <button type="button" class="btn btn-primary" id="btn-changeUser">Actualizar responsable</button>
                    </div>
                </div>
            </div>    
        </div>

    <script src="js/jquery/jquery-3.3.1.min.js"></script>
    <script src="js/popper/popper.min.js"></script>
    <script src="js/bootstrap/bootstrap.js"></script>
    <script src="js/sweetalert/sweetalert.js"></script>
    <script src="js/main.js"></script>
    <script src="js/frontend/desviaciones.js"></script>
    <script src="js/frontend/control.js"></script>
    <!-- <script src="js/frontend/seguimiento.js"></script> -->

    <script>
        $(document).ready(function(){
            var fecha = setDate();
            document.getElementById('desviacion-fechaCompromiso').value = fecha;
            document.getElementById('buscar-fecha-inicio-sem').value = fecha;
            document.getElementById('buscar-fecha-fin-sem').value = fecha; 
            document.getElementById('buscar-fecha-inicio').value = fecha;
            document.getElementById('buscar-fecha-fin').value = fecha;
            
        })
    </script>
</body>
</html>