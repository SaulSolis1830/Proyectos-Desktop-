<?php
include_once ('areas.php');
include_once ('empleado.php');
include_once ('categorias.php');
include_once ('../correo.php');
include_once ('archivos.php');
//include_once ('evidencias.php');

class audit_plan extends conexion
{
    public function getFolio (){
        $con = parent::conexionAudits();
        $statement = $con -> prepare(
            "SELECT TOP 1 AUDIT_CAT From AUDIT_CATEGORY ORDER BY AUDIT_CAT DESC"
        );
        $statement -> execute();
        $result = $statement -> fetch();
        $id = $result[0] + 1;
        
        return $id;
    }


    public function getAuditsArea(){
        $con = parent::conexionAudits();
        $response = array();
        $statement = $con -> prepare("SELECT ID_AREA, DESC_AREA, DETAILS, SUP_MAIL_ADDRESS FROM AUDIT_AREAS WHERE IS_VISIBLE = TRUE");
        $statement->execute();
        $result = $statement -> fetchAll();
        foreach ($result as $key) {
            $datos = [
                "area" => $key["area"],
                "total" => $key["total"]
            ];
            array_push ($response,$datos);
        }

        echo json_encode ($response);
    }



    public function getAllAudits(){
        $con = parent::conexionAudits();
        $response = array();
        $statement = $con -> prepare(
            "SELECT TOP (30) * FROM desviaciones ORDER BY fecha_reporte DESC"
        );
        $statement -> execute();
        $result = $statement -> fetchAll();

        foreach ($result as $key) {


            $datos = [
                "id"            => $key["desv_id"],
                "observador"    => $key["desv_obsv"],
                "departamento"  => $key["desv_area_obsv"],
                "responsable"   => $key["desv_resp"],
                "fecha"         => $nfecha,
                "estado"        => $key["devs_stat"]
            ];
            
            array_push ($response,$datos);
        }

    }

    public function getPlanAuditsByUser($id){
   
        $con = parent::conexionAudits();

        $response = array();
        $statement =  $con -> prepare(
            "SELECT ID_AREA, CAT_NAME, DESC_AREA, STATUS, FORTNIGHT, YEAR FROM AUDIT_PLAN INNER JOIN AUDIT_AREAS ON AUDIT_PLAN.ID_AREA = AUDIT_AREAS.ID_AREA INNER JOIN AUDIT_CATEGORY ON AUDIT_PLAN.AUDIT_CAT = AUDIT_CATEGORY.AUDIT_CAT WHERE ID_USER = :user  ORDER BY ID_AUDIT DESC"
        );
        $statement -> bindParam(':user',$id);
        $statement -> execute ();

        $result = $statement -> fetchAll();

        foreach ($result as $key) {

            $datos = [
                "id" => $key["ID_AREA"],
                "categoria" => $key["CAT_NAME"],
                "cat_id" => $key["AUDIT_CAT"],
                "area" => $key["DESC_AREA"],
                "estatus" => $key["STATUS"],
                "quincena" => $key["FORTNIGHT"],
                "ano" => $key["YEAR"]
            ];
            array_push ($response,$datos);
        }
        return $response;
       /*  echo json_encode ($response); */

    }

    public function getDeviationInfo($desv_id){
        $con = parent::conexionDesviacion();
        $response = array();
        $statement = $con -> prepare(
            "SELECT * FROM desviaciones WHERE desv_id = :id"
        );
        $statement -> bindParam(':id',$desv_id);
        $statement -> execute();

        $result = $statement -> fetch();

        for ($i=0; $i < 1 ; $i++) { 
            $fecha = new DateTime($result["fecha_reporte"]);
            
            if($result["desv_fecha_comp"] != NULL){
                $fechac = new DateTime($result["desv_fecha_comp"]);
                $nfechac = $fechac -> format ('d/m/Y');
            }else{
                $nfechac = "";
            }
            
            if($result["desv_fecha_real"] != NULL){
                $fechar = new DateTime($result["desv_fecha_real"]);
                $nfechar = $fechar -> format ('d/m/Y');
            }else{
                $nfechar = "";
            }
            
            $nfecha = $fecha -> format ('d/m/Y');
                     
            $datos = [
                "id"                => $result["desv_id"],
                "observador"        => $result["desv_obsv"],
                "departamento"      => $result["desv_area_obsv"],
                "responsable"       => $result["desv_resp"],
                "fecha"             => $nfecha,
                "estado"            => $result["devs_stat"],
                "area"              => $result["desv_area"],
                "tipo"              => $result["desv_tipo"],
                "clasificacion"     => $result["desv_clas"],
                "descripcion"       => $result["desv_desc"],
                "sugerencia"        => $result["desv_sugerencias"],
                "acciones"          => $result["desv_acci"],
                "fechac"            => $nfechac,
                "fechar"            => $nfechar
            ];
            array_push ($response,$datos);
        }
       return $response;
    }

