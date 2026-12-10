<div id="modalmantenimiento" class="modal fade" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content bd-0">
            <div class="modal-header pd-y-20 pd-x-25">
                <h6 id="lbltitulo" class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Nuevo Registro</h6>
            </div>

            <form id="producto_form" method="post" autocomplete="off" novalidate>
                <input type="hidden" id="prod_id" name="prod_id">
                <div class="modal-body pd-25">
                    <div class="form-group">
                        <label class="form-control-label">Nombre del Producto: <span class="tx-danger">*</span></label>
                        <input type="text" class="form-control" name="prod_nom" id="prod_nom" maxlength="150" placeholder="Ingrese el nombre del producto">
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
