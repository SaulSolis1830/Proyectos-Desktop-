<?php
    include_once "../clases/areas.php";

    $area = new areas();
    $area -> updateArea($_POST['id'], $_POST['nombre'], $_POST['descripcion'], $_POST['correo']);