<?php
    include "conexion.php";

    class tareas extends conexion{
        public function getTareas($folio){
            $response = array();
            $con = parent::conexionAudits();
            $statement = $con -> prepare(
                "SELECT * FROM TASKS INNER JOIN TASK_CATEGORY ON TASKS.TASK_CAT = TASK_CATEGORY.TASK_CAT WHERE ID_AUDIT = :folio"
            );
            //echo('usuario '. $user .' y quincena '. $fortnight);
            $statement->bindParam (':folio',$folio);
            $statement->execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $datos = [
                    "id" => $key['ID_TASK'],
                    "tarea" => $key['TASK_DETAILS'],
                    "imp" => $key['TASK_IMPORTANCE'],
                    "fecha" => $key['TASK_DATE'],
                    "cat" => $key['CAT_NAME'], 
                    "folio" => $key['ID_AUDIT']
                ];
                array_push ($response,$datos);
            }
            echo json_encode ($response);
        }

        public function getTareasCorreo($folio){
            $response = array();
            $con = parent::conexionAudits();
            $statement = $con -> prepare(
                "SELECT * FROM TASKS INNER JOIN TASK_CATEGORY ON TASKS.TASK_CAT = TASK_CATEGORY.TASK_CAT WHERE ID_AUDIT = :folio"
            );
            //echo('usuario '. $user .' y quincena '. $fortnight);
            $datos = "<br> Listado de Tareas </br><ul>";
            $statement->bindParam (':folio',$folio);
            $statement->execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $datos = $datos . "<li>". $key['TASK_DETAILS'] ." para " .$key['CAT_NAME'] . "</li>";
            }
            $datos = $datos . "</ul>";
            return $datos;
        }

        public function getIdPlanAuditor($quincena, $area, $year){
            $con = parent::conexionAudits();
            $response = "";
            $statement = $con -> prepare(
                "SELECT ID_USER FROM AUDIT_PLAN WHERE ID_AREA = :area AND FORTNIGHT = :quincena AND AUDIT_PLAN.YEAR = :ano"
            );
            $statement -> bindParam(':area',$area);
            $statement -> bindParam(':quincena', $quincena);
            $statement -> bindParam(':ano', $year);
            $statement -> execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $response = $key['ID_USER'];
            }

            return $response;
        }

        public function getAuditedInitials($folio){
            $con = parent::conexionAudits();
            $response = "";
            $statement = $con -> prepare( 
                "SELECT AUDITED_INITIALS FROM AUDITS WHERE ID_AUDIT = :folio"
            );
            $statement -> bindParam(':folio',$folio);
            $statement -> execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $response = $key['AUDITED_INITIALS'];
            }

            return $response;
        }

        public function getAuditorId($folio){
            $con = parent::conexionAudits();
            $response = "";
            $statement = $con -> prepare( 
                "SELECT ID_USER FROM AUDIT_PLAN WHERE AUDIT_FOLIO = :folio"
            );
            $statement -> bindParam(':folio',$folio);
            $statement -> execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $response = $key['ID_USER'];
            }

            return $response;
        }

        public function getEmailEstrella($aud_folio){
            $con = parent::conexionAudits();
            $response = "";
            $statement = $con -> prepare(
                "SELECT AUDIT_AREAS.SUP_MAIL_ADDRESS
                FROM AUDIT_AREAS INNER JOIN
                AUDIT_PLAN ON AUDIT_AREAS.ID_AREA = AUDIT_PLAN.ID_AREA
                WHERE (AUDIT_PLAN.AUDIT_FOLIO = :id )"
            );
            $statement -> bindParam(':id',$aud_folio);
            $statement -> execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $response = $key['SUP_MAIL_ADDRESS'];
            }

            return $response;
        }

        public function getEmailById($user_id){
            $con = parent::conexionSchott();
            $response = "";
            $statement = $con -> prepare(
                "SELECT Emp_Usr_Correo FROM EMPLEADO WHERE EMPLEADOID = :id"
            );
            $statement -> bindParam(':id',$user_id);
            $statement -> execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $response = $key['Emp_Usr_Correo'];
            }

            return $response;
        }

        public function getInitials($iniciales){
            $con = parent::conexionSchott();
            $response = "";

            $statement = $con -> prepare(
                "SELECT Emp_Iniciales FROM EMPLEADO WHERE EMPLEADOID = :ini"
            );
            $statement -> bindParam(':ini',$iniciales);
            $statement -> execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $response = $key['Emp_Iniciales'];
            }

            return $response;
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

    public function getArea($id){
        $response = "";
        $con = parent::conexionAudits();
        $statement = $con -> prepare(
            "SELECT DESC_AREA FROM AUDIT_AREAS WHERE ID_AREA = :id"
        );
        //echo('usuario '. $user .' y quincena '. $fortnight);
        $statement -> bindParam (':id',$id);
        $statement->execute();
        $result = $statement -> fetchAll();
        foreach ($result as $key) {
            $response = $key['DESC_AREA'];
        }
        return $response;
    }

    //$areas = new areas();
    //$areas -> getAreas();
    public function addTarea($tarea, $imp, $cat, $folio){
            $con = parent::conexionAudits();
            $response = [];
            $fecha       = new DateTime();
            $fecha       = $fecha -> format ('Y-m-d H:i:s');
            $statement = $con -> prepare(
                "INSERT INTO TASKS
                ([TASK_DETAILS]
                ,[TASK_IMPORTANCE]
                ,[TASK_DATE]
                ,[ID_AUDIT]
                ,[TASK_CAT])
          VALUES (:tarea, :imp, :fecha, :folio, :cat)"
            );
    
            $statement -> bindParam (':tarea',$tarea);
            $statement -> bindParam (':imp',$imp);
            $statement -> bindParam (':fecha',$fecha);
            $statement -> bindParam (':folio',$folio);
            $statement -> bindParam (':cat',$cat);
    
            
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

    public function deleteTarea($id){
        $con = parent::conexionAudits();
        $response = [];

        $statement = $con -> prepare(
            "DELETE FROM TASKS
             WHERE ID_TASK = :id"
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