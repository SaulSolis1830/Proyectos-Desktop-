<?php   
    session_start();
    include_once "../clases/desviaciones.php";
    
    $desviacion = new desviaciones();
    $empleado = new empleado();
    
    if(!isset($_POST['filtro-departamento'])){
        $deptoId = $empleado -> getDeptoId($_SESSION['usuario'][1]);
    }else{
        $deptoId = $_POST['filtro-departamento'];
    }

    $result = $desviacion -> getDeviatonsByDepartment($deptoId);
    echo json_encode ($result);

    