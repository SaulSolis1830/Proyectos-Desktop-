<?php
    include_once "../clases/auditoria.php";
    include_once "../clases/categorias.php";

    $cat = new categorias();
    $categoriaId = $cat -> getCategoriaId($_POST["aud-categoria"]);

    $aud = new auditoria();
    if ($_POST['fol'] > 0 ){
        $aud -> getInfoAuditsFiltro($categoriaId, $_POST['fol']);
    }else{
        $aud -> getInfoAudits($categoriaId); //, $_POST["folio"]
    }
   
?>