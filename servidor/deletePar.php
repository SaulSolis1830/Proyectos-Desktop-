<?php
    include_once "../clases/paragraph.php";

    $par = new paragraph();
    $par -> deletePar($_POST['id']);