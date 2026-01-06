<?php
session_start();

include_once "empleado.php";

class login extends conexion{

    // connect to ldap server
    public function conectServer(){
        if($ldapconn = ldap_connect("10.19.2.196")){
            return $ldapconn;
        }else{
            return false;
        }
    }

    public function loginIn($usuario,$password){
        $e = new empleado();
        $nivel = 0;

        // using ldap bind
        $ldaprdn  = '';     // ldap rdn or dn
        $ldappass = '';  // associated password

        $ldapconn = login::conectServer();

        if($ldapconn){
            $ldaprdn    = $usuario;
            $ldappass   = $password;

            if(ldap_bind($ldapconn, $ldaprdn, $ldappass))
                {
                    $usuarion = login::removeDomain($usuario);
                    $infoEmpleado = $e -> getInfoUsuario($usuarion);
                    $departamento = $e -> getDepto($infoEmpleado["id"]);

                    $_SESSION["user"] = [
                        $usuarion,
                        $infoEmpleado["id"],
                        $infoEmpleado["nombre"],
                        $infoEmpleado["iniciales"],
                        $departamento
                    ];

                    return ["error" => false, "message" => "bienvenido", "usuario" =>  $infoEmpleado["nombre"]];
                }
            else
            {   
                return ["error" => true, "message" => "invalid user/pass or other error"]; 
            }
        }else{
            return ["error"=> true, "message" => "El servicio no esta disponible"];
        }
    }

    public function removeDomain($user){
        $cadena = [];
        $newCadena = [];

        $cadena = str_split($user);    
        
        for ($i = 0; $i < count($cadena); $i++) { 
            if($cadena[$i] != "@"){
                array_push($newCadena,$cadena[$i]);
            }else{
                $i = count($cadena);
            }
        }

        return $user = implode ($newCadena);
    }

}

?>