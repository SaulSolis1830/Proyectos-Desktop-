<?php
    // Include necessary files
    include_once "../clases/tareas.php";
    include_once "../correo.php";

    // Check if POST data is set
    if (!isset($_POST['folio'], $_POST['quin'], $_POST['id_area'], $_POST['year'])) {
        die("Required POST parameters are missing.");
    }

    // Sanitize POST data
    $folio = filter_var($_POST['folio'], FILTER_SANITIZE_STRING);
    $quin = filter_var($_POST['quin'], FILTER_SANITIZE_NUMBER_INT);
    $id_area = filter_var($_POST['id_area'], FILTER_SANITIZE_NUMBER_INT);
    $year = filter_var($_POST['year'], FILTER_SANITIZE_NUMBER_INT);

    // Initialize objects
    $t = new tareas();
    $c = new correo();
    $squin;
    $squin = ($quin == 24) ? 1 : $quin + 1;

    // Fetch data from tareas class
    $msj = ""; //$t->getTareasCorreo($folio);
    $idcAud = $t->getIdPlanAuditor($quin, $id_area, $year);
    //try{
    $idsAud = $t->getIdPlanAuditor($squin, $id_area, $year);
    //}catch(e){
    if ($idsAud = ""){
        $idsAud = "2017";
    }
    //}
    
    $mailcAud = $t->getEmailById($idcAud);
    $mailsAud = $t->getEmailById($idsAud);
    $iniAudited = $t->getAuditedInitials($folio);
    $idAuditor = $t->getInitials($idcAud);
    $mailpEst = $t->getEmailEstrella($folio);
    $areaDesc = $t->getArea($id_area);

    // Send notification
    $c->sendNotificationTareas($mailcAud, $mailsAud, $mailpEst, $folio, $idAuditor, $iniAudited, $areaDesc, $msj);
