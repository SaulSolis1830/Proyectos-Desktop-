<?php
    include_once "../clases/desviaciones.php";

    $deviation = new desviaciones();
    $deviation = $deviation -> getAllDeviations();

    echo json_encode ($deviation);
?>
