<?php
    include_once "../clases/desviaciones.php";

    $desviacion = new desviaciones();
    $result = $desviacion -> getDeviationsByWeek();

    echo json_encode ($result);