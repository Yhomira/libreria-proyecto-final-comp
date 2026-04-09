<?php
// Configuración de conexión PDO para InfinityFree
define('DB_HOST', 'sql205.infinityfree.com');
define('DB_NAME', 'if0_41615074_libreria');
define('DB_USER', 'if0_41615074');
define('DB_PASS', 'RPLGrLMG1Q');
define('DB_CHARSET', 'utf8');

function getConexion() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET . ";port=3306";
            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => true,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $opciones);
        } catch (PDOException $e) {
            die('<div style="background:#fee;border:1px solid #f00;padding:20px;margin:20px;border-radius:8px;">
                <strong>Error de conexión a la base de datos:</strong><br>' . 
                htmlspecialchars($e->getMessage()) . 
                '<br><br><em>Verifique las credenciales en includes/conexion.php</em>
                </div>');
        }
    }
    return $pdo;
}
?>
