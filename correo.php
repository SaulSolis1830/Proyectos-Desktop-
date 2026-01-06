<?php
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;

    include_once ("PHPMailer/src/Exception.php");
    include_once ("PHPMailer/src/PHPMailer.php");
    include_once ("PHPMailer/src/SMTP.php");    
    class correo{ 
        
        public function prepareServer(){
            $mail = new PHPMailer(true);
            try {
                //Server settings
                //$mail->SMTPDebug = 2;//SMTP::DEBUG_SERVER;                    //Enable verbose debug output
                $mail->isSMTP();                                                //Send using SMTP
                $mail->Host       = 'mailrelay.us.schott.com';                  //Set the SMTP server to send through
                $mail->SMTPAuth   =  false;                                      //Enable SMTP authentication
                $mail->Username   = 'notification.mx';                          //SMTP username
                $mail->Password   = 'Whofarted?';                               //SMTP password
                $mail->SMTPSecure =  PHPMailer::ENCRYPTION_STARTTLS;            //Enable implicit TLS encryption ENCRYPTION_SMTPS o ENCRYPTION_STARTTLS
                $mail->Port       =  25 ;                                      //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS` Port 465
                $mail->CharSet =  "utf-8";

                $mail->SMTPOptions = array(
                    'ssl' => array(
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true,
                        
                    )
                );
            return $mail;
            } catch (Exception $e) {
                // echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                $response = [
                    "estatus" => "Error",
                    "mensaje" => $mail->ErrorInfo
                ];
                echo json_encode($response);
            }
        }


        public function sendNotificacion ($correo1,$correo2,$observador,$responsable,$descripcion,$fecha,$folio){
            $message = "<strong style='font-size: 30px;'>Sistema de desviaciones EHS</strong><br> 
                        <div style='border: 1px solid #005abb; width: 342px;'></div>
                        Favor de dar seguimiento a la desviacion <strong style='color:red, font-size:20px;'>$folio</strong> asignada a: $responsable 
                        <br> $descripcion
                        <br> http://10.19.2.50/desviaciones";
            $subject = "Nueva desviacion EHS abierta Folio: $folio, por el usuario: $observador , $fecha - BETA";

            $m = correo::prepareServer();
             //Recipients
             $m->setFrom('notification.mx@us.schott.com'); //notification.mx@us.schott.com
                
             // Observador de la desviacion
             $m->addCC($correo1);
             
             // Responsable de la desviacion
             $m->addAddress($correo2); 

             //Siempre en copia por ser EHS
             $m->addCC('marlene.vergara@schott.com'); 
             $m->addCC('luis-aguilar@schott.com');          
             //Content Set email format to HTML
             $m->isHTML(true);                                
             $m->Subject = $subject;
             $m->Body = $message;
             //$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';
             $m->send();
             return true;
        }

        public function updateDateNotification($correo1,$correo2,$observador,$responsable,$fecha,$desv_id){
            $message = "<strong style='font-size: 30px;'>Sistema de desviaciones EHS</strong><br> 
            <div style='border: 1px solid #005abb; width: 342px;'></div>
            Se actualizo el campo fecha compromiso de cierre: <strong style='color:red, font-size:20px;'>$fecha</strong> asignada a: $responsable 
            <br> http://10.19.2.50/desviaciones";
            $subject = "Actualizacion de la desviacion Folio: $desv_id, por el usuario: $responsable - BETA";

            $m = correo::prepareServer();
             //Recipients
             $m->setFrom('notification.mx@us.schott.com'); //notification.mx@us.schott.com
                
             // Observador de la desviacion
             $m->addCC($correo2);
             
             // Responsable de la desviacion
             $m->addAddress($correo1); 

             //Siempre en copia por ser EHS
             $m->addCC('marlene.vergara@schott.com'); 
             $m->addCC('luis-aguilar@schott.com'); 
         
             //Content Set email format to HTML
             $m->isHTML(true);                                
             $m->Subject = $subject;
             $m->Body = $message;
             $m->send();
             return true;
        }

        //notificacion de nuevo rol de auditor/administrador
        public function sendNotificationNewUser($correo1,$usuario){
            $message = "<strong style='font-size: 30px;'>Sistema de auditorias 5's </strong><br> 
            <div style='border: 1px solid #005abb; width: 342px;'></div>
            Nuevo usuario creado para : $usuario <br>
            <br> http://10.19.2.50/auditorias";
            $subject = "Alta de nuevo usuario para sistema de Auditorias";

            $m = correo::prepareServer();
             //Recipients
             $m->setFrom('notification.mx@us.schott.com'); //notification.mx@us.schott.com
                
             // Nuevo responsable
             $m->addAddress($correo1); 

             //Siempre en copia por ser EHS
             $m->addCC('saul.solis@schott.com'); 
         
             //Content Set email format to HTML
             $m->isHTML(true);                                
             $m->Subject = $subject;
             $m->Body = $message;
             $m->send();
             return true;
        }

        public function sendNotificationTareas($correocAud,$correosAud, $correopE, $aud_folio ,$iniAuditor ,$iniAuditado, $areaAud, $tablaTareas){
            $message = "<strong style='font-size: 30px;'>Sistema de auditorias LEAN</strong><br> 
            <div style='border: 1px solid #005abb; width: 342px;'></div>
            La auditoria con folio:  <strong style='color:red, font-size:20px;'>$aud_folio</strong> 
            <br> Area auditada: $areaAud 
            <br> Auditado: $iniAuditado <br>
            Auditor: $iniAuditor.
            <br>
            <br> A continuacion se listan algunas de las actividades que resultaron de la auditoria
            <br>
            $tablaTareas
            <br> http://10.19.2.50/auditorias/consultas.php?folio=$aud_folio";
            $subject = "Reporte de auditoria con folio: $aud_folio, realizada por el usuario:  $iniAuditor .";

            $m = correo::prepareServer();
             //Remotente del correo, servidor de notificaciones
             $m->setFrom('notification.mx@us.schott.com'); //notification.mx@us.schott.com
                
             // Correo de punta de Estrella
             $m->addAddress($correopE); 
             // Auditor principal
             $m->addCC($correocAud);
            // aiuditor siguiente
            if($correosAud != ""){
             $m->addCC($correosAud);
            }

             //Siempre en copia por ser EHS 
             $m->addCC('saul.solis@schott.com'); 
         
             //Content Set email format to HTML
             $m->isHTML(true);                                
             $m->Subject = $subject;
             $m->Body = $message;
             $m->send();
             return true;
        }

        public function reminderNotification($correo1,$correo2,$audit_folio,$acciones,$fecha){
            $message = "<strong style='font-size: 30px;'>Sistema de auditorias LEAN</strong><br> 
            <div style='border: 1px solid #005abb; width: 342px;'></div>
            La auditoria:  <strong style='color:red, font-size:20px;'>$audit_folio</strong> ha sido cerrada.<br>
            Comentarios: $acciones
            <br> http://10.19.2.50/desviaciones";
            $subject = "La desviacion Folio: $audit_folio, ha sido cerrada $fecha. - BETA";

            $m = correo::prepareServer();
             //Recipients
             $m->setFrom('notification.mx@us.schott.com'); //notification.mx@us.schott.com
                
             // Observador de la desviacion
             $m->addAddress($correo1);
             
             //responsable
             $m->addCC($correo2);

             //Siempre en copia por ser EHS
             $m->addCC('marlene.vergara@schott.com'); 
             $m->addCC('luis-aguilar@schott.com'); 
         
             //Content Set email format to HTML
             $m->isHTML(true);                                
             $m->Subject = $subject;
             $m->Body = $message;
             $m->send();
             return true;
        }
    }
    
?>
             