    public function createAuditoria(){
        $c = new correo();
        $a = new areas();
        $e = new empleado();
        $ar = new archivos();
        $folio = desviaciones::getFolio();
        $con = parent::conexionDesviacion();
        $response = [];

        $observador         = $_POST['desviacion-observador'];
        $fechaReporte       = new DateTime();
        $fechaReporte       = $fechaReporte -> format ('Y-m-d H:i:s');
        $area               = $_POST['desviacion-area'];
        $tipo               = $_POST['desviacion-tipo'];
        $clasificacion      = $_POST['desviacion-clasificacion'];
        $descripcion        = $_POST['desviacion-desc'];
        $acciones           = $_POST['desviacion-acciones'];
        $responsable        = $_POST['desviacion-responsable'];

        $empleadoNombre     = $e -> getUserName($observador);
        $departamento       = $e -> getDepto($observador);
        $areaNombre         = $a -> getAreaName($area); 
        $correo1            = $e -> getEmailById($observador);
        $correo2            = $e -> getEmailByInitial($responsable);
        $estatus            = "Abierto";
        
        $statement = $con -> prepare(
            "INSERT INTO DESVIACIONES (desv_obsv,desv_area_obsv,fecha_reporte,desv_area,desv_tipo,desv_clas,desv_desc,desv_sugerencias,desv_resp,devs_stat) VALUES (:observador,:departamento,:fecha,:area,:tipo,:clasificacion,:descripcion,:sugerencias,:responsable,:estatus)"
        );

        $statement -> bindParam (':observador',$empleadoNombre);
        $statement -> bindParam (':departamento',$departamento);
        $statement -> bindParam (':fecha',$fechaReporte);
        $statement -> bindParam (':area',$areaNombre);
        $statement -> bindParam (':tipo',$tipo);
        $statement -> bindParam (':clasificacion',$clasificacion);
        $statement -> bindParam (':descripcion',$descripcion);
        $statement -> bindParam (':sugerencias',$acciones);
        $statement -> bindParam (':responsable',$responsable);
        $statement -> bindParam (':estatus',$estatus);
        
        if(!$statement){
            $response = [
                "filas" => 0,
                "error" => $con->errorInfo()
            ];
            echo json_encode($response);
        }
        

        if($statement -> execute()){
            $rar = $ar -> uploadEvidence($folio,'evidencia');
            $correo = $c -> sendNotificacion($correo1,$correo2,$empleadoNombre,$responsable,$descripcion,$fechaReporte, $folio);
            $response = [
                "exito" => true,
                "files" => $rar
            ];
        }else {
            $response =[
                "exito" => false
            ];
        }

        echo json_encode ($response);
        
    }

    public function updateFechaCompromiso($desv_id,$fechaC){
        $con = parent::conexionDesviacion();
        $info = auditoria::getDeviationInfo($desv_id);
        $e = new empleado();
        $c = new correo();

        $user_id = $e -> getIdByName($info[0]["observador"]);
        $correo1 = $e -> getEmailById($user_id);
        $correo2 = $e -> getEmailByInitial($info[0]["responsable"]);

        $observador = $info[0]["observador"];
        $responsable = $info[0]["responsable"];
    
        $response = array();
        $statement = $con -> prepare(
            "UPDATE desviaciones SET desv_fecha_comp = :fechaC WHERE desv_id = :id"
        );
        $statement -> bindParam(':id',$desv_id);
        $statement -> bindParam(':fechaC',$fechaC);

        if(!$statement){
            $response = [
                "estatus" => "error",
                "filas" => 0,
                "error" => $con->errorInfo()
            ];
            return $response;
        }

        if($statement -> execute()){
            $c -> updateDateNotification($correo1,$correo2,$observador,$responsable,$fechaC,$desv_id);
            $response = [
                "exito" => true,
                "filas" => $statement -> rowCount(),
                "error" => false
            ];
        }else{
            $response = [
                "exito" => false,
                "filas" => $statement -> rowCount(),
                "error" => $con -> errorInfo()
            ];
        }
        
        return $response;
    }

