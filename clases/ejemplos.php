<?php
    include_once "conexion.php";
    class ejemplo extends conexion{

        public function getEjemplosbyFolio ($folio){
            $con = parent::conexionAudits();
            $response = [];

            $statement = $con -> prepare(
                "SELECT * FROM EXAMPLES WHERE ID_PARAGRAPH = :id"
            );
            $statement -> bindParam(':id', $folio);
            $statement -> execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $datos = [
                    "id"    => $key["ID_EXAMPLE"],
                    "desc"  => $key["EXA_BODY"],
                    "tipo"  => $key["EXA_TYPE"],
                    "ruta"  => $key["EXA_PATH"],
                    "pregunta"  => $key["ID_PARAGRAPH"]
                ];
                array_push ($response, $datos);
            }
            echo json_encode ($response);
        }

        public function deleteImagen($id){
            $con = parent::conexionAudits();
            $response = [];
    
            $statement = $con -> prepare(
                "DELETE FROM EXAMPLES
                 WHERE ID_EXAMPLE = :id"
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

        public function getEjemplosbyAudit ($folio){
            $con = parent::conexionAudits();
            $response = [];

            $statement = $con -> prepare(
                "SELECT  EXAMPLES.EXA_BODY, EXAMPLES.EXA_TYPE, EXAMPLES.ID_EXAMPLE, EXAMPLES.EXA_PATH, EVIDENCE.ID_PARAGRAPH, PARAGRAPH.PAR_TITLE, PARAGRAPH.PAR_BODY
                FROM     PARAGRAPH INNER JOIN
                EXAMPLES ON PARAGRAPH.ID_PARAGRAPH = EXAMPLES.ID_PARAGRAPH WHERE ID_PARAGRAPH = :id"
            );
            $statement -> bindParam(':id', $folio);
            $statement -> execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $datos = [
                    "id"    => $key["ID_EXAMPLE"],
                    "desc"  => $key["EXA_BODY"],
                    "tipo"  => $key["EXA_TYPE"],
                    "ruta"  => $key["EXA_PATH"],
                    "pregunta"  => $key["ID_PARAGRAPH"],
                    "titulo"  => $key["PAR_TITLE"]
                ];
                array_push ($response, $datos);
            }
            echo json_encode ($response);
        }

        public function createEjemplos($par, $men, $ruta, $tipo){
            $con = parent::conexionAudits();
            $response = [];

            $statement = $con -> prepare(
                "INSERT INTO EXAMPLES(EXA_BODY, EXA_TYPE, EXA_PATH, ID_PARAGRAPH) VALUES (:men,:tipo,:ruta, :par)"
            );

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

