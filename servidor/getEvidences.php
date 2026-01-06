<?php
    include_once "../clases/evidencias.php";

    $e = new evidencias();
    $e -> getEvidenciasbyAudit($_POST['aud-id']);