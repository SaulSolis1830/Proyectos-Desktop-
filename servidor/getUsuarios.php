<?php
    include_once "../clases/empleado.php";

    $user = new empleado();
    $user = $user -> getUsuarios();
    echo json_encode ($user);