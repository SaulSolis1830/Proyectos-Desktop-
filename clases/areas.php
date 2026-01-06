<?php
    include "conexion.php";

    class areas extends conexion{
        public function getArea($user, $fortnight){
            $response = array();
            $anioActual = date("Y");
            $con = parent::conexionAudits();
            $statement = $con -> prepare(
                "SELECT * FROM AUDIT_AREAS INNER JOIN AUDIT_PLAN ON AUDIT_AREAS.ID_AREA = AUDIT_PLAN.ID_AREA INNER JOIN AUDIT_CATEGORY ON AUDIT_PLAN.AUDIT_CAT = AUDIT_CATEGORY.AUDIT_CAT INNER JOIN SUBGRUPO ON SUBGRUPO.ID_SUBGRUPO = AUDIT_PLAN.ID_SUBGRUPO WHERE YEAR = ".$anioActual." AND FORTNIGHT = :fn AND STATUS = 'PLANEADA' AND ID_USER = :id AND IS_VISIBLE = 'TRUE'"
            );
            //echo('usuario '. $user .' y quincena '. $fortnight);
            $statement->bindParam (':id',$user);
            $statement->bindParam (':fn',$fortnight);
            $statement->execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $datos = [
                    "id" => $key['ID_AREA'],
                    "area" => $key['DESC_AREA'],
                    "det_area" => $key['DETAILS'],
                    "cat_name" => $key['CAT_NAME'],
                    "id_cat" => $key['AUDIT_CAT'],
                    "folio" => $key['AUDIT_FOLIO'], 
                    "audit" => $key['ID_AUDIT'],
                    "id_sub" => $key['ID_SUBGRUPO'],
                    "subgrupo" => $key['DESC_SUBGRUPO']
                ];
                array_push ($response,$datos);
            }
            echo json_encode ($response);
        }

        public function getAreaAudit($user, $fortnight){
            $response = array();
            $con = parent::conexionAudits();
            $statement = $con -> prepare(
                "SELECT * FROM AUDIT_AREAS INNER JOIN AUDIT_PLAN ON AUDIT_AREAS.ID_AREA = AUDIT_PLAN.ID_AREA INNER JOIN AUDIT_CATEGORY ON AUDIT_PLAN.AUDIT_CAT = AUDIT_CATEGORY.AUDIT_CAT WHERE YEAR = '2024' AND FORTNIGHT = :fn AND ID_USER = :id AND IS_VISIBLE = 'TRUE'"
            );
            //echo('usuario '. $user .' y quincena '. $fortnight);
            $statement->bindParam (':id',$user);
            $statement->bindParam (':fn',$fortnight);
            $statement->execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $datos = [
                    "id" => $key['ID_AREA'],
                    "area" => $key['DESC_AREA'],
                    "det_area" => $key['DETAILS'],
                    "cat_name" => $key['CAT_NAME'],
                    "folio" => $key['AUDIT_FOLIO'], 
                    "audit" => $key['ID_AUDIT']
                ];
                array_push ($response,$datos);
            }
            echo json_encode ($response);
        }

        public function existeArea($id){
            $con = parent::conexionAudits();
            $response = [];
    
            $statement = $con -> prepare(
                "SELECT COUNT(ID_AUDIT) AS m FROM AUDIT_PLAN WHERE 
                AUDIT_CAT = :id"
            );
    
            $statement -> bindParam (':id',$id);
    
            $statement -> execute();
            $result = $statement -> fetchAll();
    
                /* $rar = $ar -> uploadEvidence($folio);
                $correo = $c -> sendNotificacion($correo1,$correo2,$empleadoNombre,$responsable,$descripcion,$fechaReporte, $folio); */
                    /* $rar = $ar -> uploadEvidence($folio);
                    $correo = $c -> sendNotificacion($correo1,$correo2,$empleadoNombre,$responsable,$descripcion,$fechaReporte, $folio); */
                    foreach ($result as $key) {
                        $datos = [
                            "existe"     => $key["m"]
                        ];
                        array_push($response, $datos);
                    }
        
    
               
            
                echo json_encode ($response);
    
        }

        public function getAreaId($area_name){
            $con = parent::conexionAudits();
            $response = "";
            $statement = $con -> prepare(
                "SELECT ID_AREA FROM AUDIT_AREAS WHERE DESC_AREA = :id"
            );
            $statement->bindParam (':id', $area_name);
            $statement->execute();
            $result = $statement -> fetchAll();
                $response = $result['ID_AREA'];

            return $response;
        }

    public function getAllAreas(){
        $response = array();
        $con = parent::conexionAudits();
        $statement = $con -> prepare(
            "SELECT * FROM AUDIT_AREAS WHERE IS_VISIBLE = 'TRUE'"
        );
        //echo('usuario '. $user .' y quincena '. $fortnight);
        
        $statement->execute();
        $result = $statement -> fetchAll();
        foreach ($result as $key) {
            $datos = [
                "id" => $key['ID_AREA'],
                "des_area" => $key['DESC_AREA'],
                "det_area" => $key['DETAILS'],
                "sup_mail" => $key['SUP_MAIL_ADDRESS']
            ];
            array_push ($response,$datos);
        }
        echo json_encode ($response);
    }

    public function getAreaById($id){
        $response = array();
        $con = parent::conexionAudits();
        $statement = $con -> prepare(
            "SELECT * FROM AUDIT_AREAS WHERE ID_AREA = :id"
        );
        //echo('usuario '. $user .' y quincena '. $fortnight);
        $statement -> bindParam (':id',$id);
        $statement->execute();
        $result = $statement -> fetchAll();
        foreach ($result as $key) {
            $datos = [
                "id" => $key['ID_AREA'],
                "des_area" => $key['DESC_AREA'],
                "det_area" => $key['DETAILS'],
                "sup_mail" => $key['SUP_MAIL_ADDRESS']
            ];
            array_push ($response,$datos);
        }
        echo json_encode ($response);
    }
    //$areas = new areas();
    //$areas -> getAreas();
    public function addArea($descripcion, $detalles, $supmail, $visible){
            $con = parent::conexionAudits();
            $response = [];
   
            $statement = $con -> prepare(
                "INSERT INTO AUDIT_AREAS
                ([DESC_AREA]
                ,[DETAILS]
                ,[SUP_MAIL_ADDRESS]
                ,[IS_VISIBLE])
          VALUES (:des_area, :det_area, :sup_area, :is_vis)"
            );
    
            $statement -> bindParam (':des_area',$descripcion);
            $statement -> bindParam (':det_area',$detalles);
            $statement -> bindParam (':sup_area',$supmail);
            $statement -> bindParam (':is_vis',$visible);
    
            
            if(!$statement){
                $response = [
                    "filas" => 0,
                    "error" => $con->errorInfo()
                ];
            }
            
    
            if($statement -> execute()){
                /* $rar = $ar -> uploadEvidence($folio);
                $correo = $c -> sendNotificacion($correo1,$correo2,$empleadoNombre,$responsable,$descripcion,$fechaReporte, $folio); */
                $response = [
                    "exito" => true
    /*                 "files" => $rar */
                ];
            }else {
                $response =[
                    "exito" => false
                ];
            }
    
            echo json_encode ($response);
            
    }

    public function updateArea($id, $desc, $det, $correo){
        $con = parent::conexionAudits();
        $response = [];

        $statement = $con -> prepare(
            "UPDATE AUDIT_AREAS SET
            DESC_AREA = :desc
            ,DETAILS = :det
            ,SUP_MAIL_ADDRESS = :correo
      WHERE ID_AREA = :id"
        );

        $statement -> bindParam (':desc',$desc);
        $statement -> bindParam (':det',$det);
        $statement -> bindParam (':correo',$correo);
        $statement -> bindParam (':id',$id);

        
        if(!$statement){
            $response = [
                "filas" => 0,
                "error" => $con->errorInfo()
            ];
        }
        

        if($statement -> execute()){
            /* $rar = $ar -> uploadEvidence($folio);
            $correo = $c -> sendNotificacion($correo1,$correo2,$empleadoNombre,$responsable,$descripcion,$fechaReporte, $folio); */
            $response = [
                "exito" => true
/*                 "files" => $rar */
            ];
        }else {
            $response =[
                "exito" => false
            ];
        }

        echo json_encode ($response);
        
}

    public function deleteArea($id){
        $con = parent::conexionAudits();
        $response = [];

        $statement = $con -> prepare(
            "UPDATE AUDIT_AREAS
             SET IS_VISIBLE = 0
             WHERE ID_AREA = :id"
        );

        $statement -> bindParam (':id',$id);
    
        if($statement -> execute()){
            /* $rar = $ar -> uploadEvidence($folio);
            $correo = $c -> sendNotificacion($correo1,$correo2,$empleadoNombre,$responsable,$descripcion,$fechaReporte, $folio); */
            $response = [
                "exito" => true
/*                 "files" => $rar */
            ];
        }else {
            $response =[
                "exito" => false
            ];
        }
        echo json_encode ($response);

        
        
}

}
?>