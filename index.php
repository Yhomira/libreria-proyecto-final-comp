<?php
$pageTitle  = 'Inicio';
$activePage = 'inicio';
$rootPath   = '';
require_once 'includes/conexion.php';
require_once 'includes/header.php';

$pdo = getConexion();

// Contadores para las estadísticas
$totalLibros  = $pdo->query("SELECT COUNT(*) FROM titulos")->fetchColumn();
$totalAutores = $pdo->query("SELECT COUNT(*) FROM autores")->fetchColumn();

// Últimos 4 libros
$stmtLibros = $pdo->query("SELECT id_titulo, titulo, tipo, precio, fecha_pub FROM titulos ORDER BY fecha_pub DESC LIMIT 4");
$librosRecientes = $stmtLibros->fetchAll();

// Últimos 4 autores
$stmtAutores = $pdo->query("SELECT id_autor, apellido, nombre, ciudad, pais FROM autores ORDER BY apellido LIMIT 4");
$autoresDestacados = $stmtAutores->fetchAll();
?>

<!-- HERO -->
<section class="hero">
    <div class="hero-content animate-in">
        <span class="hero-eyebrow">Bienvenido a nuestra librería digital</span>
        <h1>Descubre tu próxima <em>gran lectura</em></h1>
        <p>Explora nuestra colección de libros y conoce a los autores que los hacen posibles.</p>
        <div class="hero-stats">
            <div class="stat">
                <span class="stat-num"><?= $totalLibros ?></span>
                <span class="stat-label">Títulos</span>
            </div>
            <div class="stat">
                <span class="stat-num"><?= $totalAutores ?></span>
                <span class="stat-label">Autores</span>
            </div>
            <div class="stat">
                <span class="stat-num">∞</span>
                <span class="stat-label">Conocimiento</span>
            </div>
        </div>
    </div>
</section>

<!-- LIBROS RECIENTES -->
<div class="section">
    <div class="section-header">
        <h2 class="section-title">Libros <span>Recientes</span></h2>
        <a href="libros.php" class="btn btn-primary"><i class="fas fa-arrow-right"></i> Ver todos</a>
    </div>

    <div class="books-grid">
        <?php foreach ($librosRecientes as $libro): ?>
        <div class="book-card">
            <div class="book-cover">
                <i class="fas fa-book"></i>
                <span class="book-tipo"><?= htmlspecialchars(ucfirst($libro['tipo'])) ?></span>
            </div>
            <div class="book-body">
                <div class="book-title"><?= htmlspecialchars($libro['titulo']) ?></div>
                <div class="book-meta">
                    <span><i class="fas fa-calendar"></i> <?= date('Y', strtotime($libro['fecha_pub'])) ?></span>
                    <span><i class="fas fa-tag"></i> <?= htmlspecialchars($libro['id_titulo']) ?></span>
                </div>
                <?php if ($libro['precio']): ?>
                <div class="book-price">$<?= number_format($libro['precio'], 2) ?></div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- AUTORES DESTACADOS -->
<div style="background: var(--paper); padding: 1px 0;">
<div class="section">
    <div class="section-header">
        <h2 class="section-title">Autores <span>Destacados</span></h2>
        <a href="autores.php" class="btn btn-primary"><i class="fas fa-arrow-right"></i> Ver todos</a>
    </div>
    <div class="authors-grid">
        <?php foreach ($autoresDestacados as $autor): 
            $iniciales = strtoupper(substr($autor['nombre'], 0, 1) . substr($autor['apellido'], 0, 1));
        ?>
        <div class="author-card">
            <div class="author-avatar"><?= $iniciales ?></div>
            <div class="author-info">
                <div class="author-name"><?= htmlspecialchars($autor['nombre'] . ' ' . $autor['apellido']) ?></div>
                <div class="author-detail"><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($autor['ciudad'] . ', ' . $autor['pais']) ?></div>
                <span class="author-id"><?= htmlspecialchars($autor['id_autor']) ?></span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
</div>

<?php require_once 'includes/footer.php'; ?>
