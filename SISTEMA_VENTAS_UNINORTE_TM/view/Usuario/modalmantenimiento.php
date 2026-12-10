<div id="modalmantenimiento" class="modal fade" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content bd-0">
            <div class="modal-header pd-y-20 pd-x-25">
                <h6 id="lbltitulo" class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Nuevo Registro</h6>
            </div>

            <form id="usuario_form" method="post" autocomplete="off" novalidate>
                <input type="hidden" id="usu_id" name="usu_id">
                <div class="modal-body pd-25">
                    <div class="form-group">
                        <label class="form-control-label">Nombre: <span class="tx-danger">*</span></label>
                        <input type="text" class="form-control" name="usu_nom" id="usu_nom" maxlength="150" placeholder="Ingrese el nombre completo">
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Usuario (nombre de sesión): <span class="tx-danger">*</span></label>
                        <input type="text" class="form-control" name="usu_sesion" id="usu_sesion" maxlength="150" placeholder="Ingrese el nombre de usuario" autocomplete="off">
                    </div>
                    <div class="form-group mg-b-0">
                        <label id="lblclave" class="form-control-label">Contraseña: <span class="tx-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" class="form-control" name="usu_clave" id="usu_clave" placeholder="Ingrese la contraseña" autocomplete="new-password">
                            <span class="input-group-btn">
                                <button class="btn btn-secondary" type="button" id="btnVerClave" title="Mostrar/ocultar"><i class="fa fa-eye"></i></button>
                            </span>
                        </div>
                        <small id="ayudaclave" class="form-text text-muted" style="display:none">Deje en blanco para conservar la contraseña actual.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium">Guardar</button>
                    <button type="button" class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium" data-dismiss="modal">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
</div>
