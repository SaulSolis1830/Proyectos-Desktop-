<?php

include_once "../clases/auditplan.php";

$plan = new auditplan();
$plan -> getAllPlans($_POST['year']);

