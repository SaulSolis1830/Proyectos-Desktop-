<?php
    include_once "../clases/paragraph.php";

    $par = new paragraph();
    $par -> insertPar($_POST['titulo'], $_POST['cuerpo'], $_POST['grupo'], $_POST['resp']);