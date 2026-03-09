# 📚 Sistema de Gestión de Biblioteca TECBA

## 📋 Descripción General

El Sistema de Gestión de Biblioteca TECBA es una aplicación web completa para la administración de bibliotecas, desarrollada en PHP con MySQL. El sistema permite gestionar libros, usuarios, sugerencias, solicitudes de subida de libros y favoritos, con diferentes niveles de acceso según el rol del usuario.

---

## 🏗️ Arquitectura del Sistema

### **Estructura de Directorios**
```
biblioteca_tecba/
├── 📁 api/                          # Endpoints de la API
│   ├── 📄 sugerencias.php          # Gestión de sugerencias
│   ├── 📄 solicitudes_libros.php   # Solicitudes de subida de libros
│   ├── 📄 libros.php               # Gestión de libros
│   ├── 📄 usuarios.php             # Gestión de usuarios
│   └── 📄 favoritos.php            # Sistema de favoritos
├── 📁 includes/                     # Componentes reutilizables
│   ├── 📄 database.php             # Conexión a la base de datos
│   ├── 📄 functions.php            # Funciones auxiliares
│   ├── 📄 header.php                # Cabecera del sitio
│   └── 📄 footer.php                # Pie del sitio
├── 📁 invitado/                     # Acceso para usuarios no registrados
├── 📁 images/                       # Imágenes y recursos estáticos
├── 📄 perfil.php                    # Perfil de usuario
├── 📄 dashboard.php                 # Panel principal
├── 📄 login.php                     # Inicio de sesión
├── 📄 registro.php                  # Registro de usuarios
├── 📄 gestion_sugerencias.php       # Gestión de sugerencias (Admin)
├── 📄 gestion_libros.php            # Gestión de libros (Admin)
├── 📄 gestion_usuarios.php          # Gestión de usuarios (Admin)
└── 📄 index.php                     # Página principal
```

---

## 👥 Roles y Permisos

### **🔐 Roles Disponibles**

| Rol | Permisos | Acceso Principal |
|-----|-----------|------------------|
| **Super Admin** | Acceso total a todas las funciones | `dashboard.php`, gestión completa |
| **Admin** | Gestión de libros y usuarios básicos | `dashboard.php`, gestión limitada |
| **Empleado** | Acceso a funciones básicas | `dashboard.php`, acceso limitado |
| **Usuario** | Acceso a catálogo y perfil | `perfil.php`, favoritos, sugerencias |
| **Invitado** | Solo vista del catálogo | `invitado.php` |

### **🔒 Sistema de Permisos**

- **Control de sesión**: Validación mediante `$_SESSION['usuario_id']`
- **Verificación de rol**: `$_SESSION['rol']` en cada página protegida
- **Redirección automática**: Usuarios no autorizados son redirigidos
- **Sanitización**: Todos los datos de entrada son sanitizados con `sanitize()`

---

## 📊 Base de Datos

### **🗄️ Tablas Principales**

#### **1. `usuarios`**
```sql
- id (INT, AUTO_INCREMENT, PRIMARY KEY)
- nombre (VARCHAR(100))
- email (VARCHAR(100), UNIQUE)
- password (VARCHAR(255))
- rol (ENUM('Super Admin', 'Admin', 'Empleado', 'Usuario'))
- fecha_registro (TIMESTAMP)
- estado (ENUM('activo', 'inactivo'))
```

#### **2. `libros`**
```sql
- id (INT, AUTO_INCREMENT, PRIMARY KEY)
- titulo (VARCHAR(255))
- autor (VARCHAR(255))
- isbn (VARCHAR(20))
- categoria_id (INT)
- descripcion (TEXT)
- portada (VARCHAR(255))
- estado (ENUM('disponible', 'prestado', 'mantenimiento'))
- fecha_registro (TIMESTAMP)
```

#### **3. `sugerencias`**
```sql
- id (INT, AUTO_INCREMENT, PRIMARY KEY)
- usuario_id (INT, FK usuarios)
- comentario (TEXT)
- estado (ENUM('pendiente', 'aprobada', 'rechazada', 'completada'))
- fecha (TIMESTAMP)
```

#### **4. `sugerencias_respuestas`**
```sql
- id (INT, AUTO_INCREMENT, PRIMARY KEY)
- sugerencia_id (INT, FK sugerencias)
- admin_id (INT, FK usuarios)
- respuesta (TEXT)
- fecha_respuesta (TIMESTAMP)
```

