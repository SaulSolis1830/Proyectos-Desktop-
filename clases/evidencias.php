<?php
    include_once "conexion.php";
    class evidencias extends conexion{

        public function getEvidenciasbyFolio ($folio){
            $con = parent::conexionAudits();
            $response = [];

            $statement = $con -> prepare(
                "SELECT * FROM EVIDENCE WHERE ID_AUDIT = :id"
            );
            $statement -> bindParam(':id', $folio);
            $statement -> execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $datos = [
                    "id"    => $key["ID_EVIDENCE"],
                    "desc"  => $key["EVI_DESC"],
                    "tipo"  => $key["EVI_TYPE"],
                    "ruta"  => $key["EVI_PATH"],
                    "pregunta"  => $key["ID_PARAGRAPH"]
                ];
                array_push ($response, $datos);
            }
            echo json_encode ($response);
        }

        public function getEvidenciasbyAudit ($folio){
            $con = parent::conexionAudits();
            $response = [];

            $statement = $con -> prepare(
                "SELECT  EVIDENCE.EVI_DESC, EVIDENCE.EVI_TYPE, EVIDENCE.ID_EVIDENCE, EVIDENCE.EVI_PATH, EVIDENCE.ID_AUDIT, EVIDENCE.ID_PARAGRAPH, PARAGRAPH.PAR_TITLE, PARAGRAPH.PAR_BODY
                FROM     PARAGRAPH INNER JOIN
                EVIDENCE ON PARAGRAPH.ID_PARAGRAPH = EVIDENCE.ID_PARAGRAPH WHERE ID_AUDIT = :id"
            );
            $statement -> bindParam(':id', $folio);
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

        public function getEvidenciasPrevAudit ($folio, $par){
            $con = parent::conexionAudits();
            $response = [];

            $statement = $con -> prepare(
                "SELECT  EVIDENCE.EVI_DESC, EVIDENCE.EVI_TYPE, EVIDENCE.ID_EVIDENCE, EVIDENCE.EVI_PATH, EVIDENCE.ID_AUDIT, EVIDENCE.ID_PARAGRAPH, PARAGRAPH.PAR_TITLE, PARAGRAPH.PAR_BODY
                FROM     PARAGRAPH INNER JOIN
                EVIDENCE ON PARAGRAPH.ID_PARAGRAPH = EVIDENCE.ID_PARAGRAPH WHERE ID_AUDIT = :id AND ID_PARAGRAPH = :par"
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

        public function createEvidencias($folio, $par, $men, $ruta, $tipo, $folder){
            $con = parent::conexionAudits();
            $response = [];

            $statement = $con -> prepare(
                "INSERT INTO EVIDENCE(EVI_DESC, EVI_TYPE, EVI_PATH, ID_PARAGRAPH, ID_AUDIT) VALUES (:men,:tipo,:ruta, :par, :id)"
            );

            $statement -> bindParam(':id', $folio);
            $statement -> bindParam(':par', $par);
            $statement -> bindParam(':ruta', $ruta);
            $statement -> bindParam(':tipo', $tipo);
            $statement -> bindParam(':men', $men);

            if(!$statement){
                $response = [
                    "filas" => 0,
                    "error" => $con->errorInfo()
                ];
                echo json_encode($response);
            }

            if($statement -> execute()){
                $response = [
                    "exito" => true
                ];
            }else{
                $response = [
                    "exito" => false
                ];
            }
            
        }   
    }

    //$evi = new evidencias();
    //$evi -> createEvidencias('415','archivos/407/evidencia/archivo1.jpg','IMG','Observador');

