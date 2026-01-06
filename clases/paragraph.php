<?php
include_once ('areas.php');
include_once ('empleado.php');
include_once ('../correo.php');
include_once ('archivos.php');
//include_once ('evidencias.php');

class paragraph extends conexion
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

    public function getMyParagraphs(){
        $con = parent::conexionAudits();
        $response = array();
        $statement = $con -> prepare(
            //"SELECT COUNT (desv_id) AS total, devs_stat AS estatus FROM desviaciones WHERE fecha_reporte >= '2023-01-01' AND devs_stat='Abierto' OR devs_stat='Cerrado' GROUP BY devs_stat"
            "SELECT        AUDIT_CATEGORY.DESC_CAT, AUDIT_CATEGORY.CAT_NAME, PARAGRAPH.PAR_TITLE, PARAGRAPH.PAR_BODY, PARAGRAPH.ID_PARAGRAPH, PARAGRAPH.PAR_ANSWER, PARAGRAPH.AUDIT_CAT, 
                PARAGRAPH.PAR_GROUP
            FROM    AUDIT_CATEGORY INNER JOIN
                PARAGRAPH ON AUDIT_CATEGORY.AUDIT_CAT = PARAGRAPH.AUDIT_CAT 
            ORDER BY PARAGRAPH.PAR_GROUP ASC"
        );
        $statement -> execute();
        $result = $statement -> fetchAll();
        foreach ($result as $key) {
            $datos = [
                "categoria" => $key["DESC_CAT"],
                "titulo"  => $key["PAR_TITLE"],
                "cuerpo" => $key["PAR_BODY"],
                "correcto" => $key["PAR_ANSWER"],
                "grupo" => $key["PAR_GROUP"],
                "id" => $key["ID_PARAGRAPH"]
            ];
            array_push ($response,$datos);
        }
        echo json_encode ($response);
    }

    public function getParagraph($id){
        $con = parent::conexionAudits();
        $response = array();
        $statement = $con -> prepare(
            //"SELECT COUNT (desv_id) AS total, devs_stat AS estatus FROM desviaciones WHERE fecha_reporte >= '2023-01-01' AND devs_stat='Abierto' OR devs_stat='Cerrado' GROUP BY devs_stat"
            "SELECT        AUDIT_CATEGORY.DESC_CAT, AUDIT_CATEGORY.CAT_NAME, PARAGRAPH.PAR_TITLE, PARAGRAPH.PAR_BODY, PARAGRAPH.ID_PARAGRAPH, PARAGRAPH.PAR_ANSWER, PARAGRAPH.AUDIT_CAT, 
                PARAGRAPH.PAR_GROUP
            FROM    AUDIT_CATEGORY INNER JOIN
                PARAGRAPH ON AUDIT_CATEGORY.AUDIT_CAT = PARAGRAPH.AUDIT_CAT 
            WHERE PARAGRAPH.ID_PARAGRAPH = :id"
        );
        $statement -> bindParam(':id', $id);
        $statement -> execute();
        $result = $statement -> fetchAll();
        foreach ($result as $key) {
            $datos = [
                "categoria" => $key["DESC_CAT"],
                "titulo"  => $key["PAR_TITLE"],
                "cuerpo" => $key["PAR_BODY"],
                "correcto" => $key["PAR_ANSWER"],
                "grupo" => $key["PAR_GROUP"],
                "id" => $key["ID_PARAGRAPH"]
            ];
            array_push ($response,$datos);
        }
        echo json_encode ($response);
    }

    public function updatePar($id, $titulo, $cuerpo, $grupo, $resp){
        $con = parent::conexionAudits();
        $response = [];

        $statement = $con -> prepare(
            "UPDATE PARAGRAPH SET
                PAR_TITLE = :titulo
                ,PAR_BODY = :cuerpo
                ,PAR_GROUP = :grupo
                ,PAR_ANSWER = :resp
            WHERE ID_PARAGRAPH = :id"
        );

        $statement -> bindParam (':titulo',$titulo);
        $statement -> bindParam (':cuerpo',$cuerpo);
        $statement -> bindParam (':grupo',$grupo);
        $statement -> bindParam (':resp', $resp);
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

public function getNumPreguntas($cat){
    $con = parent::conexionAudits();

    $statement = $con->prepare(
        "SELECT COUNT(ID_PARAGRAPH) AS m
        FROM PARAGRAPH
        WHERE AUDIT_CAT= :cat"
    );

    $statement->bindParam(':cat', $cat);

    $statement->execute();

    $result = $statement->fetch(PDO::FETCH_ASSOC);
    
    // Retornar solo el valor de 'm' en lugar del array completo
    return $result['m'];
}

public function updParIncisos($incisos, $cat){
    $con = parent::conexionAudits();

    $statement = $con->prepare(
        "UPDATE AUDIT_CATEGORY
        SET INCISOS = :inc
        WHERE AUDIT_CAT= :cat"
    );

    $statement->bindParam(':inc', $incisos);
    $statement->bindParam(':cat', $cat);

    $statement -> execute();
}

public function insertPar($titulo, $cuerpo, $grupo, $resp) {

        $con = parent::conexionAudits();
        $response = [];

        $statement = $con->prepare(
            "INSERT INTO PARAGRAPH
                (PAR_TITLE, PAR_BODY, PAR_ANSWER, AUDIT_CAT, PAR_GROUP)
            VALUES (:titulo, :cuerpo, :resp, '1', :grupo)"
        );

        $statement->bindParam(':titulo', $titulo);
        $statement->bindParam(':cuerpo', $cuerpo);
        $statement->bindParam(':grupo', $grupo);
        $statement->bindParam(':resp', $resp);

        if ($statement->execute()) {
            $response = [
                "exito" => true,
                // "files" => $rar // Puedes descomentar si es necesario
            ];
            // Cambiar paragraph:: por $this-> ya que está dentro de la misma clase
            $audit_cat = 1;
            $incisos = $this->getNumPreguntas($audit_cat); // Obtener número de preguntas
            $this->updParIncisos($incisos, $audit_cat);    // Actualizar incisos
        } else {
            $response = [
                "exito" => false
            ];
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

    public function getInfoAudits($cat){
        $con = parent::conexionAudits();
        $response = array();
        $statement = $con -> prepare(
            //"SELECT COUNT (desv_id) AS total, devs_stat AS estatus FROM desviaciones WHERE fecha_reporte >= '2023-01-01' AND devs_stat='Abierto' OR devs_stat='Cerrado' GROUP BY devs_stat"
            "SELECT       PARAGRAPH.ID_PARAGRAPH, PARAGRAPH.PAR_BODY, PARAGRAPH.PAR_TITLE, PARAGRAPH.PAR_ANSWER, AUDIT_CATEGORY.AUDIT_CAT
            FROM            PARAGRAPH INNER JOIN
                                     AUDIT_CATEGORY ON PARAGRAPH.AUDIT_CAT = AUDIT_CATEGORY.AUDIT_CAT
            WHERE        (AUDIT_CATEGORY.AUDIT_CAT = :cat)"
        );
        $statement -> bindParam(":cat", $cat);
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

    public function deletePar($id){
        $con = parent::conexionAudits();
        $response = [];

        $statement = $con -> prepare(
            "DELETE FROM PARAGRAPH
             WHERE ID_PARAGRAPH = :id"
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

        $incisos = paragraph::getNumPreguntas('1');
            paragraph::updParIncisos($incisos, '1');

        echo json_encode ($response);
}

    public function regAuditoria($folio, $aud_folio){
        $con = parent::conexionAudits();
        $response = [];
        $fechaAuditoria       = new DateTime();
        $fechaAuditoria       = $fechaAuditoria -> format ('Y-m-d H:i:s');

        
        $statement = $con -> prepare(
            "UPDATE AUDIT_PLAN SET AUDIT_FOLIO = :aud_folio, REAL_DATE = :fecha, STATUS = 'REALIZADA' WHERE ID_AUDIT = :folio"
        );

        $statement -> bindParam (':folio',$folio);
        $statement -> bindParam (':fecha',$fechaAuditoria);
        $statement -> bindParam (':aud_folio',$aud_folio);

        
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
   
}

?>