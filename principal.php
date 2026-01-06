<?php
    session_start();
    include_once "clases/interfaz.php";

    if (isset($_GET['folio'])) {
        // Obtener el valor de 'folio' desde el método GET
        $folio = $_GET['folio'];
    }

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

    <style>
        #spin-carga{
            font-size: 60px;
            color: #005abb;
            margin: 0 auto;
        }

        #div-spin{
            display: none;
            position: absolute;
            z-index: 1;
            width: 100%;
            height: 100vh;
        }

        #spin-title{
            font-size: 20px;
            font-family: ;
            color: ;
            margin-top: 5px;
            margin-bottom: 0px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-light bg-light">
        <a class="navbar-brand" href="principal.php">
            <img src="img/schott_logo_web.jpg" class="d-inline-block align-top" alt="" id="img-logo">

            <span class="text-header text-header-nav-span"> <span>LEAN</span> <span id="subtitle-audit">5S's Audits</span></span>
        </a>
        

        <ul class="nav justify-content-end">
            <?php echo $menu; ?>
        </ul>
    </nav>
    <div class="container container-principal">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="wrapper">
                    <div class="row no-gutters">
                        <div class="col-lg-12 col-md-12 order-md-last d-flex align-items-stretch" id= "audit-contenedor">
                            <div class="contact-wrap w-100 p-md-5 p-4">
                                <h3 class="mb-4">Nueva Auditoria</h3>
                                <div id="form-message-warning" class="mb-4"></div> 
                                <form id="audit-form" name="audit-form" class="contactForm">    
                                    <div id="form-message-success" class="mb-4">
                                    Parametros correcto, puede iniciar la Auditoria, Gracias!
                                    </div>
        
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="label" for="audit-quincena">Quincena actual: </label>
                                                <!-- <span id= "audit-quincena" name="audit-quincena" class="text-primary "></span> -->
                                                <input type="number" class="form-control text-primary" name="audit-quincena" id="audit-quincena" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="label" for="name">Area a Auditar </label>
                                                <input type="text" class="form-control" name="audit-area" id="audit-area" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="label" for="name">Maquinas del Area </label>
                                                <input type="text" class="form-control" name="audit-info-area" id="audit-info-area" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                        <label class="label" for="name">Auditor </label>
                                            <input type="text" class="form-control" name="audit-auditor" id="audit-auditor" value="<?php echo($_SESSION['user'][3]) ?>" disabled>
                                        </div>
                                        <div class="col-md-6"> 
                                            <div class="form-group">
                                                <label class="label" for="name">Subcategoria </label>
                                                <input type="text" class="form-control" name="audit-subcategoria" id="audit-subcategoria" disabled> 
                                                <!-- <select class="form-select" aria-label="Default select example" name="Seleccion de subcategoria" id="audit-subcategoria">
                                        
                                                </select>   --> 
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                        <label class="label" for="name">Fecha Auditoria </label>
                                            <input type="date" class="form-control" name="audit-fecha" id="audit-fecha" disabled>
                                        </div>
                                        <div class="col-md-6">
                                        <label class="label" for="name">Iniciales del Auditado </label>
                                            <input type="text" class="form-control" name="Iniciales del Auditado " id="audit-auditado" minlength="2" maxlength="4" oninput="this.value = this.value.toUpperCase()">
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group d-flex align-items-center mt-5 mx-auto">
                                                <button class="btn btn-primary btn-lg" id="btn-audit" >Iniciar Auditoria</button>
                                                <div class="loader" id="loader"></div>
                                                <!-- <button class="btn btn-warning btn-lg" id="btn-test"   onclick="testFiles();">Test Files</button> -->
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalAuditoria" tabindex="-1" role="dialog" aria-labelledby="modalAuditoria" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Auditoria : <span id="title-aud-folio">XXXX</span></h5>
                        <div>
                        <button class="btn btn-danger" type="button" id="btn-prev" data-toggle="collapse" data-target="#collapsePrevious" aria-expanded="false" aria-controls="collapsePrevious">
                            <i class="text-white text-center">Evidencias Previas</i>
                            </button>
                        <button class="btn btn-primary" type="button" id="btn-pista" data-toggle="collapse" data-target="#collapsePista" aria-expanded="false" aria-controls="collapsePista">
                            <i class="fa fa-info-circle"></i>
                            </button>
                        </div>
                    </div>
                    <div class="modal-body">
                        <div class="collapse" id="collapsePista">
                        <div class="row d-flex justify-content-around">
                            <div class="col-12">

                                <span class="aud-info-span" id="aud-pista-title"></span>
                            </div>
                            <div class="col-12">
                                
                                <div class="form-group">
                                        <label for="exampleFormControlTextarea1"></label>
                                        <textarea class="form-control" id="aud-pista-body" rows="6" readonly = "readonly"></textarea>
                                    </div>
                            </div>
                        </div>
                        <div class="row divider mydivider2"></div>
                        <div class="row">
                            <div class="col-lg-12">
                                <p class="title-info-aud">Ejemplo:</p>

                            </div>
                            <div class= "col" id="cont-examples">
                                    <div class="content-files" id="content-files-pista">
                                    
                                    </div>
                            </div>
                        </div>
                        </div>
                        <div class="row d-flex justify-content-around">
                            <div class="col-12">
                                <p class="title-info-aud text-primary">Titulo:</p>
                                <span class="aud-info-span" id="aud-par-title"></span>
                            </div>
                            <div class="col-12 form-group">
                                <p class="title-info-aud text-primary">Parrafo:</p>
                                <textarea class="form-control" id="aud-par-body" rows ="5" readonly="readonly"></textarea>
                            </div>
                        </div>
                        <div class="row divider mydivider2"></div>
                        <div class="row">
                            <div class="col-lg-12">
                                <p class="title-info-aud">Ejemplos:</p>
                            </div>
                            <div class= "col" id="cont-examples">
                                    <div class="content-files" id="content-files-problem">
                                    
                                    </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 d-flex justify-content-center" id="content-file-principal">
                            </div>
                        </div>
                        <div class="collapse" id="collapsePrevious">
                            <div class="row d-flex justify-content-around">
                                    <div class="col-lg-12">
                                        <p class="title-info-aud">Evidencias Previas:</p>
                                    </div>
                                    <div class= "col-lg-12">
                                        <table class="table table-sm table-bordered">
                                            <thead>
                                                <tr>
                                                <th scope="col">Imagen</th>
                                                <th scope="col">Descripcion</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tbody-evidenciasprev">

                                            </tbody>
                                        </table>
                                    </div>
                            </div>
                        </div>
                        <div class="row divider mydivider"></div>
                        <div class="row">
                            <div class="col-lg-6">
                            Respuesta:
                                    <div class="checkbox-group">
                                        <label for="yes" style = "margin-right: 10px;">Sí</label>
                                        <input type="radio" id="yes" name="option" value="yes">

                                        <label for="no" style = "margin-right: 10px;">No</label>
                                        <input type="radio" id="no" name="option" value="no">
                                    </div>
                            </div>
                            <div class="col-lg-6">
                            Acciones: 
                                <div>
                                <button type="button" class="btn btn-primary" id="btn-evidencia"  data-toggle="collapse" data-target="#collapseEvidencia" aria-expanded="false" aria-controls="collapseEvidencia" disabled>Evidencia</button>
                                <button type="button" class="btn btn-primary" id="btn-tarea"  data-toggle="collapse" data-target="#collapseTarea" aria-expanded="false" aria-controls="collapseTarea" disabled>Tarea</button>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 d-flex justify-content-center" id="content-file-principal">
                            </div>
                        </div>
                        <div class="row">
                            <div class= "col">
                                <div class="collapse" id="collapseEvidencia">
                                    <div class="card card-body">
                                        <div class="form-group">
                                            <label class="label" for="evidencias-msj">Motivo Evidencia</label>
                                            <input type="text" class="form-control" name="evidencias-msj" id="evidencias-msj" placeholder = "Escribe ">
                                            <label class="label" for="evidencias-archivo">Adjuntos</label>
                                            <input type="file" class="form-control" name="evidencias-archivo" id="evidencias-archivo" multiple  accept="image/png, image/jpeg" capture="camera">
                                            <button class = "btn btn-primary form-control" id= "btn-uploadEvi">Subir</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class = "col">
                                <div class="collapse" id="collapseTarea">
                                    <button class = "btn btn-primary" id = "btn-addTask" data-toggle="collapse" data-target="#collapseAddTarea" aria-expanded="false" aria-controls="collapseAddTarea" onclick="$('#collapseTarea').collapse('hide');"><i class="fa fa-plus-circle" aria-hidden="true"></i> Añadir Tarea</button>
                                    <div class="card card-body">
                                        <table class="table table-sm table-bordered">
                                            <thead>
                                                <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Tarea</th>
                                                <th scope="col">Categorias</th>
                                                <th class="text-center" scope="col">Detalles</th>
                                                <th class="text-center" scope="col">Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tbody-tareas">
                                            
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                        </div>
                        </div>
                        <div class="row">
                            <div class= "col">
                                <div class="collapse" id="collapseAddTarea">
                                    <div class="card card-body">
                                        <div class="row ">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label class="label" for="name">Tarea a crear:</label>
                                                    <input type="text" class="form-control" name="agrega-tarea" id="agrega-tarea" placeholder= "Escribe en que consiste la tarea">   
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row divider mydivider2 my-3"></div>
                                            <div class="row">
                                                <div class="col-3">
                                                    <div class="form-group">
                                                        <label class="label" for="name">Importancia</label>
                                                        <select name="tarea-importancia" id="tarea-importancia">
                                                            <option value="1">Alta</option>
                                                            <option value="2">Media</option>
                                                            <option value="3">Baja</option>
                                                        </select>   
                                                    </div>
                                                </div>
                                                <div class="col-5">
                                                    <div class="form-group">
                                                        <label class="label" for="name">Categoria</label>
                                                        <select name="tarea-categoria" id="tarea-categoria">
                                                            <option value="1">TICKET - SISTEMAS</option>
                                                            <option value="2">DESVIACIONES - EHS</option>
                                                            <option value="3">REQUISICIONES - COMPRAS</option>
                                                            <option value="4">ACTIVIDAD PARA EL AREA</option>
                                                            <option value="5">SOLICITUD A LIMPIEZA</option>
                                                            <option value="6">SOLICITUD A INFRAESTRUCTURA</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class= "col-4">
                                                    <button type="button" class="btn btn-primary" id="btn-agregaTarea">Agregar Tarea</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </div>
                    <div class="modal-footer" id="modal-par-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="closeModal('modalAuditoria')">Cerrar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="closeModal('modalAuditoria')">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!--     <div class="modal fade" id="modalPista" tabindex="-1" role="dialog" aria-labelledby="modalPista" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="pista-title" id="exampleModalLongTitle">Pista </h5>

                    </div>
                    <div class="modal-body">
                        <div class="row d-flex justify-content-around">
                            <div class="col-12">

                                <span class="aud-info-span" id="aud-pista-title"></span>
                            </div>
                            <div class="col-12">
                                
                                <div class="form-group">
                                        <label for="exampleFormControlTextarea1"></label>
                                        <textarea class="form-control" id="aud-pista-body" rows="6"></textarea>
                                    </div>
                            </div>
                        </div>
                        <div class="row divider mydivider2"></div>
                        <div class="row">
                            <div class="col-lg-12">
                                <p class="title-info-aud">Ejemplo:</p>

                            </div>
                            <div class= "col" id="cont-examples">
                                    <div class="content-files" id="content-files-pista">
                                    
                                    </div>
                            </div>
                        </div>
                        
                    <div class="modal-footer" id="modal-par-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="closeModal('modalPista')">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    


    <script src="js/jquery/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap/bootstrap.js"></script>
    <script src="js/sweetalert/sweetalert.js"></script>
    <script src="js/main.js"></script>
    <script src="js/frontend/principal.js"></script>



    <script>
        
        var quincena = getFortnight();
        //document.getElementById("audit-quincena").innerHTML = quincena;
        document.getElementById("audit-quincena").value = quincena;

        function updateFortnight(){
            var quincena = getFortnight();
           // document.getElementById("audit-quincena").innerHTML = quincena;
            document.getElementById("audit-quincena").value = quincena;
        }

        timer = setInterval("updateFortnight()", 79200000);
        document.write(timer)

        var fecha = setDate();
        document.getElementById("audit-fecha").value = fecha;
    

        // Llamar a la función checkSessionTimeout con el tiempo de inactividad deseado (en minutos) para finalizar sesiones por inactividad
        checkSessionTimeout(30);

    </script>
</body>
</html>