<?php
    include_once "../clases/desviaciones.php";

    $desv = new desviaciones();
    $result = $desv -> changeResponsible();
    echo json_encode ($result);