<?php

    include_once "../clases/login.php";

    if (isset($_POST['usuario']) and isset($_POST["password"])){
        $cadena = [];
        $newCadena = [];
        $l = new login();

        $user       = strtolower($_POST['usuario']);
        $password   = $_POST["password"];

        $cadena = str_split($user);    
        
        for ($i = 0; $i < count($cadena); $i++) { 
            if($cadena[$i] != "@"){
                array_push($newCadena,$cadena[$i]);
            }else{
                $i = count($cadena);
            }
        }
        $user = implode ($newCadena);

        $user = $user."@schott.org";
        
        echo json_encode ($l -> loginIn($user,$password));
    }
    

    