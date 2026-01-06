<?php
    include_once "../clases/subcategorias.php";

    $subcat = new subcategoria();
    $subcat -> addSubCat($_POST['desc'], $_POST['area']);