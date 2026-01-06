<?php
include_once ('areas.php');
include_once ('empleado.php');
include_once ('../correo.php');
include_once ('archivos.php');
//include_once ('evidencias.php');

class auditoria extends conexion
{
    public function getFolio (){
        $con = parent::conexionAudits();
        $statement = $con -> prepare(
            "SELECT TOP 1 AUDIT_FOLIO From AUDITS ORDER BY AUDIT_FOLIO DESC"
        );
        $statement -> execute();
        $result = $statement -> fetch();
        if ($result){
        $id = $result[0] + 1;
        }else{
        $id = 1;
        }
        return $id;
    }

    public function getMyAudits($id){
        $con = parent::conexionAudits();
        $response = array();
        $statement = $con -> prepare(
            //"SELECT COUNT (desv_id) AS total, devs_stat AS estatus FROM desviaciones WHERE fecha_reporte >= '2023-01-01' AND devs_stat='Abierto' OR devs_stat='Cerrado' GROUP BY devs_stat"
            "SELECT        AUDITS.AUDIT_FOLIO, AUDITS.AUDIT_DATE, AUDITS.AUDITED_INITIALS, AUDIT_CATEGORY.CAT_NAME, AUDITS.INCISOS, AUDIT_PLAN.ID_USER, AUDITS.ID_AUDIT, AUDITS.ACIERTOS, AUDITS.CALIFICACION, AUDIT_PLAN.STATUS
            FROM            AUDITS INNER JOIN
                                     AUDIT_CATEGORY ON AUDITS.AUDIT_CAT = AUDIT_CATEGORY.AUDIT_CAT INNER JOIN
                                     AUDIT_PLAN ON AUDITS.AUDIT_FOLIO = AUDIT_PLAN.AUDIT_FOLIO
            WHERE        (AUDIT_PLAN.ID_USER = :id ) "
        );
        $statement -> bindParam(":id", $id);
        $statement -> execute();
        $result = $statement -> fetchAll();
        foreach ($result as $key) {
            $datos = [
                "categoria" => $key["CAT_NAME"],
                "auditado"  => $key["AUDITED_INITIALS"],
                "fecha" => $key["AUDIT_DATE"],
                "aud_folio" => $key["AUDIT_FOLIO"],
                "aciertos" => $key["ACIERTOS"],
                "incisos" => $key["INCISOS"],
                "estado" => $key["STATUS"],
                "score" => $key["CALIFICACION"]
            ];
            array_push ($response,$datos);
        } 

        echo json_encode ($response);
    }

    public function getAuditsPE($correo){
        $con = parent::conexionAudits();
        $response = array();
        $statement = $con -> prepare(
            //"SELECT COUNT (desv_id) AS total, devs_stat AS estatus FROM desviaciones WHERE fecha_reporte >= '2023-01-01' AND devs_stat='Abierto' OR devs_stat='Cerrado' GROUP BY devs_stat"
            "SELECT        AUDITS.AUDIT_FOLIO, AUDITS.AUDIT_DATE, AUDITS.AUDITED_INITIALS, AUDIT_CATEGORY.CAT_NAME, AUDIT_CATEGORY.INCISOS, AUDIT_PLAN.ID_USER, AUDITS.ID_AUDIT, AUDITS.ACIERTOS, AUDITS.CALIFICACION, AUDIT_PLAN.STATUS
            FROM            AUDITS INNER JOIN
                                     AUDIT_CATEGORY ON AUDITS.AUDIT_CAT = AUDIT_CATEGORY.AUDIT_CAT INNER JOIN
                                     AUDIT_PLAN ON AUDITS.AUDIT_FOLIO = AUDIT_PLAN.AUDIT_FOLIO INNER JOIN
									 AUDIT_AREAS ON AUDIT_PLAN.ID_AREA = AUDIT_AREAS.ID_AREA 
            WHERE        (AUDIT_AREAS.SUP_MAIL_ADDRESS = :correo ) "
        );
        $statement -> bindParam(":correo", $correo);
        $statement -> execute();
        $result = $statement -> fetchAll();
        foreach ($result as $key) {
            $datos = [
                "categoria" => $key["CAT_NAME"],
                "auditado"  => $key["AUDITED_INITIALS"],
                "fecha" => $key["AUDIT_DATE"],
                "aud_folio" => $key["AUDIT_FOLIO"],
                "aciertos" => $key["ACIERTOS"],
                "incisos" => $key["INCISOS"],
                "estado" => $key["STATUS"],
                "score" => $key["CALIFICACION"]
            ];
            array_push ($response,$datos);
        } 

        echo json_encode ($response);
    }

