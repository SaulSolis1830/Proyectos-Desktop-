<?php

include_once "conexion.php";

class ejemplos extends conexion {
    public function ejemplosFiles(){
        //carpeta princpal de archivos.
        $path = "../../ejemplos/";

        //numero de archivos enviados en POST
        $num_files = count($_FILES['ejemplo']['name']);
        
        for ($i=0; $i < $num_files; $i++) { 
            $nombre_archivo     = $_FILES['ejemplo']['name'][$i];
            $ubicacion_temporal = $_FILES['ejemplo']['tmp_name'][$i];
            
            move_uploaded_file($ubicacion_temporal, "$path$nombre_archivo");
        }
        

        // if(file_exists($path.$mainfolder)){
        //     echo "carpeta existe";
        //     mkdir($path.$mainfolder."/".$tipoArchivo,0777,true);

        //     move_uploaded_file($ubicacionTemporal,$newDir.$carpeta."/".$nuevoNombre);
        // }else{
        //     echo "carpeta no existe";
        //     mkdir($path.$mainfolder."/".$tipoArchivo,0777,true);
        // }
    }

    public function registraEjemplo($id, $tipo, $desc){
        $con = parent::conexionAudits();
        $response = [];
        ejemplos::ejemplosFiles();
        $num_files = count($_FILES['ejemplo']['name']);
        
        $path = "";
        
        for ($i=0; $i < $num_files; $i++) { 
        $nombre_archivo     = $_FILES['ejemplo']['name'][$i];
        $path = "ejemplos/" + $nombre_archivo;
        $statement = $con->prepare(
                "INSERT INTO EXAMPLES (EXA_BODY, EXA_PATH, EXA_TYPE, ID_PARAGRAPH)
                VALUES (:body, 'ruta', :tipo, :folio)"
            );
    
            $statement->bindParam(':body', $desc);
            $statement->bindParam(':folio', $id);
            $statement->bindParam(':tipo', $tipo);
            $statement->bindParam(':ruta', $path);
    
            if ($statement->execute()) {
                $response = [
                    "exito" => true
                ];
                
            } else {
                $response = [
                    "exito" => false,
                    "error" => $statement->errorInfo()
                ];
            }
        }

    
        echo json_encode($response);
    }
}