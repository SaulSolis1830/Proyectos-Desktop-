<?php
    include_once '../clases/desviaciones.php';

    $desv = new desviaciones();
    $result = $desv -> updateFechaCompromiso($_POST['desv-id'],$_POST['desviacion-fechaCompromiso']);
    echo json_encode($result);