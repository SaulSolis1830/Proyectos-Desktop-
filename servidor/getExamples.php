<?php
    include_once "../clases/auditoria.php";

    $aud = new auditoria();
    $aud -> getExamples($_POST['par-id']);

   
?>