# 📚 LibroWorld — Proyecto Final Programación Web

Portal web de librería desarrollado con HTML, CSS, JavaScript, PHP y MySQL.

---

## Estructura del Proyecto

```
libreria/
├── index.php              → Página de inicio (hero + estadísticas + últimos libros y autores)
├── libros.php             → Listado completo de libros (con buscador)
├── autores.php            → Listado completo de autores (con buscador)
├── contacto.php           → Formulario de contacto + almacenamiento en BD
├── contacto_tabla.sql     → SQL de la tabla contacto (referencia)
├── includes/
│   ├── conexion.php       → Conexión PDO a la base de datos
│   ├── header.php         → Plantilla de cabecera / navegación
│   └── footer.php         → Plantilla de pie de página
├── css/
│   └── estilos.css        → Estilos personalizados
└── js/
    └── main.js            → JavaScript (menú, buscador, animaciones, validación)
```

---

## Requisitos

- PHP 7.4 o superior
- MySQL 5.6 o superior
- Extensión PDO habilitada (habilitada por defecto en PHP moderno)
- Servidor web: Apache (XAMPP/WAMP/Laragon) o Nginx

---

## Instalación Local (XAMPP)

1. **Importar la base de datos**
   - Abrir phpMyAdmin → `http://localhost/phpmyadmin`
   - Crear base de datos llamada `dblibreria`
   - Importar el archivo `Base_Datos_Libreria.sql`

2. **Configurar la conexión**
   - Abrir `includes/conexion.php`
   - Ajustar `DB_USER` y `DB_PASS` según tu configuración local:
     ```php
     define('DB_USER', 'root');  // tu usuario MySQL
     define('DB_PASS', '');      // tu contraseña MySQL
     ```

3. **Copiar archivos al servidor**
   - Colocar la carpeta `libreria/` dentro de `htdocs/` (XAMPP)
   - Acceder en: `http://localhost/libreria/`

4. **Tabla de contacto**
   - Se crea automáticamente al visitar `contacto.php`
   - O bien ejecutar manualmente `contacto_tabla.sql` en phpMyAdmin

---

## Tecnologías Utilizadas

| Tecnología | Uso |
|------------|-----|
| HTML5      | Estructura de páginas |
| CSS3       | Estilos personalizados, animaciones, diseño responsivo |
| JavaScript | Buscador dinámico, validación de formulario, menú móvil |
| PHP 8+     | Backend, plantillas, procesamiento de formularios |
| MySQL      | Base de datos de libros, autores y contactos |
| PDO        | Conexión y consultas seguras a la base de datos |

---

## Funcionalidades

- ✅ Listado de todos los libros con información completa
- ✅ Listado de todos los autores
- ✅ Formulario de contacto que guarda en base de datos
- ✅ Buscador en tiempo real (cliente) para libros y autores
- ✅ Diseño responsivo (móvil, tablet, escritorio)
- ✅ Todas las conexiones y consultas con PDO
- ✅ Uso de `foreach`, `count()`, `sizeof()`, GET y POST
- ✅ Portal completamente en español

---

## Autor

**Daniel Parra** — ITLA — Programación Web
