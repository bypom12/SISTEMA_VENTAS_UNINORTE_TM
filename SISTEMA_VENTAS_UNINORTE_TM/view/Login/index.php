<?php
require_once("../../config/auth.php");
require_once("../../config/conexion.php");
require_once("../../model/Usuario.php");

if (esta_logueado()) {
    header("Location: ../HOME/index.php");
    exit;
}
// Solo en el primer arranque (sin usuarios) se ofrece crear el primer usuario
$sin_usuarios = (new Usuario())->contar_activos() === 0;
?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Iniciar sesión | Sistema de Ventas</title>
    <link href="../../public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="../../public/lib/Ionicons/css/ionicons.css" rel="stylesheet">
    <link rel="stylesheet" href="../../public/css/bracket.css">
  </head>
  <body>
    <div class="d-flex align-items-center justify-content-center bg-br-primary ht-100v">

      <div class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white rounded shadow-base">
        <div class="signin-logo tx-center tx-28 tx-bold tx-inverse"><span class="tx-normal">[</span> VENTAS <span class="tx-info">UniNorte</span> <span class="tx-normal">]</span></div>
        <div class="tx-center mg-b-40">Sistema de Ventas</div>

        <form id="login_form" autocomplete="off" novalidate>
          <div class="form-group">
            <input type="text" id="usu_sesion" name="usu_sesion" class="form-control" placeholder="Usuario (nombre de sesión)" maxlength="150">
          </div>
          <div class="form-group">
            <input type="password" id="usu_clave" name="usu_clave" class="form-control" placeholder="Contraseña">
          </div>
          <div id="login_msg" class="alert alert-danger" style="display:none"></div>
          <button type="submit" class="btn btn-info btn-block">Iniciar sesión</button>
        </form>

        <?php if ($sin_usuarios): ?>
        <hr>
        <div class="alert alert-warning tx-13">No hay usuarios registrados todavía.</div>
        <button type="button" class="btn btn-outline-primary btn-block" data-toggle="modal" data-target="#modalprimero">Crear primer usuario</button>
        <?php endif; ?>
      </div>
    </div>

    <?php if ($sin_usuarios): ?>
    <div id="modalprimero" class="modal fade">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content bd-0">
          <div class="modal-header pd-y-20 pd-x-25"><h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Crear primer usuario</h6></div>
          <form id="primero_form" autocomplete="off" novalidate>
            <div class="modal-body pd-25">
              <div class="form-group"><label class="form-control-label">Nombre:</label><input type="text" class="form-control" name="usu_nom" maxlength="150"></div>
              <div class="form-group"><label class="form-control-label">Usuario (sesión):</label><input type="text" class="form-control" name="usu_sesion" maxlength="150"></div>
              <div class="form-group mg-b-0"><label class="form-control-label">Contraseña:</label><input type="password" class="form-control" name="usu_clave"></div>
              <div id="primero_msg" class="alert mg-t-15 mg-b-0" style="display:none"></div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary tx-11 tx-uppercase pd-y-12 pd-x-25">Guardar</button>
              <button type="button" class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25" data-dismiss="modal">Cancelar</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <script src="../../public/lib/jquery/jquery.js"></script>
    <script src="../../public/lib/popper.js/popper.js"></script>
    <script src="../../public/lib/bootstrap/bootstrap.js"></script>
    <script src="login.js"></script>
  </body>
</html>
