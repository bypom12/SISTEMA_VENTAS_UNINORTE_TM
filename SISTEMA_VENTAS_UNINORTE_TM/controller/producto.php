<?php

require_once("../config/conexion.php");
require_once("../config/auth.php");
require_once("../model/Producto.php");

requerir_login_ajax();

$producto = new Producto();
$op = $_GET["op"] ?? "";

try {
    switch ($op) {

        case "listar":
            $data = [];
            foreach ($producto->get_producto() as $row) {
                $id = (int)$row["prod_id"];
                $data[] = [
                    $id,
                    htmlspecialchars($row["prod_nom"]),
                    '<span class="badge badge-success">Activo</span>',
                    '<button type="button" onclick="editar(' . $id . ');" class="btn btn-outline-primary btn-icon" title="Editar"><div class="fa fa-edit"></div></button>',
                    '<button type="button" onclick="eliminar(' . $id . ');" class="btn btn-outline-danger btn-icon" title="Eliminar"><div class="fa fa-trash"></div></button>',
                ];
            }
            header("Content-Type: application/json; charset=utf-8");
            echo json_encode(["sEcho" => 1, "iTotalRecords" => count($data), "iTotalDisplayRecords" => count($data), "aaData" => $data]);
            break;

        case "guardaryeditar":
            $prod_id  = (int)($_POST["prod_id"] ?? 0);
            $prod_nom = trim($_POST["prod_nom"] ?? "");

            if ($prod_nom === "") {
                responder(false, "El nombre del producto es obligatorio.");
            }
            if (mb_strlen($prod_nom) > 150) {
                responder(false, "El nombre no puede superar los 150 caracteres.");
            }

            if ($prod_id === 0) {
                $producto->insert_producto($prod_nom);
                responder(true, "Producto registrado correctamente.");
            }
            if (count($producto->get_producto_x_id($prod_id)) === 0) {
                responder(false, "El producto no existe.");
            }
            $producto->update_producto($prod_id, $prod_nom);
            responder(true, "Producto actualizado correctamente.");
            break;

        case "mostrar":
            $datos = $producto->get_producto_x_id((int)($_POST["prod_id"] ?? 0));
            if (count($datos) === 0) {
                responder(false, "El producto no existe.");
            }
            responder(true, "", ["prod_id" => $datos[0]["prod_id"], "prod_nom" => $datos[0]["prod_nom"]]);
            break;

        case "eliminar":
            $filas = $producto->delete_producto((int)($_POST["prod_id"] ?? 0));
            if ($filas === 0) {
                responder(false, "No se pudo eliminar: el producto no existe.");
            }
            responder(true, "Producto eliminado correctamente.");
            break;

        default:
            responder(false, "Operación no válida.");
    }
} catch (Throwable $e) {
    http_response_code(500);
    responder(false, "Error interno al procesar la operación.");
}
