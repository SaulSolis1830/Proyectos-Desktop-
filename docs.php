<?php	

$folder = $_GET['folder'];

function obtenerArchivosPDF($directorio) {
    // Array para almacenar los nombres de los archivos PDF
    $archivosPDF = array();

    // Verificar si el directorio existe
    if (is_dir($directorio)) {
        // Abrir el directorio
        if ($handle = opendir($directorio)) {
            // Recorrer cada elemento del directorio
            while (false !== ($archivo = readdir($handle))) {
                // Ignorar los directorios padre y actual
                if ($archivo != "." && $archivo != ".." && $archivo != "...") {
                    // Verificar si el elemento es un archivo PDF
                    if (pathinfo($archivo, PATHINFO_EXTENSION) == "JPG") {
                        // Agregar el nombre del archivo PDF al array
                        $archivosPDF[] = $archivo;
                    }
                }
            }
            // Cerrar el manejador del directorio
            closedir($handle);
        }
    } else {
        // Si el directorio no existe, retornar un error
        http_response_code(404);
        echo json_encode(["error" => "El directorio especificado no existe."]);
        return;
    }

    // Configurar cabecera para indicar que se envía JSON
    header('Content-Type: application/json');
    
    // Retornar el array con los nombres de los archivos PDF en formato JSON
    echo json_encode($archivosPDF);
}

// Llamar la función con la ruta de tu directorio
obtenerArchivosPDF('./img/carrusel/'.$folder);


?>