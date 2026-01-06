<?php
    include_once "../clases/paragraph.php";

    $par = new paragraph();
    $par -> updatePar($_POST['id'], $_POST['titulo'], $_POST['cuerpo'], $_POST['grupo'], $_POST['resp']);