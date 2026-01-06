<?php
    include_once ("../clases/desviaciones.php");

    $desv = new desviaciones();
    $desv = $desv -> getDeviationInfo($_POST['desv-id']);
    echo json_encode ($desv);