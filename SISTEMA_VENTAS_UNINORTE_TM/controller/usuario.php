<?php

require_once("../config/conexion.php");
require_once("../config/auth.php");
require_once("../model/Usuario.php");

requerir_login_ajax();

$usuario = new Usuario();
$op = $_GET["op"] ?? "";

try {
    switch ($op) {

        case "listar":
            $data = [];
            foreach ($usuario->get_usuarios() as $row) {
                $id = (int)$row["usu_id"];
                $data[] = [
                    $id,
                    htmlspecialchars($row["usu_nom"]),
                    htmlspecialchars($row["usu_sesion"]),
                    $row["fech_crea"] ? date("d/m/Y H:i", strtotime($row["fech_crea"])) : "-",
                    $row["fech_modi"] ? date("d/m/Y H:i", strtotime($row["fech_modi"])) : "-",
                    '<span class="badge badge-success">Activo</span>',
                    '<button type="button" onclick="editar(' . $id . ');" class="btn btn-outline-primary btn-icon" title="Editar"><div class="fa fa-edit"></div></button> ' .
                    '<button type="button" onclick="eliminar(' . $id . ');" class="btn btn-outline-danger btn-icon" title="Eliminar"><div class="fa fa-trash"></div></button>',
                ];
            }
            header("Content-Type: application/json; charset=utf-8");
            echo json_encode(["sEcho" => 1, "iTotalRecords" => count($data), "iTotalDisplayRecords" => count($data), "aaData" => $data]);
            break;

        case "guardaryeditar":
            $usu_id     = (int)($_POST["usu_id"] ?? 0);
            $usu_nom    = trim($_POST["usu_nom"] ?? "");
            $usu_sesion = trim($_POST["usu_sesion"] ?? "");
            $usu_clave  = $_POST["usu_clave"] ?? "";

            if ($usu_nom === "" || $usu_sesion === "") {
                responder(false, "El nombre y el nombre de sesión son obligatorios.");
            }
            if (mb_strlen($usu_nom) > 150 || mb_strlen($usu_sesion) > 150) {
                responder(false, "Nombre y nombre de sesión no pueden superar los 150 caracteres.");
            }
            if ($usuario->existe_sesion($usu_sesion, $usu_id)) {
                responder(false, "El nombre de sesión \"" . $usu_sesion . "\" ya está registrado.");
            }

            if ($usu_id === 0) {
                if ($usu_clave === "") {
                    responder(false, "La contraseña es obligatoria.");
                }
                if (strlen($usu_clave) < 4) {
                    responder(false, "La contraseña debe tener al menos 4 caracteres.");
                }
                $usuario->insert_usuario($usu_nom, $usu_sesion, $usu_clave);
                responder(true, "Usuario registrado correctamente.");
            }

            if (count($usuario->get_usuario_x_id($usu_id)) === 0) {
                responder(false, "El usuario no existe.");
            }
            if ($usu_clave !== "" && strlen($usu_clave) < 4) {
                responder(false, "La contraseña debe tener al menos 4 caracteres.");
            }
            $usuario->update_usuario($usu_id, $usu_nom, $usu_sesion, $usu_clave);
            // Mantiene actualizado el nombre mostrado si se edita al usuario logueado
            if ($usu_id === (int)$_SESSION["usu_id"]) {
                $_SESSION["usu_nom"] = $usu_nom;
            }
            responder(true, "Usuario actualizado correctamente.");
            break;

        case "mostrar":
            $datos = $usuario->get_usuario_x_id((int)($_POST["usu_id"] ?? 0));
            if (count($datos) === 0) {
                responder(false, "El usuario no existe.");
            }
            // Nunca se devuelve la contraseña almacenada
            responder(true, "", [
                "usu_id"     => $datos[0]["usu_id"],
                "usu_nom"    => $datos[0]["usu_nom"],
                "usu_sesion" => $datos[0]["usu_sesion"],
            ]);
            break;

        case "eliminar":
            $usu_id = (int)($_POST["usu_id"] ?? 0);
            if ($usu_id === (int)$_SESSION["usu_id"]) {
                responder(false, "No puede eliminar el usuario con el que inició sesión.");
            }
            if ($usuario->delete_usuario($usu_id) === 0) {
                responder(false, "No se pudo eliminar: el usuario no existe.");
            }
            responder(true, "Usuario eliminado correctamente.");
            break;

        default:
            responder(false, "Operación no válida.");
    }
} catch (Throwable $e) {
    http_response_code(500);
    responder(false, "Error interno al procesar la operación.");
}
