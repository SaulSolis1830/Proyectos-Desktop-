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
    <title>Schott Pharma - 5S's Audits</title>

    <link rel="stylesheet" href="css/bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/estilos/principal.css">
    
    <!-- Fontawesome -->
    <link rel="stylesheet" href="css/fontawesome/css/all.css">    

    <!-- favicon -->
	<link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">
    <style scoped>
.text-secondary.custom-color {
  color: #ff5900 !important;
}
</style>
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
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                5S's - Mis Auditorias
            </div>
            <div class="card-body">
                    <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                            <th scope="col">#</th>
                            <th scope="col">Categoria</th>
                            <th scope="col">Auditado</th>
                            <th scope="col">Fecha auditoria</th>
                            <th scope="col">Estado</th>
                            <th class="text-center" scope="col">Evidencias</th>
                            <th class="text-center" scope="col">Tareas</th>
                            <th class="text-center" scope="col">Resultados</th>
                            <th scope="col">Calificacion</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-auditorias">
                        
                        </tbody>
                    </table>
                    </div>
            </div>
        </div>
</div>

        <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                5S's - Auditorias Pendientes
            </div>
            <div class="card-body">
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                        <th scope="col">#</th>
                        <th scope="col">Quincena</th>
                        <th scope="col">Año</th>
                        <th scope="col">Estado</th>
                        <th class="text-center" scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-pendientes">
                       
                    </tbody>
                </table>
            </div>
        </div>

        <div class="modal fade" id="modalDetalles" tabindex="-1" role="dialog" aria-labelledby="modalDetalles" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Auditoria : <span id="title-m-folio-m">xxxx</span></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class='fas fa-window-close'></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row d-flex justify-content-around">
                            <div class="col-lg-3">
                                <p class="title-info-dev">Fecha Apertura:</p>
                                <span class="dev-info-span" id="aud-fec-apertura"></span>
                            </div>
                            <div class="col-lg-3">
                                <p class="title-info-dev">Area:</p>
                                <span class="dev-info-span" id="aud-area"></span>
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
                        <h5 class="modal-title" id="exampleModalLongTitle">Desviacion : <span id="title-m-folio-p">xxxx</span></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class='fas fa-window-close'></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-8">
                                <div class="form-group">
                                    <label class="label" for="name">Comentarios:</label>
                                    <input type="text" class="form-control" name="desviacion-comentarios" id="desviacion-comentarios">
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label class="label" for="name">Archivos:</label>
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
                                    <label class="label" for="name">Fecha compromiso de cierre</label>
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
        <div class="modal fade" id="modalNotificacion" tabindex="-1" role="dialog" aria-labelledby="modalNotificacion" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Desviacion : <span id="title-m-folio-n">xxxx</span></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class='fas fa-window-close'></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label class="label" for="name">Mensaje</label>
                                    <input type="text" class="form-control" name="desviacion-Notificacion" id="desviacion-Notificacion">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="loader" id="loader2"></div>
                        <button type="button" class="btn btn-primary" id="btn-sendNotificacion">Enviar notificacion</button>
                    </div>
                </div>
            </div>    
        </div>

        <div class="modal fade" id="modalShowEvidencias" tabindex="-1" role="dialog" aria-labelledby="modalShowEvidencias" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">Evidencias : <span id="evidencias-folio-m">XXXX</span></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true" class='fas fa-window-close'></span>
                            </button>
                        </div>
                <div class="modal-body">
                    <form id="modal-form" name="modal-form" class="contactForm"> 
                        <div class="row d-flex justify-content-around">
                            <div class="col">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                    <th scope="col">Imagen</th>
                                    <th scope="col">Descripcion de Hallazgo</th>
                                    <th scope="col">Titulo</th>
                                    <th scope="col">Pregunta</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-evidencias">

                                </tbody>
                            </table>
                            </div>
                        </div>
                    </form>
                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalShowTareas" tabindex="-1" role="dialog" aria-labelledby="modalShowTareas" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">Tareas : <span id="tareas-folio-m">XXXX</span></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true" class='fas fa-window-close'></span>
                            </button>
                        </div>
                <div class="modal-body">
                    <form id="modal-form" name="modal-form" class="contactForm"> 
                        <div class="row d-flex justify-content-around">
                            <div class="col">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                    <th scope="col">Id</th>
                                    <th scope="col">Tarea</th>
                                    <th scope="col">Importancia</th>
                                    <th scope="col">Categoria</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-tareas">

                                </tbody>
                            </table>
                            </div>
                        </div>
                    </form>
                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <div style='border-style: 1px solid #005abb;'></div>
        <script src="js/jquery/jquery-3.3.1.min.js"></script>
        <script src="js/bootstrap/bootstrap.js"></script>
        <script src="js/sweetalert/sweetalert.js"></script>
        <script src="js/main.js"></script>
        <script src="js/frontend/auditorias.js"></script>

        <script>
            $(document).ready(function(){	
                getMyAudits();
                getMyPendingAudits();
               var fecha = setDate();
               
            })
        </script>
</body>
</html>