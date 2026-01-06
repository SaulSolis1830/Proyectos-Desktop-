<?php
    include "conexion.php";

    class subcategoria extends conexion{
        public function getArea($user, $fortnight){
            $response = array();
            $con = parent::conexionAudits();
            $statement = $con -> prepare(
                "SELECT * FROM AUDIT_AREAS INNER JOIN AUDIT_PLAN ON AUDIT_AREAS.ID_AREA = AUDIT_PLAN.ID_AREA INNER JOIN AUDIT_CATEGORY ON AUDIT_PLAN.AUDIT_CAT = AUDIT_CATEGORY.AUDIT_CAT WHERE YEAR = '2024' AND FORTNIGHT = :fn AND STATUS = 'PLANEADA' AND ID_USER = :id AND IS_VISIBLE = 'TRUE'"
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
                ID_AREA = :id"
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

    public function getAllSubCat($idArea){
        $response = array();
        $con = parent::conexionAudits();
        $statement = $con -> prepare(
            "SELECT * FROM SUBGRUPO WHERE AREA = :area"
        );
        $statement->bindParam (':area', $idArea);
        $statement->execute();
        $result = $statement -> fetchAll();
        foreach ($result as $key) {
            $datos = [
                "id" => $key['ID_SUBGRUPO'],
                "desc" => $key['DESC_SUBGRUPO'],
                "area" => $key['AREA']
            ];
            array_push ($response,$datos);
        }
        echo json_encode ($response);
    }

    public function getSubCatById($idSub){
        $response = array();
        $con = parent::conexionAudits();
        $statement = $con -> prepare(
            "SELECT * FROM SUBGRUPO WHERE ID_SUBGRUPO= :id"
        );
        $statement->bindParam (':id', $idSub);
        $statement->execute();
        $result = $statement -> fetchAll();
        foreach ($result as $key) {
            $datos = [
                "id" => $key['ID_SUBGRUPO'],
                "desc" => $key['DESC_SUBGRUPO'],
                "idarea" => $key['AREA']
            ];
            array_push ($response,$datos);
        }
        echo json_encode ($response);
    }

    public function getAllSubCats(){
        $response = array();
        $con = parent::conexionAudits();
        $statement = $con -> prepare(
            "SELECT * FROM SUBGRUPO INNER JOIN AUDIT_AREAS ON SUBGRUPO.AREA = AUDIT_AREAS.ID_AREA"
        );
        $statement->execute();
        $result = $statement -> fetchAll();
        foreach ($result as $key) {
            $datos = [
                "id" => $key['ID_SUBGRUPO'],
                "desc" => $key['DESC_SUBGRUPO'],
                "area" => $key['DESC_AREA'],
                "id_area" => $key['AREA']
            ];
            array_push ($response,$datos);
        }
        echo json_encode ($response);
    }
    //$areas = new areas();
    //$areas -> getAreas();
    public function addSubCat($descripcion, $area){
            $con = parent::conexionAudits();
            $response = [];

            $statement = $con -> prepare(
                "INSERT INTO SUBGRUPO
                ([DESC_SUBGRUPO]
                ,[AREA])
                    VALUES
                (:descr, 
                 :area )"
            );
    
            $statement -> bindParam (':descr',$descripcion);
            $statement -> bindParam (':area',$area);    
            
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

    public function updateSubCat($id, $desc, $area){
        $con = parent::conexionAudits();
        $response = [];

        $statement = $con -> prepare(
            "UPDATE SUBGRUPO SET
            DESC_SUBGRUPO = :desc
            ,AREA = :area
      WHERE ID_SUBGRUPO = :id"
        );

        $statement -> bindParam (':desc',$desc);
        $statement -> bindParam (':area',$area);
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