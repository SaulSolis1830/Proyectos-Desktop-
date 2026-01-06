<?php

include_once "conexion.php";

class evidencias extends conexion {
    public function evidenciasFiles(){
        //carpeta princpal de archivos.
        $path = "../../evidencias/";

        //numero de archivos enviados en POST
        $num_files = count($_FILES['evidencia']['name']);
        
        for ($i=0; $i < $num_files; $i++) { 
            $nombre_archivo     = $_FILES['evidencia']['name'][$i];
            $ubicacion_temporal = $_FILES['evidencia']['tmp_name'][$i];
            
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

    public function registraEvidencia($folio, $par, $men){
        $con = parent::conexionAudits();
        $response = [];
        evidencias::evidenciasFiles();
        $num_files = count($_FILES['evidencia']['name']);
        
        $path = "";
        
        for ($i=0; $i < $num_files; $i++) { 
        $nombre_archivo     = $_FILES['evidencia']['name'][$i];
        $path = "evidencias/" + $nombre_archivo;
        $statement = $con->prepare(
                "INSERT INTO EVIDENCE (EVI_DESC, EVI_TYPE, EVI_PATH, ID_PARAGRAPH, ID_AUDIT)
                VALUES (:resp, 'IMAGEN', :ruta, :par, :folio)"
            );
    
            $statement->bindParam(':par', $par);
            $statement->bindParam(':folio', $folio);
            $statement->bindParam(':resp', $men);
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