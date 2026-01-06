<?php
include_once "../clases/auditoria.php";

$aud = new auditoria();

    $aud -> getInfoAudit($_POST['id']);
