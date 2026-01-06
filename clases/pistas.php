<?php
    include "conexion.php";

    class pistas extends conexion{
        public function getPista($par){
            $response = array();
            $con = parent::conexionAudits();
            $statement = $con -> prepare(
                "SELECT * FROM HINTS INNER JOIN PARAGRAPH ON PARAGRAPH.PAR_GROUP = HINTS.PARAGRAPH_ID WHERE PARAGRAPH.ID_PARAGRAPH = :par"
            );
            //echo('usuario '. $user .' y quincena '. $fortnight);
            $statement->bindParam (':par',$par);
            $statement->execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $datos = [
                    "id" => $key['ID_HINT'],
                    "title" => $key['HINT_TITLE'],
                    "body" => $key['HINT_BODY'],
                    "img" => $key['HINT_IMG']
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

        public function existeEvidencia($folio, $par){
            $con = parent::conexionAudits();
            $response = [];
    
            $statement = $con -> prepare(
                "SELECT COUNT(ID_EVIDENCE) AS m FROM EVIDENCE WHERE 
                ID_PARAGRAPH = :par AND ID_AUDIT = :folio"
            );
    
            $statement -> bindParam (':par',$par);
            $statement -> bindParam (':folio', $folio);
    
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

        public function requiereEvidencia($par, $folio){
            $con = parent::conexionAudits();
            $response = [];
    
            $statement = $con -> prepare(
                "SELECT COUNT(ID_EVIDENCE) AS m FROM EVIDENCE WHERE 
                ID_PARAGRAPH = :par AND ID_AUDIT = :folio"
            );
    
            $statement -> bindParam (':par',$par);
            $statement -> bindParam (':folio', $folio);
    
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

    public function existeRespuesta($id, $folio){
        $con = parent::conexionAudits();
        $response = [];

        $statement = $con -> prepare(
            "SELECT COUNT(ID_RESP) AS m FROM ANSWER WHERE 
            ID_PARAGRAPH = :id AND AUDIT_FOLIO = :folio"
        );

        $statement -> bindParam (':id',$id);
        $statement -> bindParam (':folio', $folio);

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

    public function addRespuesta($folio, $par, $resp){
        $con = parent::conexionAudits();
        $response = [];
        $evidencias = $this->existeEvidencia($folio, $par);
    
        if (isset($evidencias['existe']) && $evidencias['existe'] != 0) {
            $statement = $con->prepare(
                "INSERT INTO ANSWER (RESP_, ID_PARAGRAPH, AUDIT_FOLIO)
                VALUES (:resp, :par, :folio)"
            );
    
            $statement->bindParam(':resp', $resp);
            $statement->bindParam(':par', $par);
            $statement->bindParam(':folio', $folio);
    
            if (!$statement) {
                $response = [
                    "filas" => 0,
                    "error" => $con->errorInfo()
                ];
            } else if ($statement->execute()) {
                $response = [
                    "exito" => true
                ];
            } else {
                $response = [
                    "exito" => false,
                    "error" => $statement->errorInfo()
                ];
            }
        } else {
            $response = [
                "exito" => false,
                "mensaje" => "No existe evidencia para los parámetros proporcionados"
            ];
        }
    
        echo json_encode($response);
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