    public function getInfoAudit($id){
        $con = parent::conexionAudits();
        $response = array();
        $statement = $con -> prepare(
            //"SELECT COUNT (desv_id) AS total, devs_stat AS estatus FROM desviaciones WHERE fecha_reporte >= '2023-01-01' AND devs_stat='Abierto' OR devs_stat='Cerrado' GROUP BY devs_stat"
            "SELECT        AUDITS.AUDIT_FOLIO, AUDITS.AUDIT_DATE, AUDITS.AUDITED_INITIALS, AUDIT_CATEGORY.CAT_NAME, AUDIT_CATEGORY.INCISOS, AUDIT_PLAN.ID_USER, AUDITS.ID_AUDIT, AUDITS.ACIERTOS, AUDITS.CALIFICACION, AUDIT_PLAN.STATUS
            FROM            AUDITS INNER JOIN
                                     AUDIT_CATEGORY ON AUDITS.AUDIT_CAT = AUDIT_CATEGORY.AUDIT_CAT INNER JOIN
                                     AUDIT_PLAN ON AUDITS.AUDIT_FOLIO = AUDIT_PLAN.AUDIT_FOLIO
            WHERE        (AUDITS.AUDIT_FOLIO = :id ) "
        );
        $statement -> bindParam(":id", $id);
        $statement -> execute();
        $result = $statement -> fetchAll();
        foreach ($result as $key) {
            $datos = [
                "categoria" => $key["CAT_NAME"],
                "auditado"  => $key["AUDITED_INITIALS"],
                "fecha" => $key["AUDIT_DATE"],
                "aud_folio" => $key["AUDIT_FOLIO"],
                "aciertos" => $key["ACIERTOS"],
                "incisos" => $key["INCISOS"],
                "estado" => $key["STATUS"],
                "score" => $key["CALIFICACION"]
            ];
            array_push ($response,$datos);
        } 
        echo json_encode ($response);
    }

    public function getDateByFolio($folio) {
        try {
            // Conexión a la base de datos
            $con = parent::conexionAudits();
            $response = null;
    
            // Preparar la consulta
            $statement = $con->prepare(
                "SELECT TOP (1) [AUDIT_DATE]
                FROM AUDITS
                WHERE AUDIT_FOLIO = :id"
            );
    
            // Vincular parámetro
            $statement->bindParam(":id", $folio);
    
            // Ejecutar la consulta
            $statement->execute();
    
            // Obtener resultado
            $result = $statement->fetch(); // Traer solo una fila como array asociativo
    
            // Validar si hay resultado
            if ($result && isset($result['AUDIT_DATE'])) {
                $response = $result[0];
            }
    
            return $response;
        } catch (PDOException $e) {
            // Manejo de errores
            error_log("Error en getDateByFolio: " . $e->getMessage());
            return null;
        }
    }

    public function getEvidenciasPrevAudit($folio, $par){
        $con = parent::conexionAudits();
        $response = [];

        $statement = $con -> prepare(
            "SELECT  EVIDENCE.EVI_DESC, EVIDENCE.EVI_TYPE, EVIDENCE.ID_EVIDENCE, EVIDENCE.EVI_PATH, EVIDENCE.ID_AUDIT, EVIDENCE.ID_PARAGRAPH, PARAGRAPH.PAR_TITLE, PARAGRAPH.PAR_BODY
            FROM     PARAGRAPH INNER JOIN
            EVIDENCE ON PARAGRAPH.ID_PARAGRAPH = EVIDENCE.ID_PARAGRAPH WHERE ID_AUDIT = :id AND EVIDENCE.ID_PARAGRAPH = :par"
        );
        $statement -> bindParam(':id', $folio);
        $statement -> bindParam(':par', $par);
        $statement -> execute();
        $result = $statement -> fetchAll();
        foreach ($result as $key) {
            $datos = [
                "id"    => $key["ID_EVIDENCE"],
                "desc"  => $key["EVI_DESC"],
                "tipo"  => $key["EVI_TYPE"],
                "ruta"  => $key["EVI_PATH"],
                "titulo"  => $key["PAR_TITLE"],
                "pregunta" => $key["PAR_BODY"]
            ];
            array_push ($response, $datos);
        }
        echo json_encode ($response);
    }

