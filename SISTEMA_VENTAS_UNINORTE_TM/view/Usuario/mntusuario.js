var tabla;

$(document).ready(function () {

    // La búsqueda de DataTables filtra mientras se escribe (por nombre o usuario)
    tabla = $('#usuario_data').DataTable({
        processing: true,
        ajax: {
            url: '../../controller/usuario.php?op=listar',
            type: "get",
            dataType: "json",
            error: function (xhr) { UI.errorAjax(xhr); }
        },
        destroy: true,
        responsive: true,
        info: true,
        pageLength: 10,
        order: [[0, "desc"]],
        columnDefs: [{ orderable: false, targets: [6] }],
        language: $.extend({}, UI.idioma, { sSearch: "Buscar:", sSearchPlaceholder: "Ingrese nombre o usuario..." })
    });
});

function modoClave(nuevo) {
    $("#usu_clave").val("").attr("type", "password");
    $("#btnVerClave i").attr("class", "fa fa-eye");
    if (nuevo) {
        $("#lblclave").html('Contraseña: <span class="tx-danger">*</span>');
        $("#usu_clave").attr("placeholder", "Ingrese la contraseña");
        $("#ayudaclave").hide();
    } else {
        $("#lblclave").text("Nueva contraseña (opcional):");
        $("#usu_clave").attr("placeholder", "Dejar en blanco para no cambiarla");
        $("#ayudaclave").show();
    }
}

$("#btnNuevo").on("click", function () {
    $("#lbltitulo").text("Nuevo Registro");
    $("#usuario_form")[0].reset();
    $("#usu_id").val("");
    modoClave(true);
    $("#modalmantenimiento").modal("show");
});

$("#btnVerClave").on("click", function () {
    var $i = $("#usu_clave");
    var oculto = $i.attr("type") === "password";
    $i.attr("type", oculto ? "text" : "password");
    $(this).find("i").attr("class", oculto ? "fa fa-eye-slash" : "fa fa-eye");
});

$("#modalmantenimiento").on("shown.bs.modal", function () { $("#usu_nom").trigger("focus"); });

$("#usuario_form").on("submit", function (e) {
    e.preventDefault();
    var nuevo = $("#usu_id").val() === "";

    if ($.trim($("#usu_nom").val()) === "" || $.trim($("#usu_sesion").val()) === "") {
        UI.notificar("warning", "El nombre y el usuario son obligatorios.");
        return;
    }
    if (nuevo && $("#usu_clave").val() === "") {
        UI.notificar("warning", "La contraseña es obligatoria.");
        return;
    }
    $.ajax({
        url: "../../controller/usuario.php?op=guardaryeditar",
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

function editar(usu_id) {
    $.post("../../controller/usuario.php?op=mostrar", { usu_id: usu_id }, function (r) {
        if (!r.ok) { UI.notificar("danger", r.msg); return; }
        $("#lbltitulo").text("Editar Usuario");
        $("#usu_id").val(r.usu_id);
        $("#usu_nom").val(r.usu_nom);
        $("#usu_sesion").val(r.usu_sesion);
        modoClave(false);
        $("#modalmantenimiento").modal("show");
    }, "json").fail(UI.errorAjax);
}

function eliminar(usu_id) {
    UI.confirmar("¿Desea eliminar el usuario seleccionado?", function () {
        $.post("../../controller/usuario.php?op=eliminar", { usu_id: usu_id }, function (r) {
            tabla.ajax.reload(null, false);
            UI.notificar(r.ok ? "success" : "danger", r.msg);
        }, "json").fail(UI.errorAjax);
    });
}
