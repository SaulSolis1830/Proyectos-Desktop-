<?php
    include_once "../clases/subcategorias.php";

    $subcat = new subcategoria();
    $subcat -> updateSubCat($_POST['id'], $_POST['descripcion'], $_POST['area']);