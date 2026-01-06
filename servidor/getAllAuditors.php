<?php

    include_once "../clases/empleado.php";
    $empleado = new empleado();
    $result = $empleado -> getAuditores("auditorias");

    echo json_encode ($result);