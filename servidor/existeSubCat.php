<?php
    include_once "../clases/subcategorias.php";

    $subcat = new subcategoria();
    $subcat -> existeArea($_POST["id-area"]);
    