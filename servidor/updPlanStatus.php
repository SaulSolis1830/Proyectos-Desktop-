<?php
    include_once "../clases/auditplan.php";

    $aud = new auditplan();
    $aud -> updatePlanStatus($_POST["folio"], $_POST["estatus"]);
    