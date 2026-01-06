<?php
    include_once "../clases/subcategorias.php";

    $subcat = new subcategoria();
    $subcat -> getAllSubCat($_POST['area']);