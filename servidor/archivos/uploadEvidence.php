<?php
    //include_once "../../clases/archivos.php";
    include_once "../../clases/archivos.php";

    $archivo = new archivos();
        $archivo -> uploadEvidence($_POST['folio'], $_POST['par'], $_POST['men']);

