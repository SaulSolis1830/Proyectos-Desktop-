<?php
    include_once "../clases/desviaciones.php";

    $desv_id = $_POST['desv-id'];
    
    $desv = new desviaciones();
    $desv -> closeDeviation($desv_id);