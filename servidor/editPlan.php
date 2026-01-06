<?php
    include_once "../clases/auditplan.php";

    $aud = new auditplan();
    $aud -> updatePlan($_POST["edit-plan"], $_POST["auditor"], $_POST["area"]);
    