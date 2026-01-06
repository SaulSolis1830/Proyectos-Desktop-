<?php
    include_once "../clases/respuestas.php";

    $res = new respuestas();
    $res -> addRespuesta($_POST["folio"], $_POST["par"], $_POST["resp"], $_POST["btn"]);
    