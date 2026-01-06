<?php
    include_once "../clases/subcategorias.php";

    $subcat = new subcategoria();
    $subcat -> getSubCatById($_POST['id']);