<?php
    include_once "../clases/pistas.php";

    $res = new pistas();
    $res -> getPista($_POST["grupo"]);
    