    public function getAreaByFolio($folio) {
        try {
            // Conexión a la base de datos
            $con = parent::conexionAudits();
            $response = null;
    
            // Preparar y ejecutar consulta
            $statement = $con->prepare(
                "SELECT TOP (1)
                [AREA]
                FROM AUDITS
                WHERE AUDIT_FOLIO = :id"
            );
    
            $statement->bindParam(":id", $folio);
            $statement->execute();
    
            // Obtener la primera fila como un array asociativo
            $result = $statement->fetch();
    
            // Validar y asignar resultado
            if ($result && isset($result['AREA'])) {
                $response = $result[0];
            }
    
            return $response;
        } catch (PDOException $e) {
            // Manejo de errores
            error_log("Error en getAreaByFolio: " . $e->getMessage());
            return null;
        }
    }

    public function getSubGroupByFolio($folio) {
        try {
            // Conexión a la base de datos
            $con = parent::conexionAudits();
            $response = null;
    
            // Preparar y ejecutar consulta
            $statement = $con->prepare(
                "SELECT TOP (1)
                [SUBGRUPO]
                FROM AUDITS
                WHERE AUDIT_FOLIO = :id"
            );
    
            $statement->bindParam(":id", $folio);
            $statement->execute();
    
            // Obtener la primera fila como un array asociativo
            $result = $statement->fetch();
    
            // Validar y asignar resultado
            if ($result && isset($result['SUBGRUPO'])) {
                $response = $result[0];
            }
    
            return $response;
        } catch (PDOException $e) {
            // Manejo de errores
            error_log("Error en getSubGroupByFolio: " . $e->getMessage());
            return null;
        }
    }

    public function getFolioPrevAudit($fecha, $area, $subgrupo){
        $con = parent::conexionAudits();
        $response = "";
        $statement = $con -> prepare(
            "SELECT TOP (1) [ID_AUDIT]
            ,[AUDIT_FOLIO]
            ,[AUDIT_DATE]
            ,[AUDITED_INITIALS]
            ,[AUDIT_CAT]
            ,[ACIERTOS]
            ,[CALIFICACION]
            ,[AREA]
            ,[SUBGRUPO]
            FROM AUDITS
            WHERE AUDIT_DATE < :fecha AND AREA = :area AND SUBGRUPO = :subgrupo ORDER BY AUDIT_DATE DESC"
        );

        $statement -> bindParam(":fecha", $fecha);
        $statement -> bindParam(":area", $area);
        $statement -> bindParam(":subgrupo", $subgrupo);
        $statement -> execute();
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        $response = $result["AUDIT_FOLIO"];
        return $response;
    }

    public function getMyPendingAudits($id){
        $con = parent::conexionAudits();
        $response = array();
        $statement = $con -> prepare(
            //"SELECT COUNT (desv_id) AS total, devs_stat AS estatus FROM desviaciones WHERE fecha_reporte >= '2023-01-01' AND devs_stat='Abierto' OR devs_stat='Cerrado' GROUP BY devs_stat"
            "SELECT [ID_AUDIT]
                ,[FORTNIGHT]
                ,[YEAR]
                ,[STATUS]
                ,[AUDIT_FOLIO]
                ,[REAL_DATE]
                ,[ID_AREA]
                ,[ID_USER]
                ,[AUDIT_CAT]
            FROM [AUDITORIAS].[dbo].[AUDIT_PLAN]
            WHERE ID_USER = :id AND STATUS = 'PLANEADA' "
        );
        $statement -> bindParam(":id", $id);
        $statement -> execute();
        $result = $statement -> fetchAll();
        foreach ($result as $key) {
            $datos = [
                "id" => $key ["ID_AUDIT"],
                "quincena" => $key ["FORTNIGHT"],
                "año" => $key ["YEAR"],
                "estado" => $key ["STATUS"],
                "aud_folio" => $key ["AUDIT_FOLIO"],
                "fecha" => $key ["REAL_DATE"],
                "area" => $key ["ID_AREA"],
                "auditor" => $key ["ID_USER"],
                "categoria" => $key ["AUDIT_CAT"]
            ];
            array_push ($response,$datos);
        } 

        echo json_encode ($response);
    }

