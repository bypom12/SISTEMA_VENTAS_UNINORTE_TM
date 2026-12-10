<?php
$menu_activo = "usuarios";
$titulo = "Usuarios";
require_once("../partials/header.php");
?>
      <div class="br-pageheader pd-y-15 pd-l-20">
        <nav class="breadcrumb pd-0 mg-0 tx-12">
          <a class="breadcrumb-item" href="../HOME/index.php">Mantenimiento</a>
          <span class="breadcrumb-item active">Usuarios</span>
        </nav>
      </div>
      <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <h4 class="tx-gray-800 mg-b-5">Usuarios</h4>
        <p class="mg-b-0">Registro, edición, búsqueda y eliminación de usuarios del sistema.</p>
      </div>

      <div class="br-pagebody">
        <div class="br-section-wrapper">
          <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10">Mantenimiento de Usuarios</h6>
          <button id="btnNuevo" class="btn btn-oblong btn-primary mg-b-10"><i class="fa fa-plus mg-r-5"></i> Nuevo Registro</button>

          <div class="table-wrapper">
            <table id="usuario_data" class="table display responsive nowrap">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Nombre</th>
                  <th>Usuario (Sesión)</th>
                  <th>Fecha de creación</th>
                  <th>Fecha de modificación</th>
                  <th>Estado</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>
      </div>

<?php require_once("modalmantenimiento.php"); ?>
<?php require_once("../partials/footer.php"); ?>
    <script src="mntusuario.js"></script>
  </body>
</html>
