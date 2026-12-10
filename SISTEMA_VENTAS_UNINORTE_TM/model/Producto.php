<?php

// La clase Producto hereda las funciones de la clase Conectar
class Producto extends Conectar
{
    // Obtiene todos los productos activos
    public function get_producto()
    {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = $conectar->prepare("SELECT * FROM tm_producto WHERE est = 1 ORDER BY prod_id DESC");
        $sql->execute();
        return $sql->fetchAll();
    }

    // Obtiene un producto activo por su ID
    public function get_producto_x_id($prod_id)
    {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = $conectar->prepare("SELECT * FROM tm_producto WHERE prod_id = ? AND est = 1");
        $sql->bindValue(1, $prod_id);
        $sql->execute();
        return $sql->fetchAll();
    }

    // Eliminación lógica
    public function delete_producto($prod_id)
    {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = $conectar->prepare("UPDATE tm_producto SET est = 0, fech_elim = now() WHERE prod_id = ? AND est = 1");
        $sql->bindValue(1, $prod_id);
        $sql->execute();
        return $sql->rowCount();
    }

    public function insert_producto($prod_nom)
    {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = $conectar->prepare("INSERT INTO tm_producto (prod_id, prod_nom, fech_crea, fech_modi, fech_elim, est)
                                   VALUES (NULL, ?, now(), NULL, NULL, 1)");
        $sql->bindValue(1, $prod_nom);
        $sql->execute();
        return $sql->rowCount();
    }

    public function update_producto($prod_id, $prod_nom)
    {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = $conectar->prepare("UPDATE tm_producto SET prod_nom = ?, fech_modi = now() WHERE prod_id = ? AND est = 1");
        $sql->bindValue(1, $prod_nom);
        $sql->bindValue(2, $prod_id);
        $sql->execute();
        return $sql->rowCount();
    }

    // Estadísticas para las tarjetas del Dashboard (consultas SQL reales)
    public function get_estadisticas()
    {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = $conectar->prepare("SELECT
                COALESCE(SUM(est = 1), 0) AS activos,
                COALESCE(SUM(est = 0), 0) AS inactivos,
                COUNT(*)                  AS total
            FROM tm_producto");
        $sql->execute();
        return $sql->fetch();
    }
}
