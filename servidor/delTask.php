<?php
    include_once "../clases/tareas.php";

    $tarea = new tareas();
    $tarea -> deleteTarea($_POST['id']);