<?php
    include_once "../clases/areas.php";

    $aud = new areas();
    $aud -> existeArea($_POST["id-area"]);
    