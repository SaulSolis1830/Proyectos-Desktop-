<?php

    class plan extends conexion{
        
        public function getPlan($user, $fortnight){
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
                    "cat_name" => $key['CAT_NAME']
                ];
                array_push ($response,$datos);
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
            foreach ($result as $key) {
                $response = $key['ID_AREA'];
            }
            return $response;
        }
    }

    
    //$areas = new areas();
    //$areas -> getAreas();
?>