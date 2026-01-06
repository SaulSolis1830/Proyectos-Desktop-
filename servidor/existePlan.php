<?php
    include_once "../clases/auditplan.php";

    $aud = new auditplan();
    $aud -> existePlan($_POST["mod-area"], $_POST["mod-cat"], $_POST["mod-año"], $_POST["mod-quincena"], $_POST["mod-subgrupo"]);
    