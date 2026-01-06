<?php
    $fecha = "19/09/2023";
    $fecha = str_replace ('/','-',$fecha,$count);
    //$fecha = date_format(date_create ($fecha),'m-d-Y');
    // // echo $fecha;

    $fecha1= new DateTime($fecha);
    $fecha2= new DateTime("2023-08-30");
    $diff = $fecha1->diff($fecha2);
    
    if($diff -> days > 30){
        echo "no cerrado en tiempo ";
    }else{
        echo "Cerrado en tiempo ";
    }
    // El resultados sera 3 dias
    echo $diff->days . ' dias';
?>