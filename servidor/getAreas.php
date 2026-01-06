<?php
    session_start();
    include_once "../clases/areas.php";
    $areas = new areas();
    $areas -> getArea($_SESSION['user'][1], $_POST['audit-quincena']);

