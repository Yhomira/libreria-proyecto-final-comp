<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — ' : '' ?>LibroWorld</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= $rootPath ?? '' ?>css/estilos.css">
</head>
<body>

<header class="header">
    <div class="header-inner">
        <a href="<?= $rootPath ?? '' ?>index.php" class="logo">
            <span class="logo-icon"><i class="fas fa-book-open"></i></span>
            <span class="logo-text">Libro<strong>World</strong></span>
        </a>
        <button class="nav-toggle" id="navToggle" aria-label="Menú">
            <span></span><span></span><span></span>
        </button>
        <nav class="nav" id="mainNav">
            <a href="<?= $rootPath ?? '' ?>index.php" class="nav-link <?= ($activePage ?? '') === 'inicio' ? 'active' : '' ?>">
                <i class="fas fa-home"></i> Inicio
            </a>
            <a href="<?= $rootPath ?? '' ?>libros.php" class="nav-link <?= ($activePage ?? '') === 'libros' ? 'active' : '' ?>">
                <i class="fas fa-book"></i> Libros
            </a>
            <a href="<?= $rootPath ?? '' ?>autores.php" class="nav-link <?= ($activePage ?? '') === 'autores' ? 'active' : '' ?>">
                <i class="fas fa-user-pen"></i> Autores
            </a>
            <a href="<?= $rootPath ?? '' ?>contacto.php" class="nav-link <?= ($activePage ?? '') === 'contacto' ? 'active' : '' ?>">
                <i class="fas fa-envelope"></i> Contacto
            </a>
        </nav>
    </div>
</header>

<main class="main-content">
