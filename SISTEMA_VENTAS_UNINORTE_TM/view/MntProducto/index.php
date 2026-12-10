<?php
$menu_activo = "productos";
$titulo = "Productos";
require_once("../partials/header.php");
?>
      <div class="br-pageheader pd-y-15 pd-l-20">
        <nav class="breadcrumb pd-0 mg-0 tx-12">
          <a class="breadcrumb-item" href="../HOME/index.php">Mantenimiento</a>
          <span class="breadcrumb-item active">Productos</span>
        </nav>
      </div>
      <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <h4 class="tx-gray-800 mg-b-5">Productos</h4>
        <p class="mg-b-0">Registro, edición y eliminación de productos.</p>
      </div>

      <div class="br-pagebody">
        <div class="br-section-wrapper">
          <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10">Mantenimiento de Productos</h6>
          <button id="btnNuevo" class="btn btn-oblong btn-primary mg-b-10"><i class="fa fa-plus mg-r-5"></i> Nuevo Registro</button>

          <div class="table-wrapper">
            <table id="producto_data" class="table display responsive nowrap">
              <thead>
                <tr>
                  <th class="wd-10p">#</th>
                  <th class="wd-50p">Nombre Producto</th>
                  <th class="wd-15p">Estado</th>
                  <th class="wd-10p">Editar</th>
                  <th class="wd-10p">Eliminar</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>
      </div>

<?php require_once("modalmantenimiento.php"); ?>
<?php require_once("../partials/footer.php"); ?>
    <script src="mntproducto.js"></script>
  </body>
</html>