    function changeResponsible(){
        $conexion = parent::conexionDesviacion();
        $response = array();
        $desv_id = $_POST['desv-id'];
        $newResponsible = $_POST['desviacion-responsablen'];

        $desvInfo   = auditoria::getDeviationInfo($desv_id);
        $empleado   = new empleado();
        $correo     = new correo();

        //Obtiene el correo del observador
        $user_id = $empleado -> getIdByName($desvInfo[0]["observador"]);
        $observadorCorreo = $empleado -> getEmailById($user_id);
        
        //Obtiene el correo del antiguo responsable
        $responsableOld = $desvInfo[0]["responsable"];
        $responsableCorreoOld = $empleado -> getEmailByInitial($responsableOld);

        //Obtiene el correo del nuevo responsable
        $responsableCorreoNew = $empleado -> getEmailByInitial($newResponsible);

        $statement = $conexion -> prepare(
            "UPDATE desviaciones SET desv_resp = :responsibleN WHERE desv_id = :desvid"
        );

        $statement -> bindParam (':desvid',$desv_id);
        $statement -> bindParam (':responsibleN',$newResponsible);

        if($statement -> execute()){
            $correo -> sendNotificationResponsible($responsableCorreoNew,$observadorCorreo,$responsableCorreoOld,$desv_id,$responsableOld,$newResponsible);
            $response = [
                "exito" => true
            ];
        }else{
            $response = [
                "exito" => false
            ];
        }

        return $response;
    }

    function closeDeviation($desv_id){
        $folio = $desv_id;

        $con = parent::conexionDesviacion();
        $info = desviaciones::getDeviationInfo($desv_id);
        
        $e = new empleado();
        $ar = new archivos();
        $c = new correo(); 

        $user_id = $e -> getIdByName($info[0]["observador"]);
        $correo1 = $e -> getEmailById($user_id);  
        $correo2 = $e -> getEmailByInitial($info[0]["responsable"]);

        $response = array();

        $acciones = $_POST['desviacion-comentarios'];
        $estatus = "Cerrado";

        $fecha_cierre = new DateTime();
        $fechaApertura = str_replace ('/','-',$info[0]["fecha"],$count);
        $fechaApertura = new DateTime($fechaApertura);

        $diff = $fechaApertura->diff($fecha_cierre);
        
        if($diff -> days > 30){
            $cerradoTiempo = 0;
        }else{
            $cerradoTiempo = 1;
        }

        $fecha_cierre = $fecha_cierre -> format ('Y/m/d H:i:s');

        $statement = $con -> prepare(
            "UPDATE desviaciones SET desv_fecha_real = :fecha, desv_acci = :acciones,devs_stat = :estatus, cerrado = :cerrado WHERE desv_id = :id"
        );
        
        $statement -> bindParam(':id',$folio);
        $statement -> bindParam(':acciones',$acciones);
        $statement -> bindParam(':fecha',$fecha_cierre);
        $statement -> bindParam(':estatus',$estatus);
        $statement -> bindParam(':cerrado',$cerradoTiempo);

        if($statement->execute()){
            $rar = $ar -> uploadEvidence($folio,'acciones');
            $c -> closeDeviationNotification($correo1,$correo2,$folio,$acciones,$fecha_cierre);
            $response = [
                "exito" => true,
                "files" => $rar
            ];
        }else {
            $response = [
                "exito" => false
            ];
        }

        echo json_encode ($response);
    }

    public function filterDeviations($estatus,$mes,$depto){
        
        $con = parent::conexionDesviacion();
        $response = [];

        $query = "SELECT * FROM desviaciones ";
        $filtro = false;

        if ($estatus != '*'){
            $filtro = true;
            $query = $query . " WHERE devs_stat = '$estatus'";
            
        }
        if ($mes != '*'){
            if ($filtro != true){
            $query = $query . " WHERE MONTH (fecha_reporte) = '$mes'";
            $filtro = true;
            }else{
                $query = $query . " AND MONTH (fecha_reporte) = '$mes'";
            }
        } 
        if ($depto != '*'){
            if ($filtro != true){
                $query = $query . " WHERE desv_area_obsv = '$depto'";
                $filtro = true;
            }else{
                $query = $query . " AND desv_area_obsv = '$depto'" ;
            }
        }

        $query = $query . "AND YEAR(fecha_reporte) >= '2024' ORDER BY desv_id DESC";

        $statement = $con -> prepare(
            $query
        );
         
        if(!$statement){
            $response = [
                "estatus" => "error",
                "filas" => 0,
                "error" => $con->errorInfo()
            ];
            return $response;
        }

        $statement -> execute();
        $result = $statement -> fetchAll();
        foreach ($result as $key) {
            $fecha = new DateTime($key["fecha_reporte"]);
            $nfecha = $fecha -> format ('d/m/Y');

            $datos = [
                "id"            => $key["desv_id"],
                "observador"    => $key["desv_obsv"],
                "departamento"  => $key["desv_area_obsv"],
                "responsable"   => $key["desv_resp"],
                "fecha"         => $nfecha,
                "estado"        => $key["devs_stat"]
            ];
            
            array_push ($response,$datos);
        } 
        return $response;
    }

