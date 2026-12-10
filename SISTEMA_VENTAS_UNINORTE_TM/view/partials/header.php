<?php
// Cabecera común (BRACKET): requiere sesión. Variables esperadas: $menu_activo, $titulo
require_once(__DIR__ . "/../../config/auth.php");
requerir_login_vista();
$menu_activo = $menu_activo ?? "";
$titulo = $titulo ?? "Sistema de Ventas";
$nombre_usuario = htmlspecialchars($_SESSION["usu_nom"]);
$mant = in_array($menu_activo, ["productos", "usuarios"]);
?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= htmlspecialchars($titulo) ?> | Sistema de Ventas</title>

    <link href="../../public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="../../public/lib/Ionicons/css/ionicons.css" rel="stylesheet">
    <link href="../../public/lib/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet">
    <link href="../../public/lib/jquery-switchbutton/jquery.switchButton.css" rel="stylesheet">
    <link href="../../public/lib/datatables/jquery.dataTables.css" rel="stylesheet">
    <link rel="stylesheet" href="../../public/css/bracket.css">
  </head>
  <body>

    <!-- ########## START: LEFT PANEL ########## -->
    <div class="br-logo"><a href="../HOME/index.php"><span>[</span>VENTAS<span>]</span></a></div>

    <div class="br-sideleft overflow-y-auto">
      <label class="sidebar-label pd-x-15 mg-t-20">Navegación</label>
      <div class="br-sideleft-menu">

        <a href="../HOME/index.php" class="br-menu-link <?= $menu_activo === 'dashboard' ? 'active' : '' ?>">
          <div class="br-menu-item">
            <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
            <span class="menu-item-label">Dashboard</span>
          </div>
        </a>

        <a href="#" class="br-menu-link <?= $mant ? 'active show-sub' : '' ?>">
          <div class="br-menu-item">
            <i class="menu-item-icon icon ion-ios-filing-outline tx-24"></i>
            <span class="menu-item-label">Mantenimiento</span>
            <i class="menu-item-arrow fa fa-angle-down"></i>
          </div>
        </a>
        <ul class="br-menu-sub nav flex-column">
          <li class="nav-item"><a href="../MntProducto/index.php" class="nav-link <?= $menu_activo === 'productos' ? 'active' : '' ?>">Productos</a></li>
          <li class="nav-item"><a href="../Usuario/index.php" class="nav-link <?= $menu_activo === 'usuarios' ? 'active' : '' ?>">Usuarios</a></li>
        </ul>

        <a href="../../controller/login.php?op=logout" class="br-menu-link">
          <div class="br-menu-item">
            <i class="menu-item-icon icon ion-power tx-22"></i>
            <span class="menu-item-label">Cerrar sesión</span>
          </div>
        </a>

      </div>
      <br>
    </div>
    <!-- ########## END: LEFT PANEL ########## -->

    <!-- ########## START: HEAD PANEL ########## -->
    <div class="br-header">
      <div class="br-header-left">
        <div class="navicon-left hidden-md-down"><a id="btnLeftMenu" href=""><i class="icon ion-navicon-round"></i></a></div>
        <div class="navicon-left hidden-lg-up"><a id="btnLeftMenuMobile" href=""><i class="icon ion-navicon-round"></i></a></div>
      </div>
      <div class="br-header-right">
        <nav class="nav">
          <div class="dropdown">
            <a href="" class="nav-link nav-link-profile" data-toggle="dropdown">
              <span class="logged-name hidden-md-down"><?= $nombre_usuario ?></span>
              <img src="../../public/img/logo.png" class="wd-32 rounded-circle" alt="">
              <span class="square-10 bg-success"></span>
            </a>
            <div class="dropdown-menu dropdown-menu-header wd-200">
              <ul class="list-unstyled user-profile-nav">
                <li><a href="../../controller/login.php?op=logout"><i class="icon ion-power"></i> Cerrar sesión</a></li>
              </ul>
            </div>
          </div>
        </nav>
      </div>
    </div>
    <!-- ########## END: HEAD PANEL ########## -->

    <div class="br-mainpanel">
