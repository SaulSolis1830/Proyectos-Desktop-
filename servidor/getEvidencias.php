<?php
    include_once "../clases/evidencias.php";

    $e = new evidencias();
    $e -> getEvidenciasbyFolio($_POST['aud-id']);