    public function getAudit($folio){
        $con = parent::conexionAudits();
        $response = array();
        $statement = $con -> prepare(
            //"SELECT COUNT (desv_id) AS total, devs_stat AS estatus FROM desviaciones WHERE fecha_reporte >= '2023-01-01' AND devs_stat='Abierto' OR devs_stat='Cerrado' GROUP BY devs_stat"
            "SELECT [ID_AUDIT]
                    ,[FORTNIGHT]
                    ,[YEAR]
                    ,[STATUS]
                    ,[AUDIT_FOLIO]
                    ,[REAL_DATE]
                    ,[ID_AREA]
                    ,[ID_USER]
                    ,[AUDIT_CAT]
                FROM [AUDITORIAS].[dbo].[AUDIT_PLAN]
                WHERE AUDIT_FOLIO = :id "
        );
        $statement -> bindParam(":id", $folio);
        $statement -> execute();
        $result = $statement -> fetchAll();
        foreach ($result as $key) {
            $datos = [
                "quincena" => $key["FORTNIGHT"],
                "fecha" => $key["REAL_DATE"],
                "year" => $key["YEAR"],
                "area" => $key["ID_AREA"], 
                "estado" => $key["STATUS"]
            ];
            array_push ($response,$datos);
        }

        echo json_encode ($response);
    }

    public function getInfoAuditsOld($cat, $folio){
        $con = parent::conexionAudits();
        $response = array();
        $statement = $con -> prepare(
            //"SELECT COUNT (desv_id) AS total, devs_stat AS estatus FROM desviaciones WHERE fecha_reporte >= '2023-01-01' AND devs_stat='Abierto' OR devs_stat='Cerrado' GROUP BY devs_stat"
            "SELECT       PARAGRAPH.ID_PARAGRAPH, PARAGRAPH.PAR_BODY, PARAGRAPH.PAR_TITLE, PARAGRAPH.PAR_ANSWER, AUDIT_CATEGORY.AUDIT_CAT
            FROM            PARAGRAPH INNER JOIN
                                     AUDIT_CATEGORY ON PARAGRAPH.AUDIT_CAT = AUDIT_CATEGORY.AUDIT_CAT
            WHERE        (AUDIT_CATEGORY.AUDIT_CAT = :cat)
			EXCEPT (SELECT       PARAGRAPH.ID_PARAGRAPH, PARAGRAPH.PAR_BODY, PARAGRAPH.PAR_TITLE, PARAGRAPH.PAR_ANSWER, AUDIT_CATEGORY.AUDIT_CAT
            FROM            PARAGRAPH INNER JOIN
                                     AUDIT_CATEGORY ON PARAGRAPH.AUDIT_CAT = AUDIT_CATEGORY.AUDIT_CAT INNER JOIN ANSWER ON PARAGRAPH.ID_PARAGRAPH = ANSWER.ID_PARAGRAPH
            WHERE        (AUDIT_CATEGORY.AUDIT_CAT = :cat AND ANSWER.AUDIT_FOLIO = :folio))"
        );
        $statement -> bindParam(":cat", $cat);
        $statement -> bindParam(":folio", $folio);
        $statement -> execute();
        $result = $statement -> fetchAll();
        foreach ($result as $key) {
            $datos = [
                "par_body" => $key["PAR_BODY"],
                "par_title"  => $key["PAR_TITLE"],
                "par_answer" => $key["PAR_ANSWER"],
                "par_id" => $key["ID_PARAGRAPH"],
                "audit_cat" => $key["AUDIT_CAT"]
            ];
            array_push ($response,$datos);
        }

        echo json_encode ($response);
    }

