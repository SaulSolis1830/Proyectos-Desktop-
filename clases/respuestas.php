<?php
    include_once "conexion.php";

    class respuestas extends conexion{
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

        public function existeEvidencia($folio, $par){
            $con = parent::conexionAudits();
            $response = [];
            $resp = false;
    
            $statement = $con -> prepare(
                "SELECT COUNT(ID_EVIDENCE) AS m FROM EVIDENCE WHERE 
                ID_PARAGRAPH = :par AND ID_AUDIT = :folio"
            );
    
            $statement -> bindParam (':par',$par);
            $statement -> bindParam (':folio', $folio);
    
            $statement -> execute();

            $result = $statement->fetch(PDO::FETCH_ASSOC);

            // Verificar si el resultado es diferente de cero
            if ($result["m"] != 0) {
                $resp = true;
            }
        
            return $resp;
    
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

    public function obtenerIncisos($folio) {
        $con = parent::conexionAudits();
        $response = "";
    
        $statement = $con->prepare(
            //"SELECT INCISOS FROM AUDIT_CATEGORY WHERE AUDIT_CAT = :folio"
            "SELECT COUNT(ID_RESP) AS M 
                FROM ANSWER 
                WHERE AUDIT_FOLIO = :folio"
        );
        $statement->bindParam(':folio', $folio);
        $statement->execute();
    
        $result = $statement->fetch(PDO::FETCH_ASSOC);
    
        if ($result) {
            $resp = $result["M"];
        } else {
            $resp = 0; // o alguna lógica para manejar la ausencia de resultados
        }
    
        return $resp;
    }
    
    public function obtenerCalificacion($audFolio) {
        $con = parent::conexionAudits();
    
        $statement = $con->prepare(
            "SELECT ACIERTOS, AUDIT_CAT FROM AUDITS WHERE AUDIT_FOLIO = :folio"
        );
        $statement->bindParam(':folio', $audFolio);
        $statement->execute();
    
        $result = $statement->fetch(PDO::FETCH_ASSOC);
    
        $incisos = $this->obtenerIncisos($audFolio);
        $aciertos = $result["ACIERTOS"];
    
        if ($incisos == 0) {
            $calificacion = 0; // o alguna lógica para manejar la división por cero
        } else {
            $calificacion = ($aciertos * 100) / $incisos;
        }
    
        return $calificacion;
    }
    

    public function guardaCalificacion($audfolio) {
        $con = parent::conexionAudits();
        $calificacion = $this->obtenerCalificacion($audfolio);
        $incisos = $this->obtenerIncisos($audfolio);
         $calificacion = floor($calificacion);
        
         try {
            $statement = $con->prepare(
            "UPDATE AUDITS SET CALIFICACION = :calificacion, INCISOS = :incisos WHERE AUDIT_FOLIO = :folio"
            );
            $statement->bindParam(':folio', $audfolio);
             $statement->bindParam(':calificacion', $calificacion);
             $statement->bindParam(':incisos', $incisos);
        
                 if ($statement->execute()) {
                     return ["exito" => $calificacion];
                 } else {
                     return ["exito" => false, "error" => $statement->errorInfo()];
                 }
             } catch (PDOException $e) {
             return ["exito" => false, "error" => $e->getMessage()];
         }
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
        $resp = false;

        $statement = $con -> prepare(
            "SELECT COUNT(ID_RESP) AS m FROM ANSWER WHERE 
            ID_PARAGRAPH = :id AND AUDIT_FOLIO = :folio"
        );

        $statement -> bindParam (':id',$id);
        $statement -> bindParam (':folio', $folio);

        $statement -> execute();

        $result = $statement->fetch(PDO::FETCH_ASSOC);

        // Verificar si el resultado es diferente de cero
        if ($result["m"] != 0) {
            $resp = true;
        }  
        //ejemplo de pregunta sin respuesta retorna 0
        
        return $resp;

    }

    public function saveAudit(){
        $con = parent::conexionAudits();
    }

    public function respCorrecta($folio){
        $con = parent::conexionAudits();
        $statement = $con -> prepare(
            "UPDATE AUDITS
            SET AUDITS.ACIERTOS = AUDITS.ACIERTOS + 1 
            WHERE AUDIT_FOLIO = :folio"
        );

        $statement -> bindParam (':folio',$folio);        

        if($statement -> execute()){
            /* $rar = $ar -> uploadEvidence($folio);
            $correo = $c -> sendNotificacion($correo1,$correo2,$empleadoNombre,$responsable,$descripcion,$fechaReporte, $folio); */
            $response = true;
        }else {
            $response = false;
            
        }

        return $response;
        
    }

    public function respCorrecta2($folio, $par){
        $con = parent::conexionAudits();
        $statement = $con -> prepare(
            "UPDATE ANSWER
            SET ACIERTO = 1
            WHERE AUDIT_FOLIO = :folio AND ID_PARAGRAPH = :par"
        );

        $statement -> bindParam (':folio',$folio); 
        $statement -> bindParam (':par',$par);       

        if($statement -> execute()){
            /* $rar = $ar -> uploadEvidence($folio);
            $correo = $c -> sendNotificacion($correo1,$correo2,$empleadoNombre,$responsable,$descripcion,$fechaReporte, $folio); */
            $response = true;
        }else {
            $response = false;
            
        }

        return $response;
        
    }

    public function addRespuesta($folio, $par, $resp, $btn){
        $con = parent::conexionAudits();
        $response = [];
        $evidencias = respuestas::existeEvidencia($folio, $par);
        $respuestas = respuestas::existeRespuesta($par, $folio);

        $btn = filter_var($btn, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

        if ($respuestas == false){

            if ($btn == false || $evidencias == true){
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
            } else{
                $response = [
                    "exito" => false,
                    "error" => "No existe evidencia para los parámetros proporcionados"
                ];
            }
            if($btn == false){
                $res = respuestas::respCorrecta($folio);
                $res = respuestas::respCorrecta2($folio, $par);
            }
        }else {
            $response = [];
            $response = [
                "exito" => true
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