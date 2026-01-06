<?php
    include_once "../clases/tareas.php";

    $tarea = new tareas();
    $tarea -> getTareas($_POST['folio']);