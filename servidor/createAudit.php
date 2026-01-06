<?php
    include_once "../clases/auditoria.php";
    include_once "../clases/categorias.php";

    $cat = new categorias();
    $categoriaId = $cat -> getCategoriaId($_POST["aud-categoria"]);

    $aud = new auditoria();
    $aud -> createAuditoria($_POST["aud-auditado"], $categoriaId , $_POST["aud-folio"], $_POST["area"], $_POST["subgrupo"]);

   
?>