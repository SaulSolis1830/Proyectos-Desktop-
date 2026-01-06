<?php  
    include_once "empleado.php";
    $menu = "";
    $obj = new empleado();

    $usuario        = $_SESSION['user'][0];
    $user_id        = $_SESSION['user'][1];
    $iniciales      = $_SESSION['user'][3];
    $departamento   = $_SESSION['user'][4];
    $nombre         = $_SESSION['user'][2];

    $obj = $obj -> getRolUsuario($user_id,'auditorias');
    
    $tipo = $obj["rol"];

    $_SESSION['user'][5] = $tipo;
    
    switch ($tipo) {
        case 'admin':
            $menu = 
                "<li class='nav-item'>
                <a class='nav-link' href='principal.php'>Nueva Auditoria</a>
                </li>
                
                <li class='nav-item'>
                    <a class='nav-link' href='auditorias.php'>Gestion Auditorias</a>
                </li>
                <li class ='nav-item'>
                <a class='nav-link' href='planauditoria.php'>Formato Auditorias</a>
                </li>
                <li class='nav-item'>
                    <a class='nav-link' href='planeacion.php'>Planeacion</a>
                </li>
                <li class='nav-item'>
                    <a class='nav-link' href='configuracion.php'>Configuracion</a>
                </li>
                    <!-- Dropdown para Help -->
    <li class='nav-item dropdown'>
        <a class='nav-link dropdown-toggle' href='#' id='helpDropdown' role='button' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
            <i class='fas fa-question-circle'></i> Help
        </a>
        <div class='dropdown-menu' aria-labelledby='helpDropdown'>
            <a class='dropdown-item' href='help.php?area=Viales'>Viales</a>
            <div class='dropdown-divider'></div>
            <a class='dropdown-item' href='help.php?area=Cartuchos'>Cartuchos</a>
            <div class='dropdown-divider'></div>
            <a class='dropdown-item' href='help.php?area=Ampolletas'>Ampolletas</a>
            <div class='dropdown-divider'></div>
            <a class='dropdown-item' href='help.php?area=Guia'>Guia</a>
        </div>
    </li>
    <!-- Dropdown para usuario -->
    <li class='nav-item dropdown'>
        <a class='nav-link dropdown-toggle' href='#' id='userDropdown' role='button' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
            <i class='fas fa-user'></i> $nombre
        </a>
        <div class='dropdown-menu' aria-labelledby='userDropdown'>
            <a class='dropdown-item' href='#'>Nivel: $tipo <span id='user-level' value='$tipo'></span></a>
            <div class='dropdown-divider'></div>
            <a class='dropdown-item' href='servidor/logout.php'>Cerrar sesión <i class='fas fa-sign-out-alt'></i></a>
        </div>
    </li>";
            break;
            case 'pestrella':
                $menu = 
                    "<li class='nav-item'>
                    <a class='nav-link' href='principal.php'>Nueva Auditoria</a>
                    </li>
                    
                    <li class='nav-item'>
                        <a class='nav-link' href='auditorias_pest.php'>Gestion Auditorias</a>
                    </li>
                    <li class='nav-item'>
                        <a class='nav-link' href='planauditoria.php'>Formato Auditorias</a>
                    </li>
                        <!-- Dropdown para Help -->
    <li class='nav-item dropdown'>
        <a class='nav-link dropdown-toggle' href='#' id='helpDropdown' role='button' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
            <i class='fas fa-question-circle'></i> Help
        </a>
        <div class='dropdown-menu' aria-labelledby='helpDropdown'>
            <a class='dropdown-item' href='help.php?area=Viales'>Viales</a>
            <div class='dropdown-divider'></div>
            <a class='dropdown-item' href='help.php?area=Cartuchos'>Cartuchos</a>
            <div class='dropdown-divider'></div>
            <a class='dropdown-item' href='help.php?area=Ampolletas'>Ampolletas</a>
            <div class='dropdown-divider'></div>
            <a class='dropdown-item' href='help.php?area=Guia'>Guia</a>
        </div>
    </li>
    <!-- Dropdown para usuario -->
    <li class='nav-item dropdown'>
        <a class='nav-link dropdown-toggle' href='#' id='userDropdown' role='button' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
            <i class='fas fa-user'></i> $nombre
        </a>
        <div class='dropdown-menu' aria-labelledby='userDropdown'>
            <a class='dropdown-item' href='#'>Nivel: $tipo <span id='user-level' value='$tipo'></span></a>
            <div class='dropdown-divider'></div>
            <a class='dropdown-item' href='servidor/logout.php'>Cerrar sesión <i class='fas fa-sign-out-alt'></i></a>
        </div>
    </li>";
                break;
        case 'auditor':
            $menu = 
            "<li class='nav-item'>
            <a class='nav-link' href='principal.php'>Nueva Auditoria</a>
            </li>
            
            <li class='nav-item'>
                <a class='nav-link' href='auditorias.php'>Mis Auditorias</a>
            </li>
            <li class='nav-item'>
                <a class='nav-link' href='planauditoria.php'>Mi Plan de Auditorias</a>
            </li>
                <!-- Dropdown para Help -->
    <li class='nav-item dropdown'>
        <a class='nav-link dropdown-toggle' href='#' id='helpDropdown' role='button' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
            <i class='fas fa-question-circle'></i> Help
        </a>
        <div class='dropdown-menu' aria-labelledby='helpDropdown'>
            <a class='dropdown-item' href='help.php?area=Viales'>Viales</a>
            <div class='dropdown-divider'></div>
            <a class='dropdown-item' href='help.php?area=Cartuchos'>Cartuchos</a>
            <div class='dropdown-divider'></div>
            <a class='dropdown-item' href='help.php?area=Ampolletas'>Ampolletas</a>
            <div class='dropdown-divider'></div>
            <a class='dropdown-item' href='help.php?area=Guia'>Guia</a>
        </div>
    </li>
    <!-- Dropdown para usuario -->
    <li class='nav-item dropdown'>
        <a class='nav-link dropdown-toggle' href='#' id='userDropdown' role='button' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
            <i class='fas fa-user'></i> $nombre
        </a>
        <div class='dropdown-menu' aria-labelledby='userDropdown'>
            <a class='dropdown-item' href='#'>Nivel: $tipo <span id='user-level' value='$tipo'></span></a>
            <div class='dropdown-divider'></div>
            <a class='dropdown-item' href='servidor/logout.php'>Cerrar sesión <i class='fas fa-sign-out-alt'></i></a>
        </div>
    </li>";
        break;    
        default :
            $menu = 
                "    <li class='nav-item'>
        <a class='nav-link' href='principal.php'>Nueva Auditoria</a>
    </li>
    <li class='nav-item'>
        <a class='nav-link' href='auditorias.php'>Mis Auditorias</a>
    </li>
    <li class='nav-item'>
        <a class='nav-link' href='planauditoria.php'>Mi Plan de Auditorias</a>
    </li>
    <!-- Dropdown para Help -->
    <li class='nav-item dropdown'>
        <a class='nav-link dropdown-toggle' href='#' id='helpDropdown' role='button' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
            <i class='fas fa-question-circle'></i> Help
        </a>
        <div class='dropdown-menu' aria-labelledby='helpDropdown'>
            <a class='dropdown-item' href='help.php?area=Viales'>Viales</a>
            <div class='dropdown-divider'></div>
            <a class='dropdown-item' href='help.php?area=Cartuchos'>Cartuchos</a>
            <div class='dropdown-divider'></div>
            <a class='dropdown-item' href='help.php?area=Ampolletas'>Ampolletas</a>
            <div class='dropdown-divider'></div>
            <a class='dropdown-item' href='help.php?area=Guia'>Guia</a>
            
        </div>
    </li>
    <!-- Dropdown para usuario -->
    <li class='nav-item dropdown'>
        <a class='nav-link dropdown-toggle' href='#' id='userDropdown' role='button' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
            <i class='fas fa-user'></i> $nombre
        </a>
        <div class='dropdown-menu' aria-labelledby='userDropdown'>
            <a class='dropdown-item' href='#'>Nivel: $tipo <span id='user-level' value='$tipo'></span></a>
            <div class='dropdown-divider'></div>
            <a class='dropdown-item' href='servidor/logout.php'>Cerrar sesión <i class='fas fa-sign-out-alt'></i></a>
        </div>
    </li>";
            break;
    }

   

