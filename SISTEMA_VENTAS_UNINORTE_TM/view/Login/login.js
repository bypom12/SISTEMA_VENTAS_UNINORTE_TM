function mostrar($el, clase, texto) {
    $el.attr("class", "alert " + clase).text(texto).show();
}

$("#login_form").on("submit", function (e) {
    e.preventDefault();
    var $msg = $("#login_msg");
    if ($.trim($("#usu_sesion").val()) === "" || $("#usu_clave").val() === "") {
        mostrar($msg, "alert-warning", "Ingrese su usuario y contraseña.");
        return;
    }
    $.post("../../controller/login.php?op=login", $(this).serialize(), function (r) {
        if (r.ok) {
            window.location = "../HOME/index.php";
        } else {
            mostrar($msg, "alert-danger", r.msg);
        }
    }, "json").fail(function () {
        mostrar($msg, "alert-danger", "Error al comunicarse con el servidor.");
    });
});

$("#primero_form").on("submit", function (e) {
    e.preventDefault();
    var $msg = $("#primero_msg");
    $.post("../../controller/login.php?op=primer_usuario", $(this).serialize(), function (r) {
        if (r.ok) {
            mostrar($msg, "alert-success", r.msg);
            setTimeout(function () { window.location.reload(); }, 1200);
        } else {
            mostrar($msg, "alert-danger", r.msg);
        }
    }, "json").fail(function () {
        mostrar($msg, "alert-danger", "Error al comunicarse con el servidor.");
    });
});
