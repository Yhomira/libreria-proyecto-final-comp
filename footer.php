</main>

<footer class="footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <span class="logo-icon"><i class="fas fa-book-open"></i></span>
            <span class="logo-text">Libro<strong>World</strong></span>
            <p>Tu librería digital de confianza</p>
        </div>
        <div class="footer-links">
            <h4>Explorar</h4>
            <a href="index.php">Inicio</a>
            <a href="libros.php">Libros</a>
            <a href="autores.php">Autores</a>
            <a href="contacto.php">Contacto</a>
        </div>
        <div class="footer-info">
            <h4>Información</h4>
            <p><i class="fas fa-map-marker-alt"></i> Santo Domingo, RD</p>
            <p><i class="fas fa-envelope"></i> info@libroworld.com</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> LibroWorld — Todos los derechos reservados</p>
    </div>
</footer>

<script src="<?= $rootPath ?? '' ?>js/main.js"></script>
</body>
</html>
