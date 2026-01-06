<?php

include_once "../clases/auditplan.php";

$plan = new auditplan();
$plan -> getPlanInfo($_POST['id']);

