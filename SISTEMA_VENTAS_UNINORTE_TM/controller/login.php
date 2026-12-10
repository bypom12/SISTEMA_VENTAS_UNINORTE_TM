<?php

require_once("../config/conexion.php");
require_once("../config/auth.php");
require_once("../model/Usuario.php");

$usuario = new Usuario();
$op = $_GET["op"] ?? "";

try {
    switch ($op) {

        case "login":
            $sesion = trim($_POST["usu_sesion"] ?? "");
            $clave  = $_POST["usu_clave"] ?? "";

            if ($sesion === "" || $clave === "") {
                responder(false, "Ingrese su usuario y contraseña.");
            }
            $row = $usuario->login($sesion, $clave);
            if (!$row) {
                responder(false, "Usuario o contraseña incorrectos.");
            }
            session_regenerate_id(true);
            $_SESSION["usu_id"]     = (int)$row["usu_id"];
            $_SESSION["usu_nom"]    = $row["usu_nom"];
            $_SESSION["usu_sesion"] = $row["usu_sesion"];
            responder(true, "Bienvenido " . $row["usu_nom"]);
            break;

        // Solo disponible mientras no exista ningún usuario activo (primer arranque)
        case "primer_usuario":
            if ($usuario->contar_activos() > 0) {
                responder(false, "Ya existen usuarios registrados. Inicie sesión.");
            }
            $nom    = trim($_POST["usu_nom"] ?? "");
            $sesion = trim($_POST["usu_sesion"] ?? "");
            $clave  = $_POST["usu_clave"] ?? "";
            if ($nom === "" || $sesion === "" || strlen($clave) < 4) {
                responder(false, "Complete todos los campos (contraseña de al menos 4 caracteres).");
            }
            $usuario->insert_usuario($nom, $sesion, $clave);
            responder(true, "Usuario creado. Ya puede iniciar sesión.");
            break;

        case "logout":
            $_SESSION = [];
            if (ini_get("session.use_cookies")) {
                $p = session_get_cookie_params();
                setcookie(session_name(), "", time() - 42000, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
            }
            session_destroy();
            header("Location: ../view/Login/index.php");
            exit;

        default:
            responder(false, "Operación no válida.");
    }
} catch (Throwable $e) {
    http_response_code(500);
    responder(false, "Error interno al procesar la operación.");
}
