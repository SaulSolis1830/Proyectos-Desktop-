<?php
    include_once "../clases/areas.php";

    $area = new areas();
    $area -> deleteArea($_POST['id']);