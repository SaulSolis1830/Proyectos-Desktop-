<?php
    include_once "../clases/auditplan.php";

    $aud = new auditplan();
    $aud -> addToPlan($_POST["mod-area"], $_POST["mod-cat"], $_POST["mod-año"], $_POST["mod-auditor"], $_POST["mod-quincena"], $_POST["mod-subcat"]);
    