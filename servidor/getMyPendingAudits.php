<?php
session_start();
include_once "../clases/auditoria.php";

$id = $_SESSION['user'][1];

$aud = new auditoria();

    $aud -> getMyPendingAudits($id);