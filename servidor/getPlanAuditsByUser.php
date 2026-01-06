<?php
session_start();
include_once "../clases/auditplan.php";
include_once "../clases/empleado.php";
$id = $_SESSION['user'][1];
$plan = new auditplan();
$emp = new empleado();
if($_POST['nivel'] == "auditor"){
    $plan -> getPlanByAuditor($id, $_POST['ano']);
}elseif($_POST['nivel'] == "admin"){
    $plan -> getPlanAdmin($_POST['ano']);
}else{
    $correo = $emp -> getEmailById($id);
    $plan -> getPlanPE($correo, $_POST['ano']);
}
