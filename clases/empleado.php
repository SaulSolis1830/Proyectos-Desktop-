<?php

    include_once "conexion.php";

    class empleado extends conexion{

        public function getInfoUsuario($username){
            $con = parent::conexionSchott();
            $response = array();
            $statement = $con -> prepare(
                "SELECT EMPLEADOID, CONCAT(Emp_Nom_act, ' ' ,Emp_Ap_Pat,  ' ' , Emp_Ap_Mat) As Emp_nombre, Emp_Iniciales FROM EMPLEADO WHERE Emp_Usr_Login = :username AND ESTADO = 'A' AND id_of = 'MXVER'"
            );
            $statement -> bindParam (':username',$username);
            $statement -> execute();
            $result = $statement -> fetchAll();

            foreach ($result as $key) {
                $response = [
                    "id"        => $key['EMPLEADOID'],
                    "iniciales"  => $key['Emp_Iniciales'],
                    "nombre"    => $key['Emp_nombre']
                ];
            }

            return $response;
        }

        public function getRolUsuario($usuario,$aplicacion){
            $con = parent::conexionSchott();
            $response = array();
            $statement = $con -> prepare(
                "SELECT * FROM aplicaciones_roles WHERE user_id = :usuario AND aplicacion_nombre = :aplicacion"
            );
            $statement -> bindParam (':aplicacion',$aplicacion);
            $statement -> bindParam (':usuario',$usuario);

            if($statement -> execute ()){
                $result = $statement -> fetchAll ();
                $row = $statement -> rowCount();
                if($row > 0){
                    foreach ($result as $key) {
                        $response = ["error" => false,"usuario" => $key['usuario_iniciales'],"rol" => $key['rol']];
                    }
                    return $response;
                }else{
                    return $response = ["error" => false,"usuario" => "none", "rol" => "none"];
                }
            }else{
                return $response = ["error" => true, "message" => $con -> errorInfo()];
            }

        }

        public function getAuditores($aplicacion){
            $con = parent::conexionSchott();
            $response = array();
            $statement = $con -> prepare(
                "SELECT * FROM aplicaciones_roles WHERE aplicacion_nombre = :aplicacion"
            );
            $statement -> bindParam (':aplicacion',$aplicacion);
            $statement -> execute();
                $result = $statement -> fetchAll();
     
                    foreach ($result as $key) {
                        $datos = [
                            "iniciales" => $key['usuario_iniciales'],
                            "col" => $key['id'],
                            "id" => $key['user_id'],
                            "rol" => $key['rol']
                        ];
                        array_push ($response, $datos);
                    }
                    

            return $response;
        }

        public function addUser($iniciales, $nomina, $rol){
            
            $con = parent::conexionSchott();
            $response = [];
            
            $statement = $con -> prepare(
                "INSERT INTO [dbo].[aplicaciones_roles]
           ([user_id]
           ,[usuario_iniciales]
           ,[aplicacion_nombre]
           ,[rol])
     VALUES
           (:user_id,
            :user_ini,
            'auditorias',
            :rol)"
            );
    
            $statement -> bindParam (':user_id', $nomina);
            $statement -> bindParam (':user_ini', $iniciales);
            $statement -> bindParam (':rol',$rol);
    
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
                array_push($response);
            
                echo json_encode ($response);
            
        }
    
        public function delUser($id){
            $con = parent::conexionSchott();
            $response = [];
            
            $statement = $con -> prepare(
                "DELETE FROM aplicaciones_roles WHERE id = :id"
            );
    
            $statement -> bindParam (':id', $id);
    
    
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
                array_push($response);
            
                echo json_encode ($response);
            
        }

        public function getUsuarios(){
            $con = parent::conexionSchott();
            $response = array();
            $statement = $con -> prepare(
                "SELECT EMPLEADOID, CONCAT(Emp_Nom_act, ' ' ,Emp_Ap_Pat,  ' ' , Emp_Ap_Mat) As Emp_nombre, Emp_Iniciales FROM EMPLEADO WHERE ESTADO = 'A' AND id_of = 'MXVER' ORDER BY EMP_NOMBRE ASC"
            );
            $statement -> execute();
            $result = $statement -> fetchAll();

            foreach ($result as $key) {
                $datos = [
                    "id"        => $key['EMPLEADOID'],
                    "iniciales"  => $key['Emp_Iniciales'],
                    "nombre"    => $key['Emp_nombre']
                ];
                array_push ($response,$datos);
            }

            return $response;
        }

        public function getUsuariosByDepartment($depto){
            $con = parent::conexionSchott();
            $response = array();
            $statement = $con -> prepare(
                "SELECT EMPLEADOID, CONCAT(Emp_Nom_act, ' ' ,Emp_Ap_Pat,  ' ' , Emp_Ap_Mat) As Emp_nombre, Emp_Iniciales FROM EMPLEADO WHERE DeptoId = :depto AND ESTADO = 'A' AND id_of = 'MXVER' ORDER BY EMP_NOMBRE ASC"
            );
            $statement -> bindParam (':depto',$depto);
            $statement -> execute();
            $result = $statement -> fetchAll();

            foreach ($result as $key) {
                $datos = [
                    "id"        => $key['EMPLEADOID'],
                    "iniciales"  => $key['Emp_Iniciales'],
                    "nombre"    => $key['Emp_nombre']
                ];
                array_push ($response,$datos);
            }

            return $response;
        }

        
        public function getUserId($iniciales){
            $con = parent::conexionSchott();
            $response = "";

            $statement = $con -> prepare(
                "SELECT EMPLEADOID FROM EMPLEADO WHERE Emp_Iniciales = :id"
            );
            $statement -> bindParam(':id',$iniciales);
            $statement -> execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $response = $key['Emp_Iniciales'];
            }

            return $response;
        }

        public function getUserName($user_id){
            $con = parent::conexionSchott();
            $response = "";

            $statement = $con -> prepare(
                "SELECT EMP_NOMBRE FROM EMPLEADO WHERE EMPLEADOID = :id"
            );
            $statement -> bindParam(':id',$user_id);
            $statement -> execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $response = $key['EMP_NOMBRE'];
            }

            return $response;
        }

        
        public function getInitial($user){
            $con = parent::conexionSchott();
            $response = "";

            $statement = $con -> prepare(
                "SELECT Emp_Iniciales FROM EMPLEADO WHERE Emp_Usr_Login = :user"
            );
            $statement -> bindParam(':user',$user);
            $statement -> execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $response = $key['Emp_Iniciales'];
            }

            return $response;
        }

        public function getInitials($iniciales){
            $con = parent::conexionSchott();
            $response = "";

            $statement = $con -> prepare(
                "SELECT EMPLEADOID FROM EMPLEADO WHERE Emp_Iniciales = :ini"
            );
            $statement -> bindParam(':ini',$iniciales);
            $statement -> execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $response = $key['EMPLEADOID'];
            }

            return $response;
        }

        public function getArea($id){
            $con = parent::conexionSchott();
            $response = "";

            $statement = $con -> prepare(
                "SELECT DESC_AREA FROM AUDIT_AREAS WHERE ID_AREA = :ini"
            );
            $statement -> bindParam(':ini',$id);
            $statement -> execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $response = $key['DESC_AREA'];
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

        public function getIdAuditor($quincena, $area, $year){
            $con = parent::conexionSchott();
            $response = "";
            $statement = $con -> prepare(
                "SELECT ID_USER FROM AUDIT_PLAN WHERE ID_AREA = :area AND FORTNIGHT = :quincena AND YEAR = :ano"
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

        public function getIdPlanAuditor($quincena, $area, $year){
            $con = parent::conexionAudits();
            $response = "";
            $statement = $con -> prepare(
                "SELECT ID_USER FROM AUDIT_PLAN WHERE ID_AREA = :area AND FORTNIGHT = :quincena AND YEAR = :ano"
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
                $response = $key['ID_USER'];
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

        
        public function getEmailByInitial($user_id){
            $con = parent::conexionSchott();
            $response = "";
            $statement = $con -> prepare(
                "SELECT Emp_Usr_Correo FROM EMPLEADO WHERE Emp_Iniciales = :id AND ESTADO = 'A'"
            );
            $statement -> bindParam(':id',$user_id);
            $statement -> execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $response = $key['Emp_Usr_Correo'];
            }

            return $response;
        }

        //Obtiene el SUPID del empleado
        public function getSUPId($user_id){
            $con = parent::conexionSchott();
            $response = "";

            $statement = $con -> prepare(
                "SELECT SUPID FROM EMPLEADO WHERE EMPLEADOID = :userid"
            );
            $statement -> bindParam(':userid',$user_id);
            $statement -> execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $response = $key['SUPID'];
            }

            return $response;
        }

        //Obtiene el nombre del departamento del usuario
        public function getDepto ($user_id){
            $con = parent::conexionSchott();
            $response = "";
            $statement = $con -> prepare(
                "SELECT D.Dpto_Descripcion FROM EMPLEADO as E INNER JOIN Dpto as D on E.DeptoId = D.DeptoId WHERE EMPLEADOID = :id"
            );
            $statement -> bindParam(':id',$user_id);
            $statement -> execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $response = $key['Dpto_Descripcion'];
            }

            return $response;
        }
        
         //Obtiene el id del departamento del usuario
         public function getDeptoId($user_id){
            $con = parent::conexionSchott();
            $response = "";
            $statement = $con -> prepare(
                "SELECT DeptoId FROM EMPLEADO WHERE EMPLEADOID = :id"
            );
            $statement -> bindParam(':id',$user_id);
            $statement -> execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $response = $key['DeptoId'];
            }

            return $response;
        }

        public function getIdByName ($name){
            $con = parent::conexionSchott();
            $response = "";
            $statement = $con -> prepare(
                "SELECT EMPLEADOID FROM EMPLEADO WHERE EMP_NOMBRE = :nombre AND ESTADO = 'A'"
            );
            $statement -> bindParam(':nombre',$name);
            $statement -> execute();
            $result = $statement -> fetchAll();
            
            foreach ($result as $key) {
                $response = $key['EMPLEADOID'];
            }

            return $response;
        }

        public function isSupervisor($user_id){
            $con = parent::conexionSchott();
            $response = [];
            // $statement = $con -> prepare(
            //     "SELECT EMPLEADOID, EMP_NOMBRE, Deptoid, Pwd_Autoriza, correo, Autoriza_OC, ID_Oficina, Comprador, Notificacion
            //      FROM Usuarios_Compras WHERE EMPLEADOID = :usuario"
            // );
            $statement = $con -> prepare(
                "SELECT SUPID,sup_nombre,User_Autoriza FROM SUPERVISOR WHERE SUPID = :usuario AND Status = 'A'"
            );
            $statement -> bindParam(':usuario',$user_id);
            $statement -> execute();

            $result = $statement -> fetchAll();
            if ($statement -> rowCount() > 0 ){
                foreach ($result as $key) {
                    $datos = [
                        "sup"       => true,
                        "id"        => $key["SUPID"],
                        "nivel"     => $key["User_Autoriza"]
                    ];
                    array_push ($response,$datos);
                }    
            }else{
                $datos = [
                    "sup"   => false,
                    "id"    => "",
                    "nivel" => ""
                ];
                array_push ($response,$datos);
            }
            
            
            return $response;
        }

    }

        // $obj = new empleado();
        // $obj = $obj -> getRolUsuario(1820,'vales');
        // echo json_encode($obj);
    
    