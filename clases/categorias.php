<?php
    include_once ('empleado.php');
    include_once ('conexion.php');
    
    class categorias extends conexion{

        public function getFolio (){
            $con = parent::conexionAudits();
            $statement = $con -> prepare(
                "SELECT TOP 1 AUDIT_CAT From AUDIT_CATEGORY ORDER BY AUDIT_CAT DESC"
            );
            $statement -> execute();
            $result = $statement -> fetch();
            $id = $result[0] + 1;
            
            return $id;
        }

        public function getCategorias(){
            $response = array();
            $con = parent::conexionAudits();
            $statement = $con -> prepare(
                "SELECT * FROM AUDIT_CATEGORY"
            );
            $statement->execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $datos = [
                    "id" => $key['AUDIT_CAT'],
                    "name" => $key['CAT_NAME'],
                    "desc" => $key['DESC_CAT']
                ];
                array_push ($response,$datos);
            }
            echo json_encode ($response);
        }

        public function addCategoria($nombre, $descripcion){
            $con = parent::conexionAudits();
            $response = [];
   
            $statement = $con -> prepare(
                "INSERT INTO AUDIT_CATEGORY
                ([DESC_CAT]
                ,[CAT_NAME])
          VALUES (:des_cat, :name_cat)"
            );
    
            $statement -> bindParam (':des_cat',$descripcion);
            $statement -> bindParam (':name_cat',$nombre);
    
            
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

        public function getCategoriaName($cat_id){
            $con = parent::conexionAudits();
            $response = "";
            $statement = $con -> prepare(
                "SELECT CAT_NAME FROM AUDIT_CATEGORY WHERE AUDIT_CAT = :id"
            );
            $statement->bindParam (':id',$cat_id);
            $statement->execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $response = $key['CAT_NAME'];
            }
            return $response;
        }

        public function getCategoriaId($cat_name){
            $con = parent::conexionAudits();
            $response = "";
            $statement = $con -> prepare(
                "SELECT AUDIT_CAT FROM AUDIT_CATEGORY WHERE CAT_NAME = :id"
            );
            $statement->bindParam (':id',$cat_name);
            $statement->execute();
            $result = $statement -> fetchAll();
            foreach ($result as $key) {
                $response = $key['AUDIT_CAT'];
            }
            return $response;
        }

    public function createCategoria(){
        $c = new correo();
        $a = new areas();
        $e = new empleado();
        $ar = new archivos();
        $folio = categorias::getFolio();
        $con = parent::conexionAudits();
        $response = [];

        $observador         = $_POST['desviacion-observador'];
        $fechaReporte       = new DateTime();
        $fechaReporte       = $fechaReporte -> format ('Y-m-d H:i:s');
        $area               = $_POST['desviacion-area'];
        $tipo               = $_POST['desviacion-tipo'];
        $clasificacion      = $_POST['desviacion-clasificacion'];
        $descripcion        = $_POST['desviacion-desc'];
        $acciones           = $_POST['desviacion-acciones'];
        $responsable        = $_POST['desviacion-responsable'];

        $empleadoNombre     = $e -> getUserName($observador);
        $departamento       = $e -> getDepto($observador);
        $areaNombre         = $a -> getAreaName($area); 
        $correo1            = $e -> getEmailById($observador);
        $correo2            = $e -> getEmailByInitial($responsable);
        $estatus            = "Abierto";
        
        $statement = $con -> prepare(
            "INSERT INTO DESVIACIONES (desv_obsv,desv_area_obsv,fecha_reporte,desv_area,desv_tipo,desv_clas,desv_desc,desv_sugerencias,desv_resp,devs_stat) VALUES (:observador,:departamento,:fecha,:area,:tipo,:clasificacion,:descripcion,:sugerencias,:responsable,:estatus)"
        );

        $statement -> bindParam (':observador',$empleadoNombre);
        $statement -> bindParam (':departamento',$departamento);
        $statement -> bindParam (':fecha',$fechaReporte);
        $statement -> bindParam (':area',$areaNombre);
        $statement -> bindParam (':tipo',$tipo);
        $statement -> bindParam (':clasificacion',$clasificacion);
        $statement -> bindParam (':descripcion',$descripcion);
        $statement -> bindParam (':sugerencias',$acciones);
        $statement -> bindParam (':responsable',$responsable);
        $statement -> bindParam (':estatus',$estatus);
        
        if(!$statement){
            $response = [
                "filas" => 0,
                "error" => $con->errorInfo()
            ];
            echo json_encode($response);
        }
        

        if($statement -> execute()){
            $rar = $ar -> uploadEvidence($folio,'evidencia');
            $correo = $c -> sendNotificacion($correo1,$correo2,$empleadoNombre,$responsable,$descripcion,$fechaReporte, $folio);
            $response = [
                "exito" => true,
                "files" => $rar
            ];
        }else {
            $response =[
                "exito" => false
            ];
        }

        echo json_encode ($response);
        
    }
    

}
    //$areas = new areas();
    //$areas -> getAreas();
?>