    public function getInfoAuditsFiltro($cat, $folio) {
        $con = parent::conexionAudits();
        $response = array();
    
            $statement = $con->prepare(
                /* "SELECT
                    PARAGRAPH.ID_PARAGRAPH,
                    PARAGRAPH.PAR_BODY,
                    PARAGRAPH.PAR_TITLE,
                    PARAGRAPH.PAR_ANSWER,
                    AUDIT_CATEGORY.AUDIT_CAT
                FROM
                    PARAGRAPH
                INNER JOIN
                    AUDIT_CATEGORY ON PARAGRAPH.AUDIT_CAT = AUDIT_CATEGORY.AUDIT_CAT
                LEFT JOIN
                    ANSWER ON ANSWER.ID_PARAGRAPH = PARAGRAPH.ID_PARAGRAPH
                    AND ANSWER.AUDIT_FOLIO = :folio
                WHERE
                    AUDIT_CATEGORY.AUDIT_CAT = :cat
                    AND ANSWER.ID_PARAGRAPH IS NULL
                ORDER BY
                    PARAGRAPH.PAR_GROUP ASC" */
                "SELECT
                    PARAGRAPH.ID_PARAGRAPH,
                    PARAGRAPH.PAR_BODY,
                    PARAGRAPH.PAR_TITLE,
                    PARAGRAPH.PAR_ANSWER,
                    AUDIT_CATEGORY.AUDIT_CAT
                FROM
                    PARAGRAPH
                INNER JOIN
                    AUDIT_CATEGORY ON PARAGRAPH.AUDIT_CAT = AUDIT_CATEGORY.AUDIT_CAT
                LEFT JOIN
                    ANSWER ON ANSWER.ID_PARAGRAPH = PARAGRAPH.ID_PARAGRAPH
                    AND ANSWER.AUDIT_FOLIO = :folio
                WHERE
                    AUDIT_CATEGORY.AUDIT_CAT = :cat
                    AND ANSWER.ID_PARAGRAPH IS NULL
                    AND NOT EXISTS (
                        SELECT 1
                        FROM EXCLUSIONES as E
                        WHERE E.ID_PAR = PARAGRAPH.ID_PARAGRAPH
                        AND E.AUDIT_FOLIO = '".$folio."'
                    )
                ORDER BY
                    PARAGRAPH.PAR_GROUP ASC;"
            );
            $statement->bindParam(":cat", $cat);
            $statement->bindParam(":folio", $folio);
    
        $statement->execute();
        $result = $statement->fetchAll();
    
        foreach ($result as $key) {
            $datos = [
                "par_body" => $key["PAR_BODY"],
                "par_title" => $key["PAR_TITLE"],
                "par_answer" => $key["PAR_ANSWER"],
                "par_id" => $key["ID_PARAGRAPH"],
                "audit_cat" => $key["AUDIT_CAT"]
            ];
            array_push($response, $datos);
        }
    
        echo json_encode($response);
    }

    public function getInfoAudits($cat) {
        $con = parent::conexionAudits();
        $response = array();

            $statement = $con->prepare(
                "SELECT
                    PARAGRAPH.ID_PARAGRAPH,
                    PARAGRAPH.PAR_BODY,
                    PARAGRAPH.PAR_TITLE,
                    PARAGRAPH.PAR_ANSWER,
                    AUDIT_CATEGORY.AUDIT_CAT
                FROM
                    PARAGRAPH
                INNER JOIN
                    AUDIT_CATEGORY ON PARAGRAPH.AUDIT_CAT = AUDIT_CATEGORY.AUDIT_CAT
                WHERE
                    AUDIT_CATEGORY.AUDIT_CAT = :cat
                ORDER BY
                    PARAGRAPH.PAR_GROUP ASC"
            );
            $statement->bindParam(":cat", $cat);
    
        $statement->execute();
        $result = $statement->fetchAll();
    
        foreach ($result as $key) {
            $datos = [
                "par_body" => $key["PAR_BODY"],
                "par_title" => $key["PAR_TITLE"],
                "par_answer" => $key["PAR_ANSWER"],
                "par_id" => $key["ID_PARAGRAPH"],
                "audit_cat" => $key["AUDIT_CAT"]
            ];
            array_push($response, $datos);
        }
    
        echo json_encode($response);
    }

