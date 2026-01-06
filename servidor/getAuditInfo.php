<?php
    include_once "../clases/auditoria.php";

    $aud = new auditoria();
    $aud -> getAudit($_POST['folio']);