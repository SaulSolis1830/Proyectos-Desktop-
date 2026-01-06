<?php
    session_start ();
    include_once 'clases/empleado.php';
    $empleado = new empleado();
    $con = new conexion();

    $empleados = $con -> conexionSchott();
    // $desviacion = $con -> conexionDesviacion();

    $user_id = $_SESSION['usuario'][1];
    $depto_id = $empleado -> getDeptoId ($user_id);

    $commonValue = $depto_id;
    

    $query = "SELECT D.desv_id AS ID, D.desv_obsv AS Observador ,D.desv_desc AS Descripcion, D.desv_area_obsv ,E.EMP_NOMBRE As Responsable, D.fecha_reporte As FECHA 
    FROM [SCHOTT_TEST].[dbo].[EMPLEADO] AS E INNER JOIN [DESVIACIONES].[dbo].[desviaciones] AS D ON E.Emp_Iniciales COLLATE SQL_Latin1_General_CP1_CI_AS = D.desv_resp COLLATE SQL_Latin1_General_CP1_CI_AS
    WHERE E.DeptoId = :depto";
    

    $extra_query = "";
    $querycompleta = $query.$extra_query;
    $stmt = $empleados -> prepare($querycompleta);
    
    echo $querycompleta;

    $stmt -> bindParam (':depto',$commonValue);
    
    if($estatus != ""){
        $stmt -> bindParam (':estatus',$estatus);
    }
    
    //Ejecuta el query
    $stmt -> execute ();

    $result = $stmt -> fetchAll();
    var_dump($result);
?>