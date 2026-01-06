
<?php
header('Content-Type: application/json');
include_once "../clases/respuestas.php";

$resp = new respuestas();
$resultado = $resp->guardaCalificacion($_POST["audFolio"]);
echo json_encode($resultado);

