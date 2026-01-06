<?php
    include_once "../clases/categorias.php";

    $cat = new categorias();
    $cat -> addCategoria($_POST['name'], $_POST['desc']);