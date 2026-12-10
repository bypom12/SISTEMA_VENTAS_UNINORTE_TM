<?php

class Usuario extends Conectar
{
    // Lista solo usuarios activos (sin exponer la clave)
    public function get_usuarios()
    {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = $conectar->prepare("SELECT usu_id, usu_nom, usu_sesion, fech_crea, fech_modi, est
                                   FROM tm_usuario WHERE est = 1 ORDER BY usu_id DESC");
        $sql->execute();
        return $sql->fetchAll();
    }

    public function get_usuario_x_id($usu_id)
    {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = $conectar->prepare("SELECT usu_id, usu_nom, usu_sesion FROM tm_usuario WHERE usu_id = ? AND est = 1");
        $sql->bindValue(1, $usu_id);
        $sql->execute();
        return $sql->fetchAll();
    }

    // Verifica si el nombre de sesión ya existe entre usuarios activos
    public function existe_sesion($usu_sesion, $excluir_id = 0)
    {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = $conectar->prepare("SELECT COUNT(*) FROM tm_usuario WHERE usu_sesion = ? AND est = 1 AND usu_id <> ?");
        $sql->bindValue(1, $usu_sesion);
        $sql->bindValue(2, (int)$excluir_id, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchColumn() > 0;
    }

    public function insert_usuario($usu_nom, $usu_sesion, $usu_clave)
    {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = $conectar->prepare("INSERT INTO tm_usuario (usu_id, usu_nom, usu_sesion, usu_clave, fech_crea, fech_modi, fech_elim, est)
                                   VALUES (NULL, ?, ?, ?, now(), NULL, NULL, 1)");
        $sql->bindValue(1, $usu_nom);
        $sql->bindValue(2, $usu_sesion);
        $sql->bindValue(3, password_hash($usu_clave, PASSWORD_DEFAULT));
        $sql->execute();
        return $sql->rowCount();
    }

    // Si $usu_clave viene vacía, la contraseña actual no se modifica
    public function update_usuario($usu_id, $usu_nom, $usu_sesion, $usu_clave = "")
    {
        $conectar = parent::conexion();
        parent::set_names();
        if ($usu_clave !== "") {
            $sql = $conectar->prepare("UPDATE tm_usuario SET usu_nom = ?, usu_sesion = ?, usu_clave = ?, fech_modi = now()
                                       WHERE usu_id = ? AND est = 1");
            $sql->bindValue(1, $usu_nom);
            $sql->bindValue(2, $usu_sesion);
            $sql->bindValue(3, password_hash($usu_clave, PASSWORD_DEFAULT));
            $sql->bindValue(4, $usu_id, PDO::PARAM_INT);
        } else {
            $sql = $conectar->prepare("UPDATE tm_usuario SET usu_nom = ?, usu_sesion = ?, fech_modi = now()
                                       WHERE usu_id = ? AND est = 1");
            $sql->bindValue(1, $usu_nom);
            $sql->bindValue(2, $usu_sesion);
            $sql->bindValue(3, $usu_id, PDO::PARAM_INT);
        }
        $sql->execute();
        return $sql->rowCount();
    }

    // Eliminación lógica
    public function delete_usuario($usu_id)
    {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = $conectar->prepare("UPDATE tm_usuario SET est = 0, fech_elim = now() WHERE usu_id = ? AND est = 1");
        $sql->bindValue(1, $usu_id, PDO::PARAM_INT);
        $sql->execute();
        return $sql->rowCount();
    }

    public function contar_activos()
    {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = $conectar->prepare("SELECT COUNT(*) FROM tm_usuario WHERE est = 1");
        $sql->execute();
        return (int)$sql->fetchColumn();
    }

    // Login: solo usuarios activos; la contraseña se verifica con password_verify()
    public function login($usu_sesion, $usu_clave)
    {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = $conectar->prepare("SELECT usu_id, usu_nom, usu_sesion, usu_clave FROM tm_usuario WHERE usu_sesion = ? AND est = 1");
        $sql->bindValue(1, $usu_sesion);
        $sql->execute();
        $row = $sql->fetch();
        if ($row && password_verify($usu_clave, $row["usu_clave"])) {
            return $row;
        }
        return false;
    }
}