#### **5. `solicitudes_libros`**
```sql
- id (INT, AUTO_INCREMENT, PRIMARY KEY)
- codigo_solicitud (VARCHAR(20))
- usuario_id (INT, FK usuarios)
- libro_id (INT, FK libros, NULL)
- titulo_solicitado (VARCHAR(255))
- descripcion (TEXT)
- tipo_solicitud (ENUM('sugerencia_compra', 'donacion', 'digitalizacion', 'otro'))
- estado (ENUM('pendiente', 'aprobada', 'rechazada', 'completada'))
- fecha_solicitud (TIMESTAMP)
- fecha_respuesta (TIMESTAMP, NULL)
- observaciones (TEXT, NULL)
```

#### **6. `favoritos`**
```sql
- id (INT, AUTO_INCREMENT, PRIMARY KEY)
- usuario_id (INT, FK usuarios)
- libro_id (INT, FK libros)
- fecha_agregado (TIMESTAMP)
```

---

## 🔧 Funcionalidades Principales

### **📚 Gestión de Libros**

#### **Para Administradores:**
- ✅ **Agregar libros**: Formulario completo con validación
- ✅ **Editar libros**: Modificación de todos los campos
- ✅ **Eliminar libros**: Eliminación con confirmación
- ✅ **Gestión de categorías**: CRUD completo
- ✅ **Control de estados**: Disponible/Prestado/Mantenimiento

#### **Para Usuarios:**
- ✅ **Búsqueda de libros**: Por título, autor, ISBN, categoría
- ✅ **Filtrado avanzado**: Por categoría y estado
- ✅ **Vista detallada**: Información completa del libro
- ✅ **Sistema de favoritos**: Agregar/eliminar favoritos

### **💬 Sistema de Sugerencias**

#### **Flujo Completo:**
1. **Usuario envía sugerencia**: Formulario en `perfil.php`
2. **Código de seguimiento**: SG-2024-0001 automático
3. **Admin revisa**: Panel `gestion_sugerencias.php`
4. **Admin responde**: Con observaciones y cambio de estado
5. **Usuario ve respuesta**: En su perfil con detalles completos

#### **Estados de Sugerencias:**
- 🟡 **Pendiente**: Esperando revisión del admin
- ✅ **Aprobada**: Sugerencia aceptada
- ❌ **Rechazada**: Sugerencia no aceptada
- 📋 **Completada**: Sugerencia implementada

### **📤 Sistema de Solicitudes de Subida**

#### **Tipos de Solicitudes:**
- 💡 **Sugerencia de Compra**: Pedir que se compre un libro
- 🎁 **Donación**: Ofrecer donar un libro
- 🖥️ **Digitalización**: Solicitar digitalización de material
- 📋 **Otro**: Otro tipo de solicitud

#### **Flujo Completo:**
1. **Usuario solicita**: Formulario en `perfil.php`
2. **Código único**: SUL-2024-0001 automático
3. **Admin gestiona**: Panel unificado `gestion_sugerencias.php`
4. **Admin responde**: Cambio de estado + observaciones
5. **Usuario ve respuesta**: En su perfil

#### **Estados de Solicitudes:**
- ⏳ **Pendiente**: Esperando evaluación
- ✅ **Aprobada**: Solicitud aceptada
- ❌ **Rechazada**: Solicitud denegada
- 📋 **Completada**: Solicitud procesada

### **👤 Perfil de Usuario**

#### **Funcionalidades:**
- ✅ **Información personal**: Nombre, email, rol
- ✅ **Cambiar contraseña**: Formulario seguro
- ✅ **Mis sugerencias**: Lista con estados y respuestas
- ✅ **Mis solicitudes**: Lista de subidas solicitadas
- ✅ **Mis favoritos**: Gestión de libros favoritos
- ✅ **Tabs organizados**: Separación clara de funcionalidades

### **🎨 Panel de Administración Unificado**

#### **Características:**
- 📊 **Estadísticas combinadas**: Sugerencias + Solicitudes
- 📑 **Tabs de navegación**: Separación por tipo
- 🔍 **Búsqueda y filtrado**: Herramientas de gestión
- 📱 **Diseño responsivo**: Funciona en todos los dispositivos

---

## 🌐 API Endpoints

### **📡 API de Sugerencias (`api/sugerencias.php`)**

| Endpoint | Método | Descripción | Permisos |
|----------|---------|-------------|-----------|
| `?action=enviar` | POST | Crear nueva sugerencia | Usuarios logueados |
| `?action=listar` | GET | Obtener sugerencias del usuario | Usuarios logueados |
| `?action=detalle&id=X` | GET | Ver detalles de sugerencia | Usuarios logueados (limitado) |
| `?action=listar_admin` | GET | Todas las sugerencias | Solo Super Admin |
| `?action=actualizar_estado` | POST | Cambiar estado + respuesta | Solo Super Admin |

### **📡 API de Solicitudes (`api/solicitudes_libros.php`)**

