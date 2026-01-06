<?php
    session_start();
    include_once "clases/interfaz.php";

    if (!isset($_SESSION['user'])) {
        header('location: index.php');
    }

    $usuario = $_SESSION['user'][0];
    $tipo = strval($_SESSION['user'][1]);
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schott Pharma - LEAN 5S's Audits</title>

    <link rel="stylesheet" href="css/bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/estilos/estilos.css">
     <!-- Fontawesome -->
    <link rel="stylesheet" href="css/fontawesome/css/all.css">    

    <!-- favicon -->
	<link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">

    <style>
        #grafica-principal{
            max-height: 750px;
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
            <?php echo $menu;?>
        </ul>
    </nav>
<div class="container-fluid container-stadistics">
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        Areas
                        <button class="btn btn-sm btn-outline-primary btn-max" id="btn-addarea" data-bs-toggle="modal" data-bs-target="#modalAgregaArea" onclick= "AbrirModalArea();">
                            <i class="fas fa-plus" aria-hidden="true"></i>
                        </button>
                    </div>
                        <div class="card-body">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                    <th scope="col">Area</th>
                                    <th scope="col">Detalles</th>
                                    <th scope="col">Correo Punta de Estrella</th>
                                    <th class="text-center" scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-areas">
                                
                                </tbody>
                            </table>
                        </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        Subcategorias
                        <button class="btn btn-sm btn-outline-primary btn-max" id="btn-addarea" data-bs-toggle="modal" data-bs-target="#modalAgregaSubCat" onclick= "AbrirModalSubCat();">
                            <i class="fas fa-plus" aria-hidden="true"></i>
                        </button>
                    </div>
                        <div class="card-body">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                    <th scope="col">Subcategoria</th>
                                    <th scope="col">Area a la que pertenece</th>
                                    <th class="text-center" scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-subcategorias">
                                
                                </tbody>
                            </table>
                        </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        Categorias
                        <button class="btn btn-sm btn-outline-primary btn-max" id="btn-addcategoria"  onclick= "AbrirModalCategoria();">
                            <i class="fas fa-plus" aria-hidden="true"></i>
                        </button>
                    </div>
                        <div class="card-body">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                    <th scope="col">Nombre Auditoria</th>
                                    <th scope="col">Descripcion</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-categorias">
                                
                                </tbody>
                            </table>
                        </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        Preguntas
                        <button class="btn btn-sm btn-outline-primary btn-max" id="btn-addpregunta"  onclick= "AbrirModalPregunta();">
                            <i class="fas fa-plus" aria-hidden="true"></i>
                        </button>
                    </div>
                        <div class="card-body">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                    <th scope="col">Titulo</th>
                                    <th scope="col">Cuerpo</th>
                                    <th scope="col">Correcto</th>
                                    <th scope="col">Grupo</th>
                                    <th scope="col">Categoria</th>
                                    <th class="text-center" scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-preguntas">
                                
                                </tbody>
                            </table>
                        </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        Usuarios
                        <button class="btn btn-sm btn-outline-primary btn-max" id="btn-addusuario"  onclick= "AbrirModalUsuarios();">
                            <i class="fas fa-plus" aria-hidden="true"></i>
                        </button>
                    </div>
                        <div class="card-body">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                    <th scope="col">Iniciales</th>
                                    <th scope="col">Nomina</th>
                                    <th scope="col">Rol</th>
                                    <th class="text-center" scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-usuario">
                                    
                                </tbody>
                            </table>
                        </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalAgregaArea" tabindex="-1" role="dialog" aria-labelledby="modalAgregaArea" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">Agregar Area :</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true" class='fas fa-window-close'></span>
                            </button>
                        </div>
                <div class="modal-body">
                    <form id="modal-form" name="modal-form" class="contactForm"> 
                        <div class="row d-flex justify-content-around">
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="label" for="name">Nombre</label>
                                    <input type="text" class="form-control" name="agrega-areanombre" id="agrega-areanombre" placeholder= "Ingresa el nombre del Area">   
                                </div>
                            </div>
                        </div>
                        <div class="row divider mydivider2 my-3"></div>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="label" for="name">Detalles</label>
                                    <input type="text" class="form-control" name="agrega-areadetalles" id="agrega-areadetalles" placeholder = "Ejemplo; V01, V02, V03">   
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="label" for="name">Correo</label>
                                    <input type="email" class="form-control" name="agrega-areacorreo" id="agrega-areacorreo" placeholder = "Correo de encargado del area">   
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                    <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="btn-agregaArea" onclick = "añadirArea();">Agregar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
        <div class="modal fade" id="modalAgregaSubCat" tabindex="-1" role="dialog" aria-labelledby="modalAgregaSubCat" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">Agregar Subcategoria :</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true" class='fas fa-window-close'></span>
                            </button>
                        </div>
                <div class="modal-body">
                    <form id="modal-form" name="modal-form" class="contactForm"> 
                        <div class="row d-flex justify-content-around">
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="label" for="name">Descripcion</label>
                                    <input type="text" class="form-control" name="agrega-subnombre" id="agrega-subnombre" placeholder= "Ingresa el nombre de la subcategoria">   
                                </div>
                            </div>
                        </div>
                        <div class="row divider mydivider2 my-3"></div>
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="label" for="name">Area a la que pertenece</label>
                                    <select class="form-select" aria-label="Default select example" name="Seleccion de area" id="modal-selarea">
                                        
                                    </select>  
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                    <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="btn-agregaSubCat" onclick = "añadirSubCat();">Agregar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modalEditaSubCat" tabindex="-1" role="dialog" aria-labelledby="modalEditaSubCat" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">Editar Subcategoria: <span id="subcat-folio-m">XXXX</span></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true" class='fas fa-window-close'></span>
                            </button>
                        </div>
                <div class="modal-body">
                    <form id="modal-form" name="modal-form" class="contactForm"> 
                        <div class="row d-flex justify-content-around">
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="label" for="name">Descripcion</label>
                                    <input type="text" class="form-control" name="edita-subnombre" id="edit-subnombre" placeholder= "Ingresa el nombre de la subcategoria">   
                                </div>
                            </div>
                        </div>
                        <div class="row divider mydivider2 my-3"></div>
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="label" for="name">Area a la que pertenece</label>
                                    <select class="form-select" aria-label="Default select example" name="Seleccion de area" id="edit-selcat">
                                        
                                    </select>  
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                    <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="btn-editSubCat">Modificar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modalAgregaUsuario" tabindex="-1" role="dialog" aria-labelledby="modalAgregaUsuario" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">Agregar Usuario :</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true" class='fas fa-window-close'></span>
                            </button>
                        </div>
                <div class="modal-body">
                    <form id="modal-form" name="modal-form" class="contactForm"> 
                        <div class="row d-flex justify-content-around">
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="label" for="name">Iniciales</label>
                                    <input type="text" class="form-control" name="agrega-useriniciales" id="agrega-useriniciales" placeholder= "Ingresa las iniciales del usuario" maxlength="4" oninput="this.value = this.value.toUpperCase();">   
                                </div>
                            </div>
                        </div>
                        <div class="row divider mydivider2 my-3"></div>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="label" for="name">Nomina</label>
                                    <input type="text" class="form-control" name="agrega-usernomina" id="agrega-usernomina" placeholder="Ingresa el número de nómina del usuario" maxlength="4" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 4);">   
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="label" for="name">Rol</label>
                                    <select name="agrega-userrol" class="form-control" id="agrega-userrol">
                                        <option value="admin">ADMINISTRADOR</option>
                                        <option value="auditor">AUDITOR</option>
                                        <option value="pestrella">PUNTA DE ESTRELLA</option>
                                    </select> 
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                    <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="btn-agregaArea" onclick = "añadirUsuario();">Agregar</button>
                    </div>
                </div>
            </div>
        </div>
<div class="modal fade" id="modalEditArea" tabindex="-1" role="dialog" aria-labelledby="modalEditArea" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Editar Area : <span id="area-folio-m">XXXX</span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class='fas fa-window-close'></span>
                </button>
            </div>
        <div class="modal-body">
            <form id="modal-form" name="modal-form" class="contactForm"> 
                <div class="row d-flex justify-content-around">
                    <div class="col-12">
                        <div class="form-group">
                            <label class="label" for="name">Nombre</label>
                            <input type="text" class="form-control" name="edit-areanombre" id="edit-areanombre">   
                        </div>
                    </div>
                </div>
                    <div class="row divider mydivider2 my-3"></div>
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label class="label" for="name">Detalles</label>
                            <input type="text" class="form-control" name="edit-areadetalles" id="edit-areadetalles">   
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label class="label" for="name">Correo Punta de Estrella</label>
                            <input type="email" class="form-control" name="edit-areacorreo" id="edit-areacorreo">   
                        </div>
                    </div>
                </div>
            </form>
        </div>
            <div class="modal-footer">
            <button type="button" class="btn btn-primary" id="btn-editArea">Modificar</button>
            </div>
        </div>
    </div>
</div>

        <div class="modal fade" id="modalEditCat" tabindex="-1" role="dialog" aria-labelledby="modalEditCat" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">Editar Categoria : <span id="cat-folio-m">XXXX</span></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true" class='fas fa-window-close'></span>
                            </button>
                        </div>
                <div class="modal-body">
                    <form id="modal-form" name="modal-form" class="contactForm"> 
                        <div class="row d-flex justify-content-around">
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="label" for="name">Nombre</label>
                                    <input type="text" class="form-control" name="edit-catname " id="edit-catname">   
                                </div>
                            </div>
                        </div>
                        <div class="row divider mydivider2 my-3"></div>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="label" for="name">Descripción</label>
                                    <input type="text" class="form-control" name="edit-catdesc" id="edit-catdesc">   
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="label" for="name">Correo</label>
                                    <input type="email" class="form-control" name="edit-areacorreo" id="edit-areacorreo">   
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                    <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="btn-editArea">Modificar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalAgregaCategoria" tabindex="-1" role="dialog" aria-labelledby="modalAgregaCategoria" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Agregar Categoria</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class='fas fa-window-close'></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row d-flex justify-content-around">
                            <div class="col-12">
                                <p class="title-info-aud ">Nombre:</p>
                                <input type="text" class="form-control" name="add-catname" id="add-catname">
                            </div>
                            <div class="col-12">
                                <p class="title-info-aud ">Descripcion:</p>
                                <input type="text" class="form-control" name="add-catdesc" id="add-catdesc">
                            </div>
                        </div>
                        
                        
                    </div>
                    <div class="modal-footer" id="modal-par-footer">
                        <button type="button" class="btn btn-primary" id="btn-addCat" onclick="añadirCat();" data-dismiss="modal">Agregar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modalEditaPregunta" tabindex="-1" role="dialog" aria-labelledby="modalEditaPregunta" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Modificar Pregunta</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class='fas fa-window-close'></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row d-flex justify-content-around">
                            <div class="col-12">
                                <p class="title-info-aud ">Titulo:</p>
                                <input type="text" class="form-control" name="edit-partitulo" id="edit-partitulo">
                            </div>
                            <div class="col-12">
                                    <div class="form-group">
                                        <label for="exampleFormControlTextarea1">Pregunta</label>
                                        <textarea class="form-control" id="edit-parbody" rows="6"></textarea>
                                    </div>
                            </div>
                        </div>
                        <div class="row divider mydivider2"></div>
                        <div class="row">
                            <div class="col-lg-12 d-flex justify-content-center" id="content-file-principal">
                            </div>
                        </div>
                        <div class="row divider mydivider"></div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class = "m-2">
                                            <label class="label form-group" for="opcion">Respuesta correcta</label>
                                            <select name="opcion" class="form-control" id="edit-option">
                                                <option value="1">SI</option>
                                                <option value="0">NO</option>
                                            </select>  
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="m-2">
                                            <label class="label form-group" for="grupo">Selecciona grupo</label>
                                            <select name="grupo" class="form-control" id="edit-grupo">
                                                <option value="1">S1 - Seleccionar</option>
                                                <option value="2">S2 - Organizar</option>
                                                <option value="3">S3 - Limpieza</option>
                                                <option value="4">S4 - Estandarizar</option>
                                                <option value="5">S5 - Sostener</option>
                                            </select>   
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12 d-flex justify-content-center" id="content-file-principal">
                                </div>
                            </div>
                            <div>
                    </div>
                        <div class="modal-footer" id="modal-par-footer">
                            <button type="button" class="btn btn-primary" id="btnEditPar" >Modificar</button>
                        </div>
                </div>
            </div>
        </div>
    </div>
        <div class="modal fade" id="modalAgregaPregunta" tabindex="-1" role="dialog" aria-labelledby="modalAgregaPregunta" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Agregar Pregunta</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class='fas fa-window-close'></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row d-flex justify-content-around">
                            <div class="col-12">
                                <p class="title-info-aud ">Titulo:</p>
                                <input type="text" class="form-control" name="add-partitulo" id="add-partitulo">
                            </div>
                            <div class="col-12">
                                    <div class="form-group">
                                        <label for="exampleFormControlTextarea1">Pregunta</label>
                                        <textarea class="form-control" id="add-parbody" rows="6"></textarea>
                                    </div>
                            </div>
                        </div>
                        <div class="row divider mydivider2"></div>
                        <div class="row">
                            <div class="col-lg-12 d-flex justify-content-center" id="content-file-principal">
                            </div>
                        </div>
                        <div class="row divider mydivider"></div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class = "m-2">
                                            <label class="label form-group" for="opcion">Respuesta correcta</label>
                                            <select name="opcion" class="form-control" id="add-paroption">
                                                <option value="1">SI</option>
                                                <option value="0">NO</option>
                                            </select>  
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="m-2">
                                            <label class="label form-group" for="grupo">Selecciona grupo</label>
                                            <select name="grupo" class="form-control" id="add-pargrupo">
                                                <option value="1">S1 - Seleccionar</option>
                                                <option value="2">S2 - Organizar</option>
                                                <option value="3">S3 - Limpieza</option>
                                                <option value="4">S4 - Estandarizar</option>
                                                <option value="5">S5 - Sostener</option>
                                            </select>   
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12 d-flex justify-content-center" id="content-file-principal">
                                </div>
                            </div>
                            <div>
                    </div>
                        <div class="modal-footer" id="modal-par-footer">
                            <button type="button" class="btn btn-primary" onclick="añadirPregunta();">Añadir</button>
                        </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalAgregaEjemplo" tabindex="-1" role="dialog" aria-labelledby="modalAgregaEjemplo" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Agregar Ejemplo</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class='fas fa-window-close'></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class= "col" id="cont-examples">
                                    <div class="content-files" id="content-files-problem">
                                    
                                    </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class= "col">
                                
                                    <div class="card card-body">
                                        <div class= "col" id="cont-examples">
                                        <div class="content-files" id="content-files-problem">
                                        
                                        </div>
                                    </div>
                                        <div class="form-group">
                                            <label class="label" for="ejemplo-desc-l">Descripcion Ejemplo</label>
                                            <input type="text" class="form-control" name="ejemplo-desc" id="ejemplo-desc" placeholder = "Escribe una descripcion para el ejemplo">
                                                <div class="m-2">
                                                    <label class="label" for="name">Tipo</label>
                                                    <select name="tipo-ejemplo" class="form-control" id="tipo-ejemplo">
                                                        <option value="INCORRECTO">INCORRECTO</option>
                                                        <option value="CORRECTO">CORRECTO</option>
                                                    </select>   
                                                </div>
                                            <label class="label" for="ejemplo-archivo">Adjuntos</label>
                                            <input type="file" class="form-control" name="ejemplo-archivo" id="ejemplo-archivo" multiple  accept="image/png, image/jpeg">
                                        </div>
                                    </div>
                                
                            </div>
                        </div>
                    </div> 
                            <div>
                    </div>
                        <div class="modal-footer" id="modal-par-footer">
                            <button type="button" class="btn btn-primary" id="btnAñadeEjemplo">Añadir Evidencia</button>
                        </div>
                </div>
            </div>
        </div>
    </div>

        


    <script src="js/jquery/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap/bootstrap.js"></script>
    <script src="js/sweetalert/sweetalert.js"></script>
    <script src="js/frontend/configuracion.js"> </script>
</body>
</html>