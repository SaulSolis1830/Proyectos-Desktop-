<?php
/*     include_once "../clases/evidencias.php";
    include_once "../clases/auditoria.php";

    $e = new auditoria();
    $fecha = $e -> getDateByFolio($_POST['aud-id']);
    $area = $e -> getAreaByFolio($_POST['aud-id']);
    $subgrupo = $e -> getSubGroupByFolio($_POST['aud-id']);

    $folioPrev = $e -> getFolioPrevAudit($fecha, $area, $subgrupo);

    $evi = new evidencias();
    $evi -> getEvidenciasbyAudit($_POST['aud-id']); */

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once "../clases/auditoria.php";

    $e = new auditoria();
    $fecha = $e->getDateByFolio($_POST['aud-id']);
    $area = $e->getAreaByFolio($_POST['aud-id']);
    $subgrupo = $e->getSubGroupByFolio($_POST['aud-id']);

    if (!$fecha || !$area || !$subgrupo) {
        throw new Exception("No se pudo obtener los datos de la auditoría.");
    }

    $folioPrev = $e->getFolioPrevAudit($fecha, $area, $subgrupo);

    $e->getEvidenciasPrevAudit($folioPrev, $_POST['par']);