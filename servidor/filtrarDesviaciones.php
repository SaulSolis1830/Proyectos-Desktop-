<?php
    include_once "../clases/desviaciones.php";
    $estatus = $_POST['buscar-estatus'];
    $mes = $_POST['buscar-mes'];
    $depto = $_POST['buscar-depto'];

    $desv = new desviaciones();
    $resultado = $desv -> filterDeviations($estatus,$mes,$depto);
    echo json_encode ($resultado);
?>