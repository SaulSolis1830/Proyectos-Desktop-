<?php
    //include_once "../../clases/archivos.php";
    include_once "../../clases/archivos.php";

    $archivo = new archivos();
        $archivo -> uploadExample($_POST['id'], $_POST['tipo'], $_POST['desc']);

