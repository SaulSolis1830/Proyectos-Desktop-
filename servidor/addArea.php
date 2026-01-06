<?php
    include_once "../clases/areas.php";

    $area = new areas();
    $area -> addArea($_POST['desc'], $_POST['det'], $_POST['mail'], '1');