    public function getExamples($par){
        $con = parent::conexionAudits();
        $response = array();
        $statement = $con -> prepare(
            //"SELECT COUNT (desv_id) AS total, devs_stat AS estatus FROM desviaciones WHERE fecha_reporte >= '2023-01-01' AND devs_stat='Abierto' OR devs_stat='Cerrado' GROUP BY devs_stat"
            "SELECT [ID_EXAMPLE]
            ,[EXA_BODY]
            ,[EXA_PATH]
            ,[EXA_TYPE]
            FROM [AUDITORIAS].[dbo].[EXAMPLES]
            WHERE        (ID_PARAGRAPH = :par)"
        );
        $statement -> bindParam(":par", $par);
        $statement -> execute();
        $result = $statement -> fetchAll();
        foreach ($result as $key) {
            $datos = [
                "id_example" => $key["ID_EXAMPLE"],
                "exa_body" => $key["EXA_BODY"],
                "exa_path"  => $key["EXA_PATH"],
                "exa_type" => $key["EXA_TYPE"]
            ];
            array_push ($response,$datos);
        }

        echo json_encode ($response);
    }


    public function getAuditsArea(){
        $con = parent::conexionAudits();
        $response = array();
        $statement = $con -> prepare("SELECT ID_AREA, DESC_AREA, DETAILS, SUP_MAIL_ADDRESS FROM AUDIT_AREAS WHERE IS_VISIBLE = 'TRUE'");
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

    public function registraAuditoria(){
        $con = parent::conexionAudits();
        $statement = $con -> prepare("UPDATE  ");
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


    public function createAuditoria($auditado, $categoria, $folio, $area, $subgrupo){
        //$c = new categorias();
        $fol = auditoria::getFolio();
        $con = parent::conexionAudits();
        $response = [];
        $fechaAuditoria       = new DateTime();
        $fechaAuditoria       = $fechaAuditoria -> format ('Y-m-d H:i:s');

        //$categoriaId          = $c -> getCategoriaId($categoria);
        $categoriaId = $categoria;
        $statement = $con -> prepare(
            "INSERT INTO AUDITS (AUDIT_FOLIO, AUDIT_DATE, AUDITED_INITIALS, AUDIT_CAT, AREA, SUBGRUPO) VALUES (:folio, :fecha, :auditado, :categoria, :area, :subgrupo)"
        );

        $statement -> bindParam (':folio',$fol);
        $statement -> bindParam (':fecha',$fechaAuditoria);
        $statement -> bindParam (':auditado',$auditado);
        $statement -> bindParam (':categoria',$categoriaId);
        $statement -> bindParam (':area', $area);
        $statement -> bindParam (':subgrupo', $subgrupo);

        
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
                "exito" => true,
                "folio" => $fol
/*                 "files" => $rar */
            ];
            $res = auditoria::regAuditoria($folio, $fol);
            
        }else {
            $response =[
                "exito" => false, 
                "folio" => $fol
            ];
        }
        
        echo json_encode ($response);
        
    }

    public function regAuditoria($folio, $aud_folio){
        $con = parent::conexionAudits();
        $response = "";
        $fechaAuditoria       = new DateTime();
        $fechaAuditoria       = $fechaAuditoria -> format ('Y-m-d H:i:s');

        
        $statement = $con -> prepare(
            "UPDATE AUDIT_PLAN SET AUDIT_FOLIO = :aud_folio, REAL_DATE = :fecha, STATUS = 'REALIZADA' WHERE ID_AUDIT = :folio"
        );

        $statement -> bindParam (':folio',$folio);
        $statement -> bindParam (':fecha',$fechaAuditoria);
        $statement -> bindParam (':aud_folio',$aud_folio);


        if($statement -> execute()){
            /* $rar = $ar -> uploadEvidence($folio);
            $correo = $c -> sendNotificacion($correo1,$correo2,$empleadoNombre,$responsable,$descripcion,$fechaReporte, $folio); */
            $response = true;

        }else {
            $response = false;
        }

        return $response;
        
    }
   
}

?>