// =========================================
//  LibroWorld — JavaScript Principal
// =========================================

document.addEventListener('DOMContentLoaded', () => {

    // ---- Menú hamburguesa ----
    const toggle = document.getElementById('navToggle');
    const nav    = document.getElementById('mainNav');

    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', nav.classList.contains('open'));
        });
        // Cerrar al hacer click fuera
        document.addEventListener('click', (e) => {
            if (!toggle.contains(e.target) && !nav.contains(e.target)) {
                nav.classList.remove('open');
            }
        });
    }

    // ---- Filtro/búsqueda de libros ----
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', () => {
            const query = searchInput.value.toLowerCase().trim();
            const cards = document.querySelectorAll('[data-searchable]');
            let visible = 0;
            cards.forEach(card => {
                const text = card.getAttribute('data-searchable').toLowerCase();
                const match = text.includes(query);
                card.style.display = match ? '' : 'none';
                if (match) visible++;
            });

            const counter = document.getElementById('visibleCount');
            if (counter) counter.textContent = visible;

            const empty = document.getElementById('emptyState');
            if (empty) empty.style.display = visible === 0 ? '' : 'none';
        });
    }

    // ---- Animaciones on scroll (IntersectionObserver) ----
    const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -40px 0px' };
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.book-card, .author-card').forEach((el, i) => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = `opacity 0.4s ease ${i * 0.05}s, transform 0.4s ease ${i * 0.05}s`;
        observer.observe(el);
    });

    // ---- Validación del formulario de contacto ----
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            let valid = true;
            const required = contactForm.querySelectorAll('[required]');
            required.forEach(field => {
                field.style.borderColor = '';
                if (!field.value.trim()) {
                    field.style.borderColor = '#e74c3c';
                    valid = false;
                }
            });

            // Validar email
            const emailField = contactForm.querySelector('input[type="email"]');
            if (emailField && emailField.value.trim()) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(emailField.value.trim())) {
                    emailField.style.borderColor = '#e74c3c';
                    valid = false;
                }
            }

            if (!valid) {
                e.preventDefault();
                const alert = document.createElement('div');
                alert.className = 'alert alert-error animate-in';
                alert.innerHTML = '<i class="fas fa-exclamation-circle"></i> Por favor complete todos los campos requeridos correctamente.';
                const existing = contactForm.querySelector('.alert');
                if (existing) existing.remove();
                contactForm.insertBefore(alert, contactForm.firstChild);
                setTimeout(() => alert.remove(), 4000);
            }
        });

        // Limpiar estilo de error al escribir
        contactForm.querySelectorAll('.form-control').forEach(field => {
            field.addEventListener('input', () => {
                field.style.borderColor = '';
            });
        });
    }

    // ---- Auto-hide alerts ----
    const successAlert = document.querySelector('.alert-success');
    if (successAlert) {
        setTimeout(() => {
            successAlert.style.transition = 'opacity 0.5s';
            successAlert.style.opacity = '0';
            setTimeout(() => successAlert.remove(), 500);
        }, 4000);
    }
});
