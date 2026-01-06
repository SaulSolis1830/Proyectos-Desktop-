<?php
    include_once "evidencias.php";
    include_once "ejemplos.php";

    class archivos {
        public function uploadEvidence($folio, $par, $men){
            $rutaRelativa = "../../evidencias/";
            $response = [];
            $newDir = $rutaRelativa.$folio."/";
            $carpeta = $par;

            $evi = new evidencias();
        
            if(isset($_FILES["evidencia"])){    
            
            // Asegúrate de que el directorio principal existe
            if (!file_exists($rutaRelativa)) {
                mkdir($rutaRelativa, 0777, true);
            }
            // Asegúrate de que el directorio del folio existe
            if (!file_exists($newDir)) {
                mkdir($newDir, 0777, true);
            }
            
            // Asegúrate de que el subdirectorio del párrafo existe
            if (!file_exists($newDir . $carpeta)) {
                mkdir($newDir . $carpeta, 0777, true);
            }       
                $archivosYCarpetas = scandir($newDir . $carpeta);

            // Inicializa un contador para los archivos
                $contadorArchivos = 0;
            
            // Recorre todos los elementos de la carpeta
            foreach ($archivosYCarpetas as $elemento) {
                // Ignora los elementos "." y ".."
                if ($elemento !== "." && $elemento !== "..") {
                    // Si el elemento es un archivo, incrementa el contador
                    if (is_file($newDir . $carpeta . '/' . $elemento)) {
                        $contadorArchivos++;
                    }
                }
            }

                $numArchivos = count($_FILES["evidencia"]["name"]);
        
                for ($i=0; $i < $numArchivos ; $i++) { 
                    
                    $ubicacionTemporal = $_FILES['evidencia']['tmp_name'][$i];
                    
                    $nombreI = $_FILES['evidencia']['name'][$i];
                    $nombreArchivoCmps = explode(".",$nombreI);
                    $extension = strtolower(end($nombreArchivoCmps));

                    if($extension == '.pdf'){
                        $tipo = "PDF";
                    }else{  
                        $tipo = "IMG";
                    }
                    $c = $i + 1;
                    $nuevoNombre = "archivo". $contadorArchivos +$i+1 .'.'.$extension;
                    
                    move_uploaded_file($ubicacionTemporal,$newDir.$carpeta."/".$nuevoNombre);

                    $evi -> createEvidencias($folio, $par, $men, 'evidencias/'.$folio."/".$carpeta."/".$nuevoNombre, $tipo, $par);
                }
                
                $response = [
                    "archivos" => true,
                    "numero" => $numArchivos,
                    "estatus" => "exito"
                ];


            }else{
                $response = [
                    "archivos" => false,
                    "numero" => 0,
                    "estatus" => "exito"
                ];
            }

            echo json_encode($response);
        }

        public function uploadExample($id, $tipo, $desc){
            $rutaRelativa = "../../ejemplos/";
            $response = [];
            $newDir = $rutaRelativa.$id."/";
            $carpeta = $tipo;

            $eje = new ejemplo();
        
            if(isset($_FILES["ejemplo"])){    
            
            // Asegúrate de que el directorio principal existe
            if (!file_exists($rutaRelativa)) {
                mkdir($rutaRelativa, 0777, true);
            }
            // Asegúrate de que el directorio del folio existe
            if (!file_exists($newDir)) {
                mkdir($newDir, 0777, true);
            }
            
            // Asegúrate de que el subdirectorio del párrafo existe
            if (!file_exists($newDir . $carpeta)) {
                mkdir($newDir . $carpeta, 0777, true);
            }       
                $archivosYCarpetas = scandir($newDir . $carpeta);

            // Inicializa un contador para los archivos
                $contadorArchivos = 0;
            
            // Recorre todos los elementos de la carpeta
            foreach ($archivosYCarpetas as $elemento) {
                // Ignora los elementos "." y ".."
                if ($elemento !== "." && $elemento !== "..") {
                    // Si el elemento es un archivo, incrementa el contador
                    if (is_file($newDir . $carpeta . '/' . $elemento)) {
                        $contadorArchivos++;
                    }
                }
            }

                $numArchivos = count($_FILES["ejemplo"]["name"]);
        
                for ($i=0; $i < $numArchivos ; $i++) { 
                    
                    $ubicacionTemporal = $_FILES['ejemplo']['tmp_name'][$i];
                    
                    $nombreI = $_FILES['ejemplo']['name'][$i];
                    $nombreArchivoCmps = explode(".",$nombreI);
                    $extension = strtolower(end($nombreArchivoCmps));

                    if($extension == '.pdf'){
                        $tip = "PDF";
                    }else{  
                        $tip = "IMG";
                    }
                    $c = $i + 1;
                    $nuevoNombre = "archivo". $contadorArchivos +$i+1 .'.'.$extension;
                    
                    move_uploaded_file($ubicacionTemporal,$newDir.$carpeta."/".$nuevoNombre);

                    $eje -> createEjemplos($id, $desc, 'ejemplos/'.$id."/".$carpeta."/".$nuevoNombre, $tipo);
                }
                
                $response = [
                    "archivos" => true,
                    "numero" => $numArchivos,
                    "estatus" => "exito"
                ];


            }else{
                $response = [
                    "archivos" => false,
                    "numero" => 0,
                    "estatus" => "exito"
                ];
            }

            echo json_encode($response);
        }

        

    }

