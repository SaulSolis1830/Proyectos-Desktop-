<?php
    include_once "../clases/auditplan.php";

    $aud = new auditplan();
    $aud -> getAuditsResult($_POST['folio']);