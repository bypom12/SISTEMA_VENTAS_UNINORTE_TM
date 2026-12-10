<?php
$menu_activo = "dashboard";
$titulo = "Dashboard";
require_once("../partials/header.php");
require_once("../../config/conexion.php");
require_once("../../model/Producto.php");

// Los valores de las tarjetas se obtienen de MySQL (no son datos estáticos)
$est = (new Producto())->get_estadisticas();
$activos   = (int)$est["activos"];
$inactivos = (int)$est["inactivos"];
$total     = (int)$est["total"];
$pct_act   = $total > 0 ? round($activos * 100 / $total) : 0;
$pct_ina   = $total > 0 ? 100 - $pct_act : 0;
?>
      <div class="br-pageheader pd-y-15 pd-l-20">
        <nav class="breadcrumb pd-0 mg-0 tx-12">
          <a class="breadcrumb-item" href="index.php">Inicio</a>
          <span class="breadcrumb-item active">Dashboard</span>
        </nav>
      </div>
      <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <h4 class="tx-gray-800 mg-b-5">Dashboard</h4>
        <p class="mg-b-0">Bienvenido, <strong><?= $nombre_usuario ?></strong>.</p>
      </div>

      <div class="br-pagebody">
        <div class="row row-sm">
          <div class="col-sm-6 col-xl-4">
            <div class="bg-info rounded overflow-hidden">
              <div class="pd-x-20 pd-t-20 d-flex align-items-center">
                <i class="ion ion-bag tx-60 lh-0 tx-white op-7"></i>
                <div class="mg-l-20">
                  <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Productos activos</p>
                  <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1" id="cardActivos"><?= $activos ?></p>
                </div>
              </div>
              <div class="pd-b-20"></div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-4 mg-t-20 mg-sm-t-0">
            <div class="bg-danger rounded overflow-hidden">
              <div class="pd-x-20 pd-t-20 d-flex align-items-center">
                <i class="ion ion-close-circled tx-60 lh-0 tx-white op-7"></i>
                <div class="mg-l-20">
                  <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Productos inactivos</p>
                  <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1" id="cardInactivos"><?= $inactivos ?></p>
                </div>
              </div>
              <div class="pd-b-20"></div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-4 mg-t-20 mg-xl-t-0">
            <div class="bg-primary rounded overflow-hidden">
              <div class="pd-x-20 pd-t-20 d-flex align-items-center">
                <i class="ion ion-clipboard tx-60 lh-0 tx-white op-7"></i>
                <div class="mg-l-20">
                  <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Total de productos</p>
                  <p class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1" id="cardTotal"><?= $total ?></p>
                </div>
              </div>
              <div class="pd-b-20"></div>
            </div>
          </div>
        </div>

        <div class="row row-sm mg-t-20">
          <div class="col-lg-6">
            <div class="card bd-0 shadow-base pd-25">
              <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-20">Resumen de productos</h6>
              <div class="d-flex align-items-center">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                     style="width:150px;height:150px;flex:none;background:conic-gradient(#23BF08 0 <?= $pct_act ?>%, #DC3545 <?= $pct_act ?>% 100%)<?= $total === 0 ? ';background:#dee2e6' : '' ?>">
                  <div class="bg-white rounded-circle d-flex flex-column align-items-center justify-content-center" style="width:100px;height:100px">
                    <strong class="tx-20"><?= $total ?></strong><span class="tx-11">Productos</span>
                  </div>
                </div>
                <div class="mg-l-30">
                  <p class="mg-b-10"><span class="square-10 bg-success d-inline-block rounded-circle mg-r-5"></span> Activos <strong><?= $pct_act ?>%</strong></p>
                  <p class="mg-b-0"><span class="square-10 bg-danger d-inline-block rounded-circle mg-r-5"></span> Inactivos <strong><?= $pct_ina ?>%</strong></p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6 mg-t-20 mg-lg-t-0">
            <div class="card bd-0 shadow-base pd-25">
              <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-20">Información del sistema</h6>
              <p class="mg-b-10"><i class="fa fa-user mg-r-10 tx-gray-600"></i> <strong>Usuario:</strong> <?= $nombre_usuario ?></p>
              <p class="mg-b-10"><i class="fa fa-calendar mg-r-10 tx-gray-600"></i> <strong>Fecha:</strong> <?= date("d/m/Y") ?></p>
              <p class="mg-b-0"><i class="fa fa-clock-o mg-r-10 tx-gray-600"></i> <strong>Hora:</strong> <?= date("H:i") ?></p>
            </div>
          </div>
        </div>
      </div>

<?php require_once("../partials/footer.php"); ?>
  </body>
</html>
