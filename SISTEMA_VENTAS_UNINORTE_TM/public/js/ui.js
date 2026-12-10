// Utilidades de interfaz: mensajes (toast) y confirmación, con componentes de BRACKET/Bootstrap.
var UI = (function () {

    function notificar(tipo, msg) {
        // tipo: success | danger | warning | info
        var $c = $("#ui-toasts");
        if (!$c.length) {
            $c = $('<div id="ui-toasts" style="position:fixed;top:75px;right:20px;z-index:2000;width:340px;max-width:90%"></div>').appendTo("body");
        }
        var $a = $('<div class="alert alert-' + tipo + ' alert-dismissible mg-b-10" role="alert">' +
            '<button type="button" class="close" data-dismiss="alert" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>' +
            '<span class="msg"></span></div>');
        $a.find(".msg").text(msg);
        $c.append($a);
        setTimeout(function () { $a.fadeOut(300, function () { $a.remove(); }); }, 4500);
    }

    function confirmar(msg, onSi) {
        $("#ui-confirm").remove();
        var $m = $('<div id="ui-confirm" class="modal fade" data-backdrop="static"><div class="modal-dialog modal-dialog-centered" role="document">' +
            '<div class="modal-content bd-0 tx-14"><div class="modal-header pd-y-20 pd-x-25">' +
            '<h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Confirmar</h6></div>' +
            '<div class="modal-body pd-25"><p class="mg-b-0 msg"></p></div>' +
            '<div class="modal-footer"><button type="button" class="btn btn-danger tx-11 tx-uppercase pd-y-12 pd-x-25 btn-si">Sí, eliminar</button>' +
            '<button type="button" class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25" data-dismiss="modal">Cancelar</button></div>' +
            '</div></div></div>');
        $m.find(".msg").text(msg);
        $m.find(".btn-si").on("click", function () { $m.modal("hide"); onSi(); });
        $m.on("hidden.bs.modal", function () { $m.remove(); });
        $("body").append($m);
        $m.modal("show");
    }

    // Traducción común de DataTables
    var idioma = {
        sProcessing: "Procesando...", sLengthMenu: "Mostrar _MENU_ registros",
        sZeroRecords: "No se encontraron resultados", sEmptyTable: "Ningún dato disponible en esta tabla",
        sInfo: "Mostrando un total de _TOTAL_ registros", sInfoEmpty: "Mostrando un total de 0 registros",
        sInfoFiltered: "(Filtrado de un total de _MAX_ registros)", sSearch: "Buscar:",
        sLoadingRecords: "Cargando...",
        oPaginate: { sFirst: "Primero", sLast: "Último", sNext: "Siguiente", sPrevious: "Anterior" }
    };

    // Maneja errores de AJAX (incluye sesión expirada)
    function errorAjax(xhr) {
        if (xhr.status === 401) {
            window.location = "../Login/index.php";
            return;
        }
        var msg = "Error al comunicarse con el servidor.";
        try { msg = JSON.parse(xhr.responseText).msg || msg; } catch (e) {}
        notificar("danger", msg);
    }

    return { notificar: notificar, confirmar: confirmar, idioma: idioma, errorAjax: errorAjax };
})();
