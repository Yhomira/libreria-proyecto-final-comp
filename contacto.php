<?php
$pageTitle  = 'Contacto';
$activePage = 'contacto';
$rootPath   = '';
require_once 'includes/conexion.php';

$mensaje = '';
$tipoMensaje = '';

// Crear tabla contacto si no existe
$pdo = getConexion();
$pdo->exec("
    CREATE TABLE IF NOT EXISTS `contacto` (
        `id`          INT AUTO_INCREMENT PRIMARY KEY,
        `fecha`       DATETIME NOT NULL,
        `correo`      VARCHAR(100) NOT NULL,
        `nombre`      VARCHAR(100) NOT NULL,
        `asunto`      VARCHAR(150) NOT NULL,
        `comentario`  TEXT NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
");

// Procesar el formulario (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre     = trim($_POST['nombre']     ?? '');
    $correo     = trim($_POST['correo']     ?? '');
    $asunto     = trim($_POST['asunto']     ?? '');
    $comentario = trim($_POST['comentario'] ?? '');
    $fecha      = date('Y-m-d H:i:s');

    // Validación básica
    if (empty($nombre) || empty($correo) || empty($asunto) || empty($comentario)) {
        $tipoMensaje = 'error';
        $mensaje = 'Por favor, complete todos los campos del formulario.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $tipoMensaje = 'error';
        $mensaje = 'El correo electrónico ingresado no es válido.';
    } else {
        // Insertar usando PDO con sentencia preparada
        $stmt = $pdo->prepare("
            INSERT INTO contacto (fecha, correo, nombre, asunto, comentario)
            VALUES (:fecha, :correo, :nombre, :asunto, :comentario)
        ");
        $stmt->execute([
            ':fecha'      => $fecha,
            ':correo'     => $correo,
            ':nombre'     => $nombre,
            ':asunto'     => $asunto,
            ':comentario' => $comentario,
        ]);

        $tipoMensaje = 'success';
        $mensaje = '¡Mensaje enviado con éxito! Nos pondremos en contacto contigo pronto.';

        // Limpiar campos tras envío exitoso
        $nombre = $correo = $asunto = $comentario = '';
    }
}

require_once 'includes/header.php';
?>

<!-- PAGE HERO -->
<section class="page-hero">
    <div class="page-hero-content">
        <h1><i class="fas fa-envelope"></i> Contáctanos</h1>
        <p>Estamos aquí para ayudarte — escríbenos cuando quieras</p>
    </div>
</section>

<div class="section">
    <div class="contact-wrapper">

        <!-- Información de contacto -->
        <aside>
            <h3>Información de Contacto</h3>
            <div class="contact-item">
                <div class="contact-item-icon"><i class="fas fa-map-marker-alt"></i></div>
                <div class="contact-item-text">
                    <strong>Dirección</strong>
                    <span>Santo Domingo, República Dominicana</span>
                </div>
            </div>
            <div class="contact-item">
                <div class="contact-item-icon"><i class="fas fa-envelope"></i></div>
                <div class="contact-item-text">
                    <strong>Correo Electrónico</strong>
                    <span>info@libroworld.com</span>
                </div>
            </div>
            <div class="contact-item">
                <div class="contact-item-icon"><i class="fas fa-phone"></i></div>
                <div class="contact-item-text">
                    <strong>Teléfono</strong>
                    <span>+1 (809) 000-0000</span>
                </div>
            </div>
            <div class="contact-item">
                <div class="contact-item-icon"><i class="fas fa-clock"></i></div>
                <div class="contact-item-text">
                    <strong>Horario de Atención</strong>
                    <span>Lunes a Viernes, 8am – 5pm</span>
                </div>
            </div>
        </aside>

        <!-- Formulario de contacto -->
        <div class="form-card">
            <h3 style="font-family:var(--font-display);font-size:1.3rem;color:var(--bark);margin-bottom:1.5rem;">
                Envíanos un Mensaje
            </h3>

            <?php if ($mensaje): ?>
            <div class="alert alert-<?= $tipoMensaje ?>">
                <i class="fas fa-<?= $tipoMensaje === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
                <?= htmlspecialchars($mensaje) ?>
            </div>
            <?php endif; ?>

            <form id="contactForm" method="POST" action="contacto.php" novalidate>

                <div class="form-row">
                    <div class="form-group">
                        <label for="nombre">Nombre <span class="req">*</span></label>
                        <input type="text" id="nombre" name="nombre" class="form-control"
                               placeholder="Tu nombre completo"
                               value="<?= htmlspecialchars($nombre ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="correo">Correo Electrónico <span class="req">*</span></label>
                        <input type="email" id="correo" name="correo" class="form-control"
                               placeholder="tu@correo.com"
                               value="<?= htmlspecialchars($correo ?? '') ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="asunto">Asunto <span class="req">*</span></label>
                    <input type="text" id="asunto" name="asunto" class="form-control"
                           placeholder="¿En qué podemos ayudarte?"
                           value="<?= htmlspecialchars($asunto ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="comentario">Comentario / Mensaje <span class="req">*</span></label>
                    <textarea id="comentario" name="comentario" class="form-control"
                              placeholder="Escribe tu mensaje aquí..." required><?= htmlspecialchars($comentario ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Enviar Mensaje
                </button>

            </form>
        </div>

    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