| Endpoint | Método | Descripción | Permisos |
|----------|---------|-------------|-----------|
| `?action=enviar` | POST | Crear nueva solicitud de subida | Usuarios logueados |
| `?action=listar` | GET | Solicitudes del usuario | Usuarios logueados |
| `?action=detalle&id=X` | GET | Detalles de solicitud | Usuarios logueados (limitado) |
| `?action=listar_admin` | GET | Todas las solicitudes | Solo Super Admin |
| `?action=actualizar_estado` | POST | Cambiar estado + observaciones | Solo Super Admin |

---

## 🎨 Diseño y Experiencia de Usuario

### **🎯 Características de Diseño**

#### **Identidad Visual TECBA:**
- 🟠 **Gradiente naranja**: Para sugerencias y elementos principales
- 🟢 **Gradiente verde**: Para solicitudes de libros
- 🌟 **Glassmorphism**: Fondos con blur y transparencia
- 🎭 **Consistencia**: Colores y fuentes uniformes

#### **Componentes UI:**
- 📱 **Bootstrap 5**: Framework CSS responsivo
- 🎨 **Font Awesome**: Iconos consistentes
- 📊 **Cards modernas**: Diseño basado en tarjetas
- 🔔 **Notificaciones**: Sistema de alertas elegante

#### **Interacciones:**
- ⚡ **AJAX**: Comunicación asíncrona
- 🔄 **Loading states**: Indicadores de carga
- ✨ **Animaciones suaves**: Transiciones CSS
- 📱 **Responsive design**: Adaptable a todos los dispositivos

---

## 🔐 Seguridad

### **🛡️ Medidas de Seguridad Implementadas**

#### **Validación de Entrada:**
- ✅ **Sanitización**: Función `sanitize()` para todos los inputs
- ✅ **Validación de tipos**: Verificación de datos numéricos y fechas
- ✅ **Escapar HTML**: Prevención de XSS
- ✅ **SQL Prepared Statements**: Prevención de inyección SQL

#### **Control de Acceso:**
- ✅ **Sesiones seguras**: Validación en cada página
- ✅ **Roles y permisos**: Verificación por rol
- ✅ **Redirección automática**: Usuarios no autorizados
- ✅ **Tiempo de sesión**: Configurable

#### **Protección de Datos:**
- ✅ **Passwords hasheados**: Almacenamiento seguro
- ✅ **Validación de email**: Formato y unicidad
- ✅ **Limite de intentos**: Prevención de ataques de fuerza bruta
- ✅ **Logs de actividad**: Registro de acciones importantes

---

## 🚀 Instalación y Configuración

### **📋 Requisitos del Sistema**

#### **Servidor:**
- ✅ **PHP 7.4+** o superior
- ✅ **MySQL 5.7+** o superior
- ✅ **Apache** o **Nginx**
- ✅ **Mod_rewrite**: Para URLs amigables

#### **Extensiones PHP:**
- ✅ **PDO**: Para conexión a base de datos
- ✅ **PDO_MYSQL**: Driver específico de MySQL
- ✅ **mbstring**: Para manejo de strings multibyte
- ✅ **json**: Para comunicación API

### **🔧 Configuración Inicial**

#### **1. Base de Datos:**
```sql
-- Crear base de datos
CREATE DATABASE biblioteca_tecba;

-- Importar estructura (se incluye en archivo SQL)
-- Importar datos iniciales (usuarios, categorías, etc.)
```

#### **2. Configuración de Archivos:**
```php
// includes/database.php
define('DB_HOST', 'localhost');
define('DB_NAME', 'biblioteca_tecba');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_password');
```

#### **3. Permisos de Archivos:**
```bash
# Asegurar permisos correctos
chmod 755 -R /ruta/a/biblioteca_tecba/
chown www-data:www-data -R /ruta/a/biblioteca_tecba/
```

---

## 📚 Guía de Uso

### **👤 Para Usuarios Normales**

#### **Registro e Inicio:**
1. **Registrarse**: `registro.php` → Formulario completo
2. **Iniciar sesión**: `login.php` → Email + contraseña
3. **Acceso al perfil**: `perfil.php` → Funcionalidades personales

#### **Funcionalidades Principales:**
- 📖 **Buscar libros**: Barra de búsqueda principal
- ⭐ **Favoritos**: Agregar/libros favoritos
- 💬 **Enviar sugerencias**: Formulario en perfil
- 📤 **Solicitar subida**: Formulario en perfil
- 👁️ **Ver respuestas**: En tabs del perfil

### **👨‍💼 Para Administradores**

#### **Panel de Control:**
1. **Iniciar sesión** como Super Admin
2. **Acceder a dashboard**: `dashboard.php`
3. **Navegar a gestión**: Menú lateral o enlaces directos

#### **Gestión Disponible:**
- 📚 **Libros**: `gestion_libros.php` → CRUD completo
- 👥 **Usuarios**: `gestion_usuarios.php` → Gestión de usuarios
- 💬 **Sugerencias**: `gestion_sugerencias.php` → Panel unificado
- 📊 **Estadísticas**: Dashboard con métricas en tiempo real

---

## 🔧 Mantenimiento

### **📅 Tareas de Mantenimiento**

#### **Diarias:**
- ✅ **Revisión de logs**: Verificar errores o actividad sospechosa
- ✅ **Backup automático**: Configurar backup de base de datos
- ✅ **Monitoreo**: Revisar rendimiento del sistema

#### **Semanales:**
- ✅ **Actualización de contenido**: Nuevos libros, categorías
- ✅ **Revisión de sugerencias**: Procesar solicitudes pendientes
- ✅ **Limpieza de datos**: Eliminar sesiones expiradas

#### **Mensuales:**
- ✅ **Actualización de seguridad**: Aplicar patches
- ✅ **Optimización de BD**: Analizar y optimizar consultas
- ✅ **Revisión de permisos**: Auditoría de accesos

---

## 🐛 Solución de Problemas Comunes

### **⚠️ Problemas Frecuentes**

#### **1. Error de Conexión a BD:**
```php
// Verificar includes/database.php
// Comprobar credenciales de MySQL
// Verificar que el servicio MySQL esté activo
```

#### **2. Sesión Expirada:**
```php
// Verificar configuración de session.gc_maxlifetime
// Revisar timezone en php.ini
// Comprobar cookies del navegador
```

#### **3. Modales No Funcionan:**
```php
// Verificar que Bootstrap 5 esté cargado
// Comprobar z-index en CSS
// Revisar JavaScript en consola del navegador
```

#### **4. Imágenes No Cargan:**
```php
// Verificar permisos de carpeta images/
// Comprobar rutas en archivos .htaccess
// Revisar configuración de Apache
```

---

## 📞 Soporte y Contacto

### **🆘 Canales de Soporte**

#### **Soporte Técnico:**
- 📧 **Email**: soporte@tecba.edu
- 📱 **Teléfono**: +591-XXXX-XXXX
- 💬 **Chat**: Disponible en el panel de administración

#### **Documentación:**
- 📖 **Manual completo**: `DOCUMENTACION_SISTEMA.md`
- 🎥 **Video tutoriales**: Canal de YouTube TECBA
- 📚 **Base de conocimientos**: Wiki interna

---

## 📈 Roadmap Futuro

### **🚀 Próximas Versiones**

#### **Versión 2.0 (Planeada):**
- 📱 **App móvil nativa**: iOS y Android
- 🔔 **Notificaciones push**: En tiempo real
- 📊 **Analytics avanzado**: Estadísticas detalladas
- 🤖 **Chatbot IA**: Asistente virtual

#### **Versión 2.1:**
- 📚 **Sistema de préstamos**: Gestión completa
- 📧 **Notificaciones por email**: Automáticas
- 🎓 **Integración LMS**: Con plataformas educativas
- 🔄 **Sincronización**: Con otras bibliotecas

#### **Versión 3.0:**
- 🌐 **Multi-idioma**: Español, inglés, portugués
- 💳 **Pagos online**: Integración con pasarelas
- 📦 **Inventario avanzado**: Control de stock
- 🤝 **API REST**: Para integraciones externas

---

## 📝 Notas Finales

### **🎯 Objetivos del Sistema**

El Sistema de Gestión de Biblioteca TECBA fue diseñado con los siguientes objetivos:

1. **📚 Modernización**: Digitalizar la gestión bibliotecaria
2. **👥 Accesibilidad**: Facilitar el acceso a recursos
3. **🤝 Colaboración**: Fomentar participación de usuarios
4. **⚡ Eficiencia**: Optimizar procesos administrativos
5. **📈 Escalabilidad**: Crecimiento sostenible del sistema

### **🏆 Logros Alcanzados**

- ✅ **Sistema completo**: Funcionalidades principales implementadas
- ✅ **Diseño moderno**: UI/UX actualizada y responsiva
- ✅ **Seguridad robusta**: Múltiples capas de protección
- ✅ **API funcional**: Endpoints para integraciones futuras
- ✅ **Documentación completa**: Guías y manuales detallados

---

## 📄 Licencia

Este sistema es propiedad de **TECBA (Técnica de Bachillerato Comercial Agropecuario)** y está protegido por derechos de autor. El uso no autorizado está prohibido.

**© 2024 TECBA - Todos los derechos reservados**

---

*Última actualización: 8 de marzo de 2026*
*Versión: 1.0.0*
*Documentación completada por: Sistema de IA*
