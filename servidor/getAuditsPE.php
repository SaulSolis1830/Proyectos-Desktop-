<?php
session_start();
include_once "../clases/auditoria.php";
include_once "../clases/empleado.php";

$id = $_SESSION['user'][1];

$aud = new auditoria();
$emp = new empleado();

    $correo = $emp -> getEmailById($id);

    $aud -> getAuditsPE($correo);
