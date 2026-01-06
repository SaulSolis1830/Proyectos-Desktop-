<?php
    include_once "../clases/empleado.php";

    $empleado = new empleado();
    $empleado -> delUser($_POST['id']);