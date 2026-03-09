# Biblioteca TECBA - Sistema Web PHP

Sistema de biblioteca digital desarrollado en PHP, HTML, CSS y JavaScript para la gestión y consulta de recursos académicos.

## 📋 Características

- **Catálogo Digital**: Navegación intuitiva por categorías temáticas
- **Búsqueda Avanzada**: Búsqueda por título, autor y descripción
- **Diseño Responsivo**: Compatible con dispositivos móviles y desktop
- **Acceso Directo**: Enlaces directos a recursos en Google Drive
- **Interfaz Moderna**: Bootstrap 5 con CSS personalizado
- **API REST**: Endpoints para gestión de libros y categorías

## 🗂️ Estructura del Proyecto

```
biblioteca_tecba/
├── config/
│   └── database.php          # Configuración de conexión a MySQL
├── includes/
│   ├── header.php           # Cabecera común del sitio
│   ├── footer.php           # Pie de página común del sitio
│   └── functions.php        # Funciones reutilizables
├── css/
│   └── style.css            # Estilos personalizados
├── js/
│   └── main.js              # JavaScript principal
├── assets/
│   └── images/              # Imágenes y recursos visuales
├── api/
│   ├── libros.php           # API para gestión de libros
│   ├── categorias.php       # API para gestión de categorías
│   └── buscar.php           # API para búsqueda
├── admin/                   # Panel de administración (futuro)
├── index.php                # Página principal
├── categoria.php            # Vista por categoría
├── libro.php                # Detalle de libro
├── categorias.php           # Listado de categorías
└── buscar.php               # Página de búsqueda
```

## 🛠️ Requisitos Técnicos

### Servidor
- PHP 8.0 o superior
- MySQL 5.7 o superior / MariaDB 10.2+
- Servidor web (Apache, Nginx)

### Extensiones PHP
- PDO
- PDO_MySQL
- JSON
- mbstring

## 📦 Instalación

### 1. Configuración de la Base de Datos

```sql
-- Crear base de datos
CREATE DATABASE biblioteca_tecba;

-- Usar la base de datos
USE biblioteca_tecba;

-- Importar el archivo SQL
-- (Importar desde el respaldo existente)
```

### 2. Configuración del Archivo de Conexión

Editar `config/database.php`:

```php
private $host = 'localhost';
private $db_name = 'biblioteca_tecba';
private $username = 'tu_usuario';
private $password = 'tu_contraseña';
```

### 3. Permisos de Carpetas

Asegurar que las siguientes carpetas tengan permisos de escritura:

```bash
chmod 755 assets/images/
```

## 🗄️ Estructura de la Base de Datos

### Tabla `libros`
- `id` (INT, PRIMARY KEY)
- `titulo` (VARCHAR)
- `autor` (VARCHAR)
- `anio` (INT)
- `descripcion` (TEXT)
- `link` (VARCHAR)
- `portada` (VARCHAR)

### Tabla `categorias`
- `id` (INT, PRIMARY KEY)
- `nombre` (VARCHAR)

### Tabla `libro_categorias` (relación)
- `libro_id` (INT)
- `categoria_id` (INT)

## 🚀 Despliegue

### En Hosting Compartido

1. Subir todos los archivos al directorio `public_html`
2. Configurar la base de datos en el panel del hosting
3. Actualizar credenciales en `config/database.php`
4. Verificar que las extensiones PHP estén activas

### En XAMPP (Desarrollo Local)

1. Colocar la carpeta en `htdocs`
2. Crear la base de datos en phpMyAdmin
3. Importar los datos existentes
4. Acceder via `http://localhost/biblioteca_tecba`

## 📚 Uso de la API

### Obtener todos los libros
```
GET /api/libros.php?action=index
```

### Obtener libro específico
```
GET /api/libros.php?action=show&id=1
```

### Buscar libros
```
GET /api/buscar.php?q=termino_de_busqueda
```

### Obtener categorías
```
GET /api/categorias.php?action=index
```

## 🎨 Personalización

### Colores y Estilos
Los colores principales se definen en `css/style.css` en la sección `:root`.

### Iconos de Categorías
Los iconos se asignan automáticamente en `api/categorias.php` según el nombre de la categoría.

## 🔧 Configuración Adicional

### Optimización de Imágenes
Las imágenes de portada se almacenan en `assets/images/`. Se recomienda:
- Formato: WebP o JPG
- Tamaño máximo: 800x1200px
- Compresión: 80%

### Caché
El sistema utiliza caché del navegador para recursos estáticos.

## 🛡️ Seguridad

- Validación de entrada de datos
- Consultas preparadas PDO
- Sanitización de datos
- Protección XSS

## 📈 Mejoras Futuras

- [ ] Panel de administración completo
- [ ] Sistema de usuarios y roles
- [ ] Comentarios y valoraciones
- [ ] Sistema de favoritos
- [ ] Estadísticas de uso
- [ ] API de descargas

## 🤝 Contribución

1. Fork del proyecto
2. Crear rama de características
3. Commit de cambios
4. Push a la rama
5. Pull Request

## 📄 Licencia

Este proyecto está bajo licencia MIT.

## 📞 Soporte

Para soporte técnico, contactar al equipo de desarrollo de TECBA.

---

**Desarrollado para la comunidad TECBA** 📚
