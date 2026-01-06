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
    <title>Planeacion</title>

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
    <div class="container">
        <div class="card">
            <div class="card-header">
                Plan Auditorias
                    <select class="form-select" id="select-aud-year" aria-label="Default select example">
                        <option value="2024">2024</option>
                        <option value="2025" selected>2025</option>
                        <option value="2026">2026</option>
                        <option value="2027">2027</option>
                    </select>
                <button class="btn btn-sm btn-outline-primary btn-max" onclick="addPlan();">
                            <i class="fas fa-plus" aria-hidden="true"></i>
                </button>
                <!-- <button class="btn btn-sm btn-outline-primary btn-max" onclick="viewTable();">
                            <i class="fas fa-table" aria-hidden="true"></i>
                </button> -->
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-3">

                    </div>
                </div>
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                        <th scope="col">Categoria</th>
                        <th scope="col">Quincena</th>
                        <th scope="col">Auditor</th>
                        <th scope="col">Area</th>
                        <th scope="col">Estado</th>
                        <th class="text-center" scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-planauditorias">
                       
                    </tbody>
                </table>
            </div>
        </div>

        <div class="modal fade" id="modalAddPlan" tabindex="-1" role="dialog" aria-labelledby="modalAddPlan" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">Añadir Plan : <span id="plan-ano-m">XXXX</span></h5>
                            <div class="mx-4">
                                <p class="title-info-dev">Categoria:</p>
                                <select class="form-select" aria-label="Default select example" name="Seleccion de categoria" id="modal-selcat">

                                </select>
                            </div>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true" class='fas fa-window-close'></span>
                            </button>
                        </div>
                <div class="modal-body">
                    <form id="modal-form" name="modal-form" class="contactForm"> 
                        <div class="row d-flex justify-content-around">
                            
                            <div class="col-5">
                                <p class="title-info-dev">Area:</p>
                                <select class="form-select" aria-label="Default select example" name="Seleccion de categoria" id="modal-selarea">
                                    
                                </select>
                            </div>
                            <div class="col-7">
                                <p class="title-info-dev">Subcategoria:</p>
                                <select class="form-select" aria-label="Default select example" name="Seleccion de subcategoria" id="modal-selsubcat">
                                    
                                </select>
                            </div>
                        </div>
                        <div class="row divider mydivider2 my-3"></div>
                        <div class="row">
                            <div class="col-4">
                                            <div class="form-group">
                                                <label class="label p-2" for="modal-form">Auditor: </label>
                                                <select class="form-select" aria-label="Default select example" name="Seleccion de auditor" id="modal-selaud">

                                                </select>
                                            </div>
                            </div>
                            <div class="col-3">
                                            <div class="form-group">
                                                <label class="label p-2" for="modal-form">Quincena: </label>
                                                <!--input type="number" class="form-control text-primary p-2" name="modal-quincena" id="modal-quincena" min="1" max="24"-->
                                                <select class="form-select" aria-label="Default select example" name="Seleccion de quincena" id="modal-selquincena">
                                                
                                                </select>
                                            </div>
                            </div>
                            <div class="col-5">
                                                <div class="form-group">
                                                    <!--label class="label p-2" id="det-quincena" for="modal-form">Detalles Quincena: </label-->
                                                    <input type="text" class="form-control text-primary p-2" name="modal-detquincena" id="modal-detquincena" disabled>
                                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                    <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="btn-addToPlan" onclick ="addToPlan();">Añadir</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalEditPlan" tabindex="-1" role="dialog" aria-labelledby="modalEditPlan" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">Editar Plan : <span id="plan-folio-m">XXXX</span></h5>
                            <div class="mx-4">
                                <p class="title-info-dev">Categoria:</p>
                                <select class="form-select" aria-label="Default select example" name="Seleccion de categoria" id="edit-selcat">
                                </select>
                            </div>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true" class='fas fa-window-close'></span>
                            </button>
                        </div>
                <div class="modal-body">
                    <form id="modal-form" name="modal-form" class="contactForm"> 
                        <div class="row d-flex justify-content-around">
                            
                            <div class="col-6">
                                <p class="title-info-dev">Area:</p>
                                <select class="form-select" aria-label="Default select example" name="Seleccion de categoria" id="edit-selarea">
                                    
                                </select>
                            </div>
                            <div class="col-6">
                                <p class="title-info-dev">Subcategoria:</p>
                                <select class="form-select" aria-label="Default select example" name="Seleccion de subcategoria" id="edit-selsubcat">
                                    
                                </select>
                            </div>
                        </div>
                        <div class="row divider mydivider2 my-3"></div>
                        <div class="row">
                            <div class="col-4">
                                            <div class="form-group">
                                                <label class="label p-2" for="edit-form">Auditor: </label>
                                                <select class="form-select" aria-label="Default select example" name="Seleccion de auditor" id="edit-selaud">

                                                </select>
                                            </div>
                            </div>
                            <div class="col-3">
                                            <div class="form-group">
                                                <label class="label p-2" for="edit-form">Quincena: </label>
                                                <!--input type="number" class="form-control text-primary p-2" name="modal-quincena" id="modal-quincena" min="1" max="24"-->
                                                <select class="form-select" aria-label="Default select example" name="Seleccion de quincena" id="edit-selquincena">
                                                
                                                </select>
                                            </div>
                            </div>
                            <div class="col-5">
                                                <div class="form-group">
                                                    <!--label class="label p-2" id="det-quincena" for="modal-form">Detalles Quincena: </label-->
                                                    <input type="text" class="form-control text-primary p-2" name="edit-detquincena" id="edit-detquincena" disabled>
                                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                    <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="btn-editPlan">Modificar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalShowPlan" tabindex="-1" role="dialog" aria-labelledby="modalShowPlan" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">Resultados : <span id="result-folio-m">XXXX</span></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true" class='fas fa-window-close'></span>
                            </button>
                        </div>
                <div class="modal-body">
                    <form id="modal-form" name="modal-form" class="contactForm"> 
                        <div class="row d-flex justify-content-around">
                            <div class="col-6">
                                <p class="title-info-dev">Categoria:</p>
                                <select class="form-select" aria-label="Default select example" name="Seleccion de categoria" id="edit-selcat">

                                </select>
                            </div>
                            <div class="col-6">
                                <p class="title-info-dev">Area:</p>
                                <select class="form-select" aria-label="Default select example" name="Seleccion de categoria" id="edit-selarea">
                                    
                                </select>
                            </div>
                        </div>
                        <div class="row divider mydivider2 my-3"></div>
                        <div class="row">
                            <div class="col-4">
                                            <div class="form-group">
                                                <label class="label p-2" for="edit-form">Auditor: </label>
                                                <select class="form-select" aria-label="Default select example" name="Seleccion de auditor" id="edit-selaud">

                                                </select>
                                            </div>
                            </div>
                            <div class="col-3">
                                            <div class="form-group">
                                                <label class="label p-2" for="edit-form">Quincena: </label>
                                                <!--input type="number" class="form-control text-primary p-2" name="modal-quincena" id="modal-quincena" min="1" max="24"-->
                                                <select class="form-select" aria-label="Default select example" name="Seleccion de quincena" id="edit-selquincena">
                                                
                                                </select>
                                            </div>
                            </div>
                            <div class="col-5">
                                                <div class="form-group">
                                                    <!--label class="label p-2" id="det-quincena" for="modal-form">Detalles Quincena: </label-->
                                                    <input type="text" class="form-control text-primary p-2" name="edit-detquincena" id="edit-detquincena" disabled>
                                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                    <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="btn-editPlan">Modificar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalShowTable" tabindex="-1" role="dialog" aria-labelledby="modalShowTable" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">Plan de Auditorias</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true" class='fas fa-window-close'></span>
                            </button>
                        </div>
                <div class="modal-body">
                    <form id="modal-form" name="modal-form" class="contactForm"> 
                        <div class="row d-flex justify-content-around">
                            <div class="col-12">
                            <table class="">
                                <thead>
                                    <tr>
                                    <th></th>
                                    <th>Octubre</th>
                                    <th>Noviembre</th>
                                    <th>Diciembre</th>
                                    <th>Enero</th>
                                    <th>Febrero</th>
                                    <th>Marzo</th>
                                    <th>Abril</th>
                                    <th>Mayo</th>
                                    <th>Junio</th>
                                    <th>Julio</th>
                                    <th>Agosto</th>
                                    <th>Septiembre</th>
                                    </tr>
                                    <tr>
                                    <th></th>
                                    <th></th>
                                    <th>1</th>
                                    <th>2</th>
                                    <th>3</th>
                                    <th>4</th>
                                    <th>5</th>
                                    <th>6</th>
                                    <th>7</th>
                                    <th>8</th>
                                    <th>9</th>
                                    <th>10</th>
                                    <th>11</th>
                                    <th>12</th>
                                    <th>1</th>
                                    <th>2</th>
                                    <th>3</th>
                                    <th>4</th>
                                    <th>5</th>
                                    <th>6</th>
                                    <th>7</th>
                                    <th>8</th>
                                    <th>9</th>
                                    <th>10</th>
                                    <th>11</th>
                                    <th>12</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-tablaplan">
                                
                                </tbody>
                            </table>
                            </div>
                        </div>
                        <div class="row divider mydivider2 my-3"></div>
                        <div class="row">
                            <div class="col-4">
                                            <div class="form-group">
                                                <label class="label p-2" for="edit-form">Auditor: </label>
                                                <select class="form-select" aria-label="Default select example" name="Seleccion de auditor" id="edit-selaud">

                                                </select>
                                            </div>
                            </div>
                            <div class="col-3">
                                            <div class="form-group">
                                                <label class="label p-2" for="edit-form">Quincena: </label>
                                                <!--input type="number" class="form-control text-primary p-2" name="modal-quincena" id="modal-quincena" min="1" max="24"-->
                                                <select class="form-select" aria-label="Default select example" name="Seleccion de quincena" id="edit-selquincena">
                                                
                                                </select>
                                            </div>
                            </div>
                            <div class="col-5">
                                                <div class="form-group">
                                                    <!--label class="label p-2" id="det-quincena" for="modal-form">Detalles Quincena: </label-->
                                                    <input type="text" class="form-control text-primary p-2" name="edit-detquincena" id="edit-detquincena" disabled>
                                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                    <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="btn-editPlan">Modificar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        
        </div>
        <div style='border-style: 1px solid #005abb;'></div>
        <script src="js/jquery/jquery-3.3.1.min.js"></script>
        <script src="js/bootstrap/bootstrap.js"></script>
        <script src="js/sweetalert/sweetalert.js"></script>
        <script src="js/main.js"></script>
        <script src="js/frontend/planeacion.js"></script>

        <script>
            $(document).ready(function(){	
                getAreas();
                getAuditores();
                getCategorias();
                llenaQuincenas();
                getAllAudits();
                
                modselquincena.addEventListener('change', () => {
                    getQuincenaRange(modselquincena.value, selaudyear.value);
                    evaluarPlan();
                });

                editselquincena.addEventListener('change', () => {
                    evaluarPlanEdit();
                });

                modselarea.addEventListener('change', () => {
                    getSubcategorias(modselarea.value);
                    evaluarPlan();
                });

                editselarea.addEventListener('change', () => {
                    getSubcatedit(editselarea.value);
                    evaluarPlanEdit();
                });

                modselaud.addEventListener('change', () => {
                    evaluarPlan();
                });

                editselaud.addEventListener('change', () => {
                    evaluarPlanEdit();
                });

                modselcat.addEventListener('change', () => {
                    evaluarPlan();
                });

                editselcat.addEventListener('change', () => {
                    evaluarPlanEdit();
                });

                modalselsubcat.addEventListener('change', () => {
                    evaluarPlan();
                });

                editselsubcat.addEventListener('change', () => {
                    evaluarPlanEdit();
                });

               var fecha = setDate();
               
            })
        </script>
</body>
</html>