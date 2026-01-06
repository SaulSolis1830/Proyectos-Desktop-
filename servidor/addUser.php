<?php
    include_once "../clases/empleado.php";

    $empleado = new empleado();
    $empleado -> addUser($_POST['ini'], $_POST['nom'], $_POST['rol']);
    $mail_n = $empleado -> getEmailByInitial($_POST['ini']);
    $c = new correo();
    $correo = $c -> sendNotificationNewUser($mail_n ,$_POST['ini']);