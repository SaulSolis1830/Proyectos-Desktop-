<?php   
    session_start();
    include_once "conexion.php";

    class Auth extends conexion {
        public function login ($usuario,$password){
            $con = parent::conexionSchott();
            $sql = $con -> prepare(
                "SELECT EMPLEADOID, EMP_NOMBRE,Emp_Usr_Login,Emp_Iniciales FROM EMPLEADO WHERE Emp_Usr_Login = :user AND Emp_Usr_Password = :pass"
            );
            $sql->bindParam(':user',$usuario);
            $sql->bindParam(':pass',$password);
            $sql->execute();

            $respuesta = $sql->fetch();
            //$passwordE = $respuesta[0]["Emp_Usr_Password"];
            //password_verify();
            $a = Auth::admin($usuario);
            //En lugar de pasar true o false mandar el nivel o tipo de usuario como admin,supervisor o usuario normal
            if ($respuesta){
                $id = $respuesta[0];
                $iniciales = $respuesta[3];
                if($a){
                    $_SESSION["user"] = [$usuario,$a,$id,$iniciales]; 
                }else{
                    $_SESSION["user"] = [$usuario,$a,$id,$iniciales]; 
                }
                return true;
            }else{    
                return false;
            }

        }

        public function admin($user){
            $con = parent::conexionAudits();
            $statement = $con -> prepare(
                "SELECT rol FROM roles WHERE usuario = :user"
            );
            $statement -> bindParam(':user',$user);
            $statement -> execute();
            
            $result = $statement -> fetchAll();

            if(count($result) > 0){
                return $result[0]["rol"];
            }else{
                return 'enduser';
            }
        }
    }

    //var_dump ($_SESSION['usuario']);