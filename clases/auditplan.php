<?php

include "conexion.php";
//include_once ('evidencias.php');


class auditplan extends conexion
{

    public function getAllPlans($year){
        $con = parent::conexionAudits();
        $response = array();
        $statement = $con -> prepare(
            "SELECT        AUDIT_PLAN.YEAR, AUDIT_PLAN.FORTNIGHT, AUDIT_PLAN.ID_AUDIT, AUDIT_PLAN.AUDIT_FOLIO, AUDIT_PLAN.STATUS, AUDIT_PLAN.REAL_DATE, AUDIT_PLAN.ID_AREA, AUDIT_PLAN.ID_USER, AUDIT_AREAS.DESC_AREA, 
            AUDIT_PLAN.AUDIT_CAT, AUDIT_CATEGORY.DESC_CAT, AUDIT_CATEGORY.CAT_NAME, AUDIT_PLAN.ID_AUDIT, AUDIT_PLAN.FORTNIGHT, AUDIT_PLAN.YEAR, AUDIT_PLAN.STATUS, AUDIT_PLAN.AUDIT_FOLIO, 
            AUDIT_PLAN.REAL_DATE, AUDIT_PLAN.ID_AREA, AUDIT_PLAN.ID_USER, AUDIT_PLAN.AUDIT_CAT
FROM            AUDIT_AREAS INNER JOIN
            AUDIT_PLAN ON AUDIT_AREAS.ID_AREA = AUDIT_PLAN.ID_AREA INNER JOIN
            AUDIT_CATEGORY ON AUDIT_PLAN.AUDIT_CAT = AUDIT_CATEGORY.AUDIT_CAT
WHERE        (AUDIT_PLAN.YEAR = :ano)
ORDER BY AUDIT_PLAN.FORTNIGHT DESC"
        );
        $statement -> bindParam (':ano', $year);
        $statement -> execute();
        $result = $statement -> fetchAll();

        foreach ($result as $key) {

            $datos = [
                "id" => $key["ID_AUDIT"],
                "quincena" => $key["FORTNIGHT"],
                "estado"  => $key["STATUS"],
                "folio"   => $key["AUDIT_FOLIO"],
                "area"   => $key["DESC_AREA"],
                "categoria" => $key["CAT_NAME"],
                "user"   => $key["ID_USER"]
            ];
            
            array_push ($response,$datos);
        }

        echo json_encode($response);
    }

    public function getPlanInfo($id){
        $con = parent::conexionAudits();
        $response = array();
        $statement = $con -> prepare(
            "SELECT   *
FROM            AUDIT_AREAS INNER JOIN
            AUDIT_PLAN ON AUDIT_AREAS.ID_AREA = AUDIT_PLAN.ID_AREA INNER JOIN
            AUDIT_CATEGORY ON AUDIT_PLAN.AUDIT_CAT = AUDIT_CATEGORY.AUDIT_CAT INNER JOIN
            SUBGRUPO ON SUBGRUPO.ID_SUBGRUPO = AUDIT_PLAN.ID_SUBGRUPO
WHERE        (AUDIT_PLAN.ID_AUDIT = :id)"
        );
        $statement -> bindParam (':id', $id);
        $statement -> execute();
        $result = $statement -> fetchAll();

        foreach ($result as $key) {

            $datos = [
                "id" => $key["ID_AUDIT"],
                "quincena" => $key["FORTNIGHT"],
                "estado"  => $key["STATUS"],
                "year"  => $key["YEAR"],
                "folio"   => $key["AUDIT_FOLIO"],
                "area"   => $key["DESC_AREA"],
                "categoria" => $key["CAT_NAME"],
                "idsub" => $key["ID_SUBGRUPO"],
                "descsub" => $key["DESC_SUBGRUPO"],
                "user"   => $key["ID_USER"]
            ];
            
            array_push ($response,$datos);
        }

        echo json_encode($response);
    }

    public function existePlan($area, $categoria, $ano, $quincena, $subgrupo){
        $con = parent::conexionAudits();
        $response = [];

        $statement = $con -> prepare(
            "SELECT COUNT(ID_AUDIT) AS m FROM AUDIT_PLAN WHERE 
            FORTNIGHT = :quincena AND 
            YEAR = :ano AND 
            ID_AREA = :area AND 
            AUDIT_CAT = :categoria AND
            ID_SUBGRUPO = :subgrupo"
        );

        $statement -> bindParam (':quincena', $quincena);
        $statement -> bindParam (':area', $area);
        $statement -> bindParam (':ano', $ano);
        $statement -> bindParam (':categoria',$categoria);
        $statement -> bindParam (':subgrupo',$subgrupo);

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

    public function addToPlan($area, $categoria, $año, $auditor, $quincena, $subgrupo){
        $con = parent::conexionAudits();
        $response = [];
        
        $statement = $con -> prepare(
            "INSERT INTO AUDIT_PLAN (ID_AREA, AUDIT_CAT, YEAR, ID_USER, FORTNIGHT, STATUS, ID_SUBGRUPO) 
            VALUES (:area, :categoria, :ano, :auditor, :quincena, 'PLANEADA', :sub)"
        );

        $statement -> bindParam (':quincena', $quincena);
        $statement -> bindParam (':area', $area);
        $statement -> bindParam (':ano',$año);
        $statement -> bindParam (':categoria',$categoria);
        $statement -> bindParam (':auditor', $auditor);
        $statement -> bindParam (':sub', $subgrupo);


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

    public function delPlan($id){
        $con = parent::conexionAudits();
        $response = [];
        
        $statement = $con -> prepare(
            "DELETE FROM AUDIT_PLAN WHERE ID_AUDIT = :id"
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

    public function updatePlan($id, $user, $area){
        $con = parent::conexionAudits();
        $response = [];
        
        $statement = $con -> prepare(
            "UPDATE AUDIT_PLAN SET ID_USER = :user, ID_AREA = :area WHERE ID_AUDIT = :id"
        );

        $statement -> bindParam (':id', $id);
        $statement -> bindParam (':area', $area);
        $statement -> bindParam (':user', $user);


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

    public function updatePlanStatus($folio, $status){
        $con = parent::conexionAudits();
        $response = [];
        
        $statement = $con -> prepare(
            "UPDATE AUDIT_PLAN SET STATUS = :estatus WHERE AUDIT_FOLIO = :id"
        );

        $statement -> bindParam (':id', $folio);
        $statement -> bindParam (':estatus', $status);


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

    public function getPlanByAuditor($id, $año){
        $con = parent::conexionAudits();

        $response = array();
        $statement =  $con->prepare(
            "SELECT * FROM AUDITORIAS.dbo.AUDIT_PLAN INNER JOIN AUDITORIAS.dbo.AUDIT_AREAS ON AUDIT_AREAS.ID_AREA = AUDIT_PLAN.ID_AREA INNER JOIN AUDITORIAS.dbo.SUBGRUPO ON SUBGRUPO.ID_SUBGRUPO = AUDIT_PLAN.ID_SUBGRUPO WHERE ID_USER = :id AND AUDIT_PLAN.YEAR = :ano"
        );
        $statement->bindParam(':id', $id);
        $statement->bindParam(':ano', $año);
        $statement->execute();

        $result = $statement->fetchAll();

        foreach ($result as $key) {
            $datos = [
                "id" => $key["ID_AUDIT"],
                "area" => $key["DESC_AREA"],
                "estatus" => $key["STATUS"],
                "quincena" => $key["FORTNIGHT"],
                "auditor" => $key["ID_USER"],
                "año" => $key["YEAR"],
                "pest" => $key["SUP_MAIL_ADDRESS"],
                "sub" => $key["DESC_SUBGRUPO"],
                "folio" => $key["AUDIT_FOLIO"]
            ];
            array_push($response, $datos);
        }
        echo json_encode($response);
}

public function getPlanPE($correo, $año){
    $con = parent::conexionAudits();

    $response = array();
    $statement =  $con->prepare(
        "SELECT * FROM AUDITORIAS.dbo.AUDIT_PLAN INNER JOIN AUDITORIAS.dbo.AUDIT_AREAS ON AUDIT_AREAS.ID_AREA = AUDIT_PLAN.ID_AREA INNER JOIN AUDITORIAS.dbo.SUBGRUPO ON SUBGRUPO.ID_SUBGRUPO = AUDIT_PLAN.ID_SUBGRUPO WHERE SUP_MAIL_ADDRESS = :correo AND AUDIT_PLAN.YEAR = :ano"
    );
    $statement->bindParam(':correo', $correo);
    $statement->bindParam(':ano', $año);
    $statement->execute();

    $result = $statement->fetchAll();

    foreach ($result as $key) {
        $datos = [
            "id" => $key["ID_AUDIT"],
            "area" => $key["DESC_AREA"],
            "estatus" => $key["STATUS"],
            "quincena" => $key["FORTNIGHT"],
            "auditor" => $key["ID_USER"],
            "año" => $key["YEAR"],
            "pest" => $key["SUP_MAIL_ADDRESS"],
            "sub" => $key["DESC_SUBGRUPO"],
            "folio" => $key["AUDIT_FOLIO"]
        ];
        array_push($response, $datos);
    }
    echo json_encode($response);
}

public function getPlanAdmin($año){
    $con = parent::conexionAudits();

    $response = array();
    $statement =  $con->prepare(
        "SELECT * FROM AUDIT_PLAN INNER JOIN AUDIT_AREAS ON AUDIT_AREAS.ID_AREA = AUDIT_PLAN.ID_AREA INNER JOIN SUBGRUPO ON SUBGRUPO.ID_SUBGRUPO = AUDIT_PLAN.ID_SUBGRUPO WHERE AUDIT_PLAN.YEAR = :ano"
    );
    $statement->bindParam(':ano', $año);
    $statement->execute();

    $result = $statement->fetchAll();

    foreach ($result as $key) {
        $datos = [
            "id" => $key["ID_AUDIT"],
            "area" => $key["DESC_AREA"],
            "estatus" => $key["STATUS"],
            "quincena" => $key["FORTNIGHT"],
            "año" => $key["YEAR"],
            "auditor" => $key["ID_USER"],
            "pest" => $key["SUP_MAIL_ADDRESS"],
            "sub" => $key["DESC_SUBGRUPO"],
            "folio" => $key["AUDIT_FOLIO"]
        ];
        array_push($response, $datos);
    }
    echo json_encode($response);
}

public function getAuditsResult($folio){
    $con = parent::conexionAudits();

    $response = array();
    $statement =  $con->prepare(
        "SELECT *
        FROM [AUDITORIAS].[dbo].[AUDITS] 
        INNER JOIN ANSWER ON AUDITS.AUDIT_FOLIO = ANSWER.AUDIT_FOLIO 
        INNER JOIN PARAGRAPH ON ANSWER.ID_PARAGRAPH = PARAGRAPH.ID_PARAGRAPH 
        WHERE AUDITS.AUDIT_FOLIO = :folio ORDER BY PAR_GROUP ASC"
    );
    $statement->bindParam(':folio', $folio);
    $statement->execute();

    $result = $statement->fetchAll();

    foreach ($result as $key) {
        $datos = [
            "fecha" => $key["AUDIT_DATE"],
            "acierto" => $key["ACIERTO"],
            "auditado" => $key["AUDITED_INITIALS"],
            "area" => $key["AREA"],
            "subgrupo" => $key["SUBGRUPO"],
            "respuesta" => $key["RESP_"],
            "p_evaluar" => $key["PAR_TITLE"],
            "p_verif" => $key["PAR_BODY"],
            "p_group" => $key["PAR_GROUP"],
            "folio" => $key["AUDIT_FOLIO"],
            "aciertos" => $key["ACIERTOS"],
            "calificacion" => $key["CALIFICACION"]
        ];
        array_push($response, $datos);
    }
    echo json_encode($response);
}

    public function getPlanByUser($id){
            $con = parent::conexionAudits();
    
            $response = array();
            $statement =  $con->prepare(
                "SELECT AUDIT_AREAS.ID_AREA, CAT_NAME, DESC_AREA, STATUS, FORTNIGHT, YEAR FROM AUDIT_PLAN INNER JOIN AUDIT_AREAS ON AUDIT_PLAN.ID_AREA = AUDIT_AREAS.ID_AREA INNER JOIN AUDIT_CATEGORY ON AUDIT_PLAN.AUDIT_CAT = AUDIT_CATEGORY.AUDIT_CAT WHERE ID_USER = :user  ORDER BY ID_AUDIT DESC"
            );
            $statement->bindParam(':user', $id);
            $statement->execute();
    
            $result = $statement->fetchAll();
    
            foreach ($result as $key) {
                $datos = [
                    "id" => $key["ID_AREA"],
                    "categoria" => $key["CAT_NAME"],
                    "area" => $key["DESC_AREA"],
                    "estatus" => $key["STATUS"],
                    "quincena" => $key["FORTNIGHT"],
                    "año" => $key["YEAR"]
                ];
                array_push($response, $datos);
            }
            echo json_encode($response);
    }
}

?>