var tabla;

$(document).ready(function () {

    tabla = $('#producto_data').DataTable({
        processing: true,
        ajax: {
            url: '../../controller/producto.php?op=listar',
            type: "get",
            dataType: "json",
            error: function (xhr) { UI.errorAjax(xhr); }
        },
        destroy: true,
        responsive: true,
        info: true,
        pageLength: 10,
        order: [[0, "desc"]],
        columnDefs: [{ orderable: false, targets: [3, 4] }],
        language: UI.idioma
    });
});

$("#btnNuevo").on("click", function () {
    $("#lbltitulo").text("Nuevo Registro");
    $("#producto_form")[0].reset();
    $("#prod_id").val("");
    $("#modalmantenimiento").modal("show");
});

$("#modalmantenimiento").on("shown.bs.modal", function () { $("#prod_nom").trigger("focus"); });

$("#producto_form").on("submit", function (e) {
    e.preventDefault();
    if ($.trim($("#prod_nom").val()) === "") {
        UI.notificar("warning", "El nombre del producto es obligatorio.");
        return;
    }
    $.ajax({
        url: "../../controller/producto.php?op=guardaryeditar",
        type: "POST",
        data: $(this).serialize(),
        dataType: "json",
        success: function (r) {
            if (r.ok) {
                $("#modalmantenimiento").modal("hide");
                tabla.ajax.reload(null, false);
                UI.notificar("success", r.msg);
            } else {
                UI.notificar("danger", r.msg);
            }
        },
        error: UI.errorAjax
    });
});

function editar(prod_id) {
    $.post("../../controller/producto.php?op=mostrar", { prod_id: prod_id }, function (r) {
        if (!r.ok) { UI.notificar("danger", r.msg); return; }
        $("#lbltitulo").text("Editar Registro");
        $("#prod_id").val(r.prod_id);
        $("#prod_nom").val(r.prod_nom);
        $("#modalmantenimiento").modal("show");
    }, "json").fail(UI.errorAjax);
}

function eliminar(prod_id) {
    UI.confirmar("¿Desea eliminar el producto seleccionado?", function () {
        $.post("../../controller/producto.php?op=eliminar", { prod_id: prod_id }, function (r) {
            tabla.ajax.reload(null, false);
            UI.notificar(r.ok ? "success" : "danger", r.msg);
        }, "json").fail(UI.errorAjax);
    });
}
