-- Sistema de Ventas UniNorte - estructura de base de datos.
-- Importar en la base ya creada (en local: primero ejecutar ventas_local_crear_bd.sql).
CREATE TABLE IF NOT EXISTS tm_producto (
  prod_id   INT(11)      NOT NULL AUTO_INCREMENT,
  prod_nom  VARCHAR(150) NOT NULL,
  fech_crea DATETIME     NULL,
  fech_modi DATETIME     NULL,
  fech_elim DATETIME     NULL,
  est       INT(1)       NOT NULL DEFAULT 1,
  PRIMARY KEY (prod_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tm_usuario (
  usu_id     INT(11)      NOT NULL AUTO_INCREMENT,
  usu_nom    VARCHAR(150) NOT NULL,
  usu_sesion VARCHAR(150) NOT NULL,
  usu_clave  VARCHAR(255) NOT NULL,
  fech_crea  DATETIME     NULL,
  fech_modi  DATETIME     NULL,
  fech_elim  DATETIME     NULL,
  est        INT(1)       NOT NULL DEFAULT 1,
  PRIMARY KEY (usu_id),
  KEY idx_usu_sesion (usu_sesion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- NOTA: no se precargan usuarios. Los usuarios se crean desde la aplicacion
-- (modulo Usuarios). Si la tabla esta vacia, la pantalla de login ofrece
-- "Crear primer usuario" (solo disponible mientras no exista ningun usuario activo).
