<?php
    include_once "../clases/auditplan.php";

    $aud = new auditplan();
    $aud -> delPlan($_POST["del-plan"]);
    