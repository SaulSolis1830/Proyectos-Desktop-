<?php
    include_once "../clases/excepcion.php";

    $res = new excepcion();
    $res -> addExcepcion($_POST["folio"], $_POST["par"]);
    