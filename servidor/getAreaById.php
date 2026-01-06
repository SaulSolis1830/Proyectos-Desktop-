<?php

    include_once "../clases/areas.php";
    $areas = new areas();
    $areas -> getAreaById($_POST['id']);

