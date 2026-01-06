<?php
    include_once "../clases/tareas.php";

    $tarea = new tareas();
    $tarea -> addTarea($_POST['tarea'], $_POST['imp'], $_POST['cat'], $_POST['folio']);