<?php
session_start();
include_once "../clases/empleado.php";
$user = new empleado();
$depto = $user -> getDeptoId($_SESSION['usuario'][1]);
$user = $user -> getUsuariosByDepartment($depto);
echo json_encode ($user);