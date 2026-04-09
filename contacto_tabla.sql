-- ============================================
--  LibroWorld — Tabla de Contactos
--  Ejecutar en la base de datos: dblibreria
-- ============================================

CREATE TABLE IF NOT EXISTS `contacto` (
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `fecha`       DATETIME     NOT NULL,
    `correo`      VARCHAR(100) NOT NULL,
    `nombre`      VARCHAR(100) NOT NULL,
    `asunto`      VARCHAR(150) NOT NULL,
    `comentario`  TEXT         NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Nota: Esta tabla también se crea automáticamente
-- cuando se accede a la página contacto.php por primera vez.
