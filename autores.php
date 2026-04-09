<?php
$pageTitle  = 'Autores';
$activePage = 'autores';
$rootPath   = '';
require_once 'includes/conexion.php';
require_once 'includes/header.php';

$pdo = getConexion();

// Obtener todos los autores con PDO
$stmt = $pdo->query("
    SELECT a.id_autor, a.apellido, a.nombre, a.telefono, 
           a.direccion, a.ciudad, a.estado, a.pais, a.cod_postal,
           COUNT(ta.id_titulo) AS num_libros
    FROM autores a
    LEFT JOIN titulo_autor ta ON a.id_autor = ta.id_autor
    GROUP BY a.id_autor
    ORDER BY a.apellido ASC
");
$autores = $stmt->fetchAll();
$totalAutores = count($autores);
?>

<!-- PAGE HERO -->
<section class="page-hero">
    <div class="page-hero-content">
        <h1><i class="fas fa-user-pen"></i> Nuestros Autores</h1>
        <p>Conoce a los escritores detrás de cada obra de nuestra librería</p>
    </div>
</section>

<div class="section">
    <div class="section-header">
        <h2 class="section-title">Lista de <span>Autores</span></h2>
        <span class="section-count">
            <span id="visibleCount"><?= $totalAutores ?></span> de <?= $totalAutores ?> autores
        </span>
    </div>

    <!-- Buscador -->
    <div class="search-bar">
        <i class="fas fa-search"></i>
        <input type="text" id="searchInput" placeholder="Buscar por nombre, ciudad..." autocomplete="off">
    </div>

    <?php if ($totalAutores > 0): ?>
    <div class="authors-grid">
        <?php foreach ($autores as $autor): 
            $iniciales = strtoupper(
                substr(trim($autor['nombre']), 0, 1) . 
                substr(trim($autor['apellido']), 0, 1)
            );
            $nombreCompleto = trim($autor['nombre']) . ' ' . trim($autor['apellido']);
            $searchData = $nombreCompleto . ' ' . $autor['ciudad'] . ' ' . $autor['pais'];
        ?>
        <div class="author-card" data-searchable="<?= htmlspecialchars($searchData) ?>">
            <div class="author-avatar"><?= $iniciales ?></div>
            <div class="author-info">
                <div class="author-name"><?= htmlspecialchars($nombreCompleto) ?></div>
                <div class="author-detail">
                    <i class="fas fa-phone"></i> 
                    <?= htmlspecialchars($autor['telefono']) ?>
                </div>
                <div class="author-detail">
                    <i class="fas fa-map-marker-alt"></i> 
                    <?= htmlspecialchars($autor['ciudad'] . ', ' . $autor['estado'] . ' — ' . $autor['pais']) ?>
                </div>
                <div class="author-detail">
                    <i class="fas fa-home"></i> 
                    <?= htmlspecialchars($autor['direccion']) ?>
                </div>
                <?php if ($autor['num_libros'] > 0): ?>
                <div class="author-detail">
                    <i class="fas fa-book"></i>
                    <?= $autor['num_libros'] ?> <?= $autor['num_libros'] == 1 ? 'libro publicado' : 'libros publicados' ?>
                </div>
                <?php endif; ?>
                <span class="author-id"><?= htmlspecialchars($autor['id_autor']) ?></span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Estado vacío al filtrar -->
    <div id="emptyState" class="empty-state" style="display:none;">
        <i class="fas fa-search"></i>
        <h3>Sin resultados</h3>
        <p>No se encontraron autores con ese criterio de búsqueda.</p>
    </div>

    <?php else: ?>
    <div class="empty-state">
        <i class="fas fa-user-slash"></i>
        <h3>No hay autores registrados</h3>
        <p>Verifique que la base de datos esté correctamente importada.</p>
    </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