    public function getDeviatonsByDepartment($deptoId){
        $Emp_database= parent::conexionSchott();
        $response = array();
        //Variables de filtro
        $estatus = "";
        $fecha1 = "";
        $fecha2 = "";
        $empleado = "";

        //Valor para hacer la union entre empleado y desviaciones  
        $commonValue = $deptoId;

        $query = "SELECT D.desv_id AS ID, D.desv_obsv AS Observador, D.devs_stat AS Estatus ,D.desv_desc AS Descripcion, D.desv_area_obsv ,E.EMP_NOMBRE As Responsable, D.fecha_reporte As FECHA FROM [SCHOTT_TEST].[dbo].[EMPLEADO] AS E INNER JOIN [DESVIACIONES].[dbo].[desviaciones] AS D ON E.Emp_Iniciales COLLATE SQL_Latin1_General_CP1_CI_AS = D.desv_resp COLLATE SQL_Latin1_General_CP1_CI_AS WHERE E.DeptoId = :depto";

        if(isset($_POST['filtro-estatus'])){
            $estatus = $_POST['filtro-estatus'];
            $query = $query. " AND D.devs_stat = :estatus";
        }

        if(isset($_POST['filtro-empleado'])){
            $empleado = $_POST['filtro-empleado'];
            $query = $query . " AND D.desv_resp = :empleado";
        }

        if(isset($_POST['filtro-fecha1'])){
            $fecha1 = $_POST['filtro-fecha1'];
            $fecha2 = $_POST['filtro-fecha2'];
            $query = $query . " AND D.fecha_reporte BETWEEN :fecha_uno AND :fecha_dos";
        }

       $query = $query . " ORDER BY D.fecha_reporte DESC";
        
       $stmt = $Emp_database -> prepare ($query);
       
       $stmt -> bindParam (':depto',$commonValue);

       if($estatus != ""){
        $stmt -> bindParam (':estatus',$estatus);
       }

       if ($fecha1 != ""){
        $stmt -> bindParam (':fecha_uno',$fecha1);
        $stmt -> bindParam (':fecha_dos',$fecha2);
       }

       if($empleado != ""){
        $stmt -> bindParam (':empleado',$empleado);
       }

       if($stmt -> execute()){
        $result = $stmt -> fetchAll();
        foreach ($result as $key) {
            $datos = [
                "id"            => $key['ID'],
                "observador"    => $key['Observador'],
                "descripcion"   => $key['Descripcion'],
                "departamento"  => $key['desv_area_obsv'],
                "responsable"   => $key['Responsable'],
                "estado"       => $key['Estatus'],
                "fecha"         => $key['FECHA']
            ];
            array_push ($response, $datos);
        }
        return $response;
       }else{
        return $response = ["error" => true, "message" => $Emp_database -> errorInfo()];
       }
    }

    public function getDeviationsByWeek(){
        $con = parent::conexionDesviacion();
        $response = [];
        $fecha_uno  = $_POST['buscar-fechai'];
        $fecha_dos  = $_POST['buscar-fechaf'];
        $estatus    = $_POST['buscar-estado'];

        if($estatus == 'Cerrado'){
            $query = "SELECT * FROM desviaciones WHERE desv_fecha_real BETWEEN :fecha_uno AND :fecha_dos";  
        }else{
            $query = "SELECT * FROM desviaciones WHERE fecha_reporte BETWEEN :fecha_uno AND :fecha_dos";
        }

        if($estatus != "*"){
            $query = $query." AND devs_stat = :estatus";
        }
        $query = $query." ORDER BY fecha_reporte DESC";
        $statement = $con -> prepare($query);
        $statement -> bindParam(':fecha_uno',$fecha_uno);
        $statement -> bindParam(':fecha_dos',$fecha_dos);

        if($estatus != "*"){
            $statement -> bindParam (':estatus',$estatus);
        }

        if($statement -> execute()){
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $datos = [
                    "id"            => $key['desv_id'],
                    "observador"    => $key['desv_obsv'],
                    "descripcion"   => $key['desv_desc'],
                    "departamento"  => $key['desv_area_obsv'],
                    "responsable"   => $key['desv_resp'],
                    "estado"       => $key['devs_stat'],
                    "fecha"         => $key['fecha_reporte']
                ];
                array_push ($response, $datos);
            }
            return $response;
        }else{
            return $response = ["error" => true, "message" => $con -> errorInfo()];
        }
    }
   
}

?>