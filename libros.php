<?php
$pageTitle  = 'Libros';
$activePage = 'libros';
$rootPath   = '';
require_once 'includes/conexion.php';
require_once 'includes/header.php';

$pdo = getConexion();

// Obtener todos los libros con PDO
$stmt = $pdo->query("
    SELECT t.id_titulo, t.titulo, t.tipo, t.precio, t.avance, t.total_ventas, 
           t.notas, t.fecha_pub, t.contrato,
           p.nombre_pub AS publicadora
    FROM titulos t
    LEFT JOIN publicadores p ON t.id_pub = p.id_pub
    ORDER BY t.titulo ASC
");
$libros = $stmt->fetchAll();
$totalLibros = count($libros);
?>

<!-- PAGE HERO -->
<section class="page-hero">
    <div class="page-hero-content">
        <h1><i class="fas fa-book"></i> Catálogo de Libros</h1>
        <p>Explora nuestra colección completa de títulos disponibles</p>
    </div>
</section>

<div class="section">
    <div class="section-header">
        <h2 class="section-title">Todos los <span>Libros</span></h2>
        <span class="section-count">
            <span id="visibleCount"><?= $totalLibros ?></span> de <?= $totalLibros ?> títulos
        </span>
    </div>

    <!-- Buscador -->
    <div class="search-bar">
        <i class="fas fa-search"></i>
        <input type="text" id="searchInput" placeholder="Buscar por título, tipo..." autocomplete="off">
    </div>

    <!-- Grid de libros -->
    <?php if ($totalLibros > 0): ?>
    <div class="books-grid">
        <?php foreach ($libros as $libro): 
            $searchData = $libro['titulo'] . ' ' . $libro['tipo'] . ' ' . $libro['id_titulo'];
        ?>
        <div class="book-card" data-searchable="<?= htmlspecialchars($searchData) ?>">
            <div class="book-cover">
                <i class="fas fa-book"></i>
                <span class="book-tipo"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $libro['tipo']))) ?></span>
            </div>
            <div class="book-body">
                <div class="book-title"><?= htmlspecialchars($libro['titulo']) ?></div>
                <div class="book-meta">
                    <span><i class="fas fa-barcode"></i> <?= htmlspecialchars($libro['id_titulo']) ?></span>
                    <?php if ($libro['publicadora']): ?>
                    <span><i class="fas fa-building"></i> <?= htmlspecialchars($libro['publicadora']) ?></span>
                    <?php endif; ?>
                    <span><i class="fas fa-calendar"></i> <?= date('d/m/Y', strtotime($libro['fecha_pub'])) ?></span>
                    <?php if ($libro['total_ventas']): ?>
                    <span><i class="fas fa-chart-bar"></i> <?= number_format($libro['total_ventas']) ?> ventas</span>
                    <?php endif; ?>
                    <?php if ($libro['contrato'] == '1'): ?>
                    <span><i class="fas fa-check-circle" style="color:var(--sage)"></i> Contrato activo</span>
                    <?php endif; ?>
                </div>

                <?php if (!empty($libro['notas'])): ?>
                <div class="book-notes"><?= htmlspecialchars($libro['notas']) ?></div>
                <?php endif; ?>

                <?php if ($libro['precio']): ?>
                <div class="book-price">$<?= number_format($libro['precio'], 2) ?></div>
                <?php else: ?>
                <div class="book-price" style="color:#aaa; font-size:0.85rem;">Precio no disponible</div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Estado vacío al filtrar -->
    <div id="emptyState" class="empty-state" style="display:none;">
        <i class="fas fa-search"></i>
        <h3>Sin resultados</h3>
        <p>No se encontraron libros con ese criterio de búsqueda.</p>
    </div>

    <?php else: ?>
    <div class="empty-state">
        <i class="fas fa-book-open"></i>
        <h3>No hay libros registrados</h3>
        <p>Verifique que la base de datos esté correctamente importada.</p>
    </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
