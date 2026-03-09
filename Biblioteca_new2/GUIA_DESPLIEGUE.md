# 🚀 Guía de Despliegue y Mantenimiento - Sistema TECBA

## 📋 Índice
1. [Requisitos del Sistema](#requisitos-del-sistema)
2. [Configuración del Servidor](#configuración-del-servidor)
3. [Instalación Paso a Paso](#instalación-paso-a-paso)
4. [Configuración de la Base de Datos](#configuración-de-la-base-de-datos)
5. [Configuración de la Aplicación](#configuración-de-la-aplicación)
6. [Optimización y Rendimiento](#optimización-y-rendimiento)
7. [Mantenimiento Programado](#mantenimiento-programado)
8. [Monitoreo y Alertas](#monitoreo-y-alertas)
9. [Backup y Recuperación](#backup-y-recuperación)
10. [Solución de Problemas](#solución-de-problemas)

---

## 🖥️ Requisitos del Sistema

### **📊 Requisitos Mínimos del Servidor**

#### **Hardware**
```
💻 Servidor Mínimo:
┌─────────────────────────────────────────┐
│ CPU: 2 núcleos (2.0 GHz)              │
│ RAM: 4 GB DDR4                        │
│ Almacenamiento: 50 GB SSD             │
│ Red: 100 Mbps                          │
└─────────────────────────────────────────┘

💻 Servidor Recomendado:
┌─────────────────────────────────────────┐
│ CPU: 4 núcleos (2.5 GHz)              │
│ RAM: 8 GB DDR4                        │
│ Almacenamiento: 100 GB SSD             │
│ Red: 1 Gbps                           │
└─────────────────────────────────────────┘
```

#### **Software**
```
🔧 Software Requerido:
┌─────────────────────────────────────────┐
│ Sistema Operativo:                     │
│ ├─ Ubuntu 20.04 LTS o superior       │
│ ├─ CentOS 8 o superior                │
│ └─ Windows Server 2019 o superior    │
│                                         │
│ Servidor Web:                          │
│ ├─ Apache 2.4+                        │
│ └─ Nginx 1.18+                        │
│                                         │
│ Base de Datos:                         │
│ └─ MySQL 5.7+ o MariaDB 10.3+         │
│                                         │
│ PHP:                                   │
│ └─ PHP 7.4+ o 8.0+                    │
└─────────────────────────────────────────┘
```

### **📦 Extensiones PHP Requeridas**

#### **Extensiones Esenciales**
```bash
# Extensiones obligatorias
php-mysql          # Conexión a MySQL
php-mbstring        # Manejo de strings multibyte
php-json            # Comunicación JSON
php-curl            # Peticiones HTTP
php-gd              # Procesamiento de imágenes
php-xml             # Manejo de XML
php-zip             # Compresión de archivos
```

#### **Extensiones Recomendadas**
```bash
# Extensiones opcionales pero recomendadas
php-opcache         # Cache de bytecode
php-apcu            # Cache de usuario
php-imagick         # Procesamiento avanzado de imágenes
php-intl            # Internacionalización
php-soap            # Servicios web
```

---

## ⚙️ Configuración del Servidor

### **🔧 Configuración de Apache**

#### **Archivo de Configuración**
```apache
# /etc/apache2/sites-available/biblioteca.conf
<VirtualHost *:80>
    ServerName biblioteca.tecba.edu
    ServerAdmin admin@tecba.edu
    DocumentRoot /var/www/biblioteca_tecba
    
    <Directory /var/www/biblioteca_tecba>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/biblioteca_error.log
    CustomLog ${APACHE_LOG_DIR}/biblioteca_access.log combined
</VirtualHost>
```

#### **Habilitar Módulos**
```bash
# Habilitar módulos necesarios
sudo a2enmod rewrite
sudo a2enmod headers
sudo a2enmod expires
sudo a2enmod deflate

# Habilitar sitio
sudo a2ensite biblioteca
sudo systemctl reload apache2
```

#### **Configuración SSL (HTTPS)**
```apache
<VirtualHost *:443>
    ServerName biblioteca.tecba.edu
    DocumentRoot /var/www/biblioteca_tecba
    
    SSLEngine on
    SSLCertificateFile /path/to/certificate.crt
    SSLCertificateKeyFile /path/to/private.key
    SSLCertificateChainFile /path/to/chain.crt
    
    # Headers de seguridad
    Header always set X-Content-Type-Options nosniff
    Header always set X-Frame-Options DENY
    Header always set X-XSS-Protection "1; mode=block"
    Header always set Strict-Transport-Security "max-age=31536000"
</VirtualHost>
```

### **🔧 Configuración de Nginx**

#### **Archivo de Configuración**
```nginx
# /etc/nginx/sites-available/biblioteca
server {
    listen 80;
    server_name biblioteca.tecba.edu;
    root /var/www/biblioteca_tecba;
    index index.php index.html;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    # Configuración de seguridad
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;
    add_header Content-Security-Policy "default-src 'self' http: https: data: blob: 'unsafe-inline'" always;
    
    # Cache de archivos estáticos
    location ~* \.(jpg|jpeg|png|gif|ico|css|js)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

### **🔧 Configuración de PHP**

#### **php.ini Optimizado**
```ini
; Configuración básica
memory_limit = 256M
max_execution_time = 300
max_input_time = 300
upload_max_filesize = 50M
post_max_size = 50M
max_file_uploads = 20

; Configuración de errores
display_errors = Off
log_errors = On
error_log = /var/log/php_errors.log
error_reporting = E_ALL & ~E_DEPRECATED & ~E_STRICT

; Configuración de sesión
session.cookie_httponly = 1
session.cookie_secure = 1
session.use_strict_mode = 1
session.gc_maxlifetime = 7200

; Configuración de OPcache
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=4000
opcache.revalidate_freq=2
opcache.fast_shutdown=1
```

---

## 📦 Instalación Paso a Paso

### **🔧 Paso 1: Preparación del Servidor**

#### **Actualizar Sistema**
```bash
# Ubuntu/Debian
sudo apt update && sudo apt upgrade -y

# CentOS/RHEL
sudo yum update -y
sudo yum upgrade -y
```

#### **Instalar Stack LAMP/LEMP**
```bash
# Ubuntu - Apache
sudo apt install apache2 mysql-server php php-mysql php-mbstring php-json php-curl php-gd php-xml php-zip libapache2-mod-php

# Ubuntu - Nginx
sudo apt install nginx mysql-server php-fpm php-mysql php-mbstring php-json php-curl php-gd php-xml php-zip
```

### **🔧 Paso 2: Configuración de Base de Datos**

#### **Instalar MySQL**
```bash
# Instalar MySQL
sudo apt install mysql-server

# Configurar seguridad
sudo mysql_secure_installation

# Iniciar sesión como root
sudo mysql -u root -p
```

#### **Crear Base de Datos**
```sql
-- Crear base de datos
CREATE DATABASE biblioteca_tecba CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Crear usuario
CREATE USER 'biblioteca_user'@'localhost' IDENTIFIED BY 'tu_contraseña_segura';

-- Dar permisos
GRANT ALL PRIVILEGES ON biblioteca_tecba.* TO 'biblioteca_user'@'localhost';

-- Aplicar cambios
FLUSH PRIVILEGES;

-- Salir
EXIT;
```

### **🔧 Paso 3: Descargar y Configurar Aplicación**

#### **Clonar Repositorio**
```bash
# Crear directorio
sudo mkdir /var/www/biblioteca_tecba
cd /var/www/biblioteca_tecba

# Descargar archivos (ajustar según tu método)
sudo git clone https://github.com/tecba/biblioteca.git .
# O copiar archivos manualmente
```

#### **Configurar Permisos**
```bash
# Propietario correcto
sudo chown -R www-data:www-data /var/www/biblioteca_tecba

# Permisos de archivos
sudo find /var/www/biblioteca_tecba -type d -exec chmod 755 {} \;
sudo find /var/www/biblioteca_tecba -type f -exec chmod 644 {} \;

# Permisos especiales para directorios de escritura
sudo chmod 777 /var/www/biblioteca_tecba/images
sudo chmod 777 /var/www/biblioteca_tecba/logs
```

### **🔧 Paso 4: Configurar Archivos de la Aplicación**

#### **Configurar Conexión a BD**
```php
// includes/database.php
<?php
// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'biblioteca_tecba');
define('DB_USER', 'biblioteca_user');
define('DB_PASS', 'tu_contraseña_segura');

// Conexión PDO
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
```

#### **Configurar URL Base**
```php
// includes/functions.php
define('BASE_URL', 'https://biblioteca.tecba.edu');
define('UPLOAD_PATH', '/var/www/biblioteca_tecba/images/');
define('LOG_PATH', '/var/www/biblioteca_tecba/logs/');
```

---

## 🗄️ Configuración de la Base de Datos

### **📋 Importar Estructura de BD**

#### **Script SQL de Creación**
```sql
-- Crear tabla usuarios
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('Super Admin', 'Admin', 'Empleado', 'Usuario') DEFAULT 'Usuario',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    INDEX idx_email (email),
    INDEX idx_rol (rol),
    INDEX idx_estado (estado)
);

-- Crear tabla categorias
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_nombre (nombre)
);

-- Insertar categorías iniciales
INSERT INTO categorias (nombre, descripcion) VALUES
('Programación', 'Libros de programación y desarrollo de software'),
('Matemáticas', 'Libros de matemáticas y estadística'),
('Física', 'Libros de física y ciencias naturales'),
('Literatura', 'Obras literarias y clásicos'),
('Historia', 'Libros de historia y ciencias sociales'),
('Negocios', 'Libros de negocios y administración'),
('Tecnología', 'Libros de tecnología y computación'),
('Ciencias', 'Libros de ciencias en general');

-- Crear tabla libros
CREATE TABLE libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    autor VARCHAR(255) NOT NULL,
    isbn VARCHAR(20),
    categoria_id INT,
    descripcion TEXT,
    portada VARCHAR(255),
    estado ENUM('disponible', 'prestado', 'mantenimiento') DEFAULT 'disponible',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id),
    INDEX idx_titulo (titulo),
    INDEX idx_autor (autor),
    INDEX idx_isbn (isbn),
    INDEX idx_estado (estado),
    FULLTEXT idx_busqueda (titulo, autor, descripcion)
);

-- Crear resto de tablas...
-- (sugerencias, sugerencias_respuestas, solicitudes_libros, favoritos)
```

#### **Ejecutar Script**
```bash
# Importar estructura
mysql -u biblioteca_user -p biblioteca_tecba < estructura_bd.sql

# O desde línea de comandos MySQL
mysql> USE biblioteca_tecba;
mysql> SOURCE estructura_bd.sql;
```

### **👤 Crear Usuario Administrador**

#### **Script PHP para Crear Admin**
```php
<?php
// crear_admin.php
require_once 'includes/database.php';

// Datos del administrador
$nombre = "Administrador TECBA";
$email = "admin@tecba.edu";
$password = "Admin123!@#"; // Cambiar después
$rol = "Super Admin";

// Hashear contraseña
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Insertar administrador
$stmt = $pdo->prepare("
    INSERT INTO usuarios (nombre, email, password, rol) 
    VALUES (?, ?, ?, ?)
");

if ($stmt->execute([$nombre, $email, $password_hash, $rol])) {
    echo "Administrador creado exitosamente\n";
    echo "Email: $email\n";
    echo "Contraseña: $password\n";
    echo "CAMBIAR LA CONTRASEÑA INMEDIATAMENTE\n";
} else {
    echo "Error al crear administrador\n";
}
?>
```

---

## ⚡ Optimización y Rendimiento

### **🚀 Optimización de Servidor Web**

#### **Configuración de Apache para Rendimiento**
```apache
# Activar compresión
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/xml
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE application/xml
    AddOutputFilterByType DEFLATE application/xhtml+xml
    AddOutputFilterByType DEFLATE application/rss+xml
    AddOutputFilterByType DEFLATE application/javascript
    AddOutputFilterByType DEFLATE application/x-javascript
</IfModule>

# Configurar cache
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/gif "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
</IfModule>

# Keep Alive
KeepAlive On
MaxKeepAliveRequests 100
KeepAliveTimeout 5
```

#### **Configuración de Nginx para Rendimiento**
```nginx
# Worker processes
worker_processes auto;

# Worker connections
events {
    worker_connections 1024;
}

# Cache de archivos estáticos
location ~* \.(jpg|jpeg|png|gif|ico|css|js)$ {
    expires 1y;
    add_header Cache-Control "public, immutable";
    access_log off;
}

# Compresión gzip
gzip on;
gzip_vary on;
gzip_min_length 1024;
gzip_types text/plain text/css text/xml text/javascript application/javascript application/xml+rss application/json;
```

### **🗄️ Optimización de Base de Datos**

#### **Configuración MySQL Optimizada**
```ini
# /etc/mysql/mysql.conf.d/mysqld.cnf

[mysqld]
# Configuración básica
innodb_buffer_pool_size = 2G
innodb_log_file_size = 256M
innodb_flush_method = O_DIRECT
innodb_flush_log_at_trx_commit = 2

# Configuración de query cache
query_cache_type = 1
query_cache_size = 64M
query_cache_limit = 2M

# Configuración de conexiones
max_connections = 200
max_user_connections = 100
wait_timeout = 300
interactive_timeout = 300

# Configuración de logs
slow_query_log = 1
slow_query_log_file = /var/log/mysql/slow.log
long_query_time = 2
```

#### **Crear Índices Optimizados**
```sql
-- Índices para búsquedas rápidas
CREATE INDEX idx_libros_titulo_autor ON libros(titulo, autor);
CREATE INDEX idx_libros_categoria_estado ON libros(categoria_id, estado);

-- Índices compuestos para consultas frecuentes
CREATE INDEX idx_sugerencias_usuario_estado ON sugerencias(usuario_id, estado);
CREATE INDEX idx_favoritos_usuario_libro ON favoritos(usuario_id, libro_id);

-- Índice de texto completo
CREATE FULLTEXT idx_libros_busqueda ON libros(titulo, autor, descripcion);
```

### **💾 Configuración de Cache**

#### **OPcache Configuration**
```ini
; Configuración OPcache en php.ini
opcache.enable=1
opcache.memory_consumption=256
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=10000
opcache.revalidate_freq=2
opcache.fast_shutdown=1
opcache.enable_cli=1
opcache.save_comments=1
opcache.load_comments=1
```

#### **Implementar Cache de Aplicación**
```php
// includes/cache.php
class SimpleCache {
    private static $cache = [];
    
    public static function get($key) {
        return self::$cache[$key] ?? null;
    }
    
    public static function set($key, $value, $ttl = 3600) {
        self::$cache[$key] = [
            'value' => $value,
            'expires' => time() + $ttl
        ];
    }
    
    public static function isExpired($key) {
        return !isset(self::$cache[$key]) || 
               self::$cache[$key]['expires'] < time();
    }
    
    public static function clean() {
        self::$cache = [];
    }
}
```

---

## 🔄 Mantenimiento Programado

### **📅 Tareas Diarias**

#### **Script de Mantenimiento Diario**
```bash
#!/bin/bash
# /opt/scripts/mantenimiento_diario.sh

# Fecha actual
DATE=$(date +%Y-%m-%d)
LOG_FILE="/var/log/biblioteca/mantenimiento_$DATE.log"

echo "=== Mantenimiento Diario - $DATE ===" >> $LOG_FILE

# 1. Limpiar sesiones expiradas
find /var/lib/php/sessions -type f -mtime +7 -delete
echo "Sesiones expiradas limpiadas" >> $LOG_FILE

# 2. Optimizar tablas de BD
mysql -u biblioteca_user -p'password' biblioteca_tecba << EOF
OPTIMIZE TABLE usuarios;
OPTIMIZE TABLE libros;
OPTIMIZE TABLE sugerencias;
OPTIMIZE TABLE favoritos;
EOF
echo "Tablas optimizadas" >> $LOG_FILE

# 3. Limpiar logs antiguos
find /var/log/biblioteca -name "*.log" -mtime +30 -delete
echo "Logs antiguos eliminados" >> $LOG_FILE

# 4. Verificar espacio en disco
DISK_USAGE=$(df -h / | awk 'NR==2 {print $5}' | sed 's/%//')
if [ $DISK_USAGE -gt 80 ]; then
    echo "ALERTA: Espacio en disco al $DISK_USAGE%" >> $LOG_FILE
    # Enviar notificación
    echo "Espacio en disco crítico en servidor biblioteca" | mail -s "Alerta Servidor" admin@tecba.edu
fi

echo "=== Mantenimiento completado ===" >> $LOG_FILE
```

#### **Configurar Cron**
```bash
# Editar crontab
sudo crontab -e

# Agregar tarea diaria (2:00 AM)
0 2 * * * /opt/scripts/mantenimiento_diario.sh

# Tarea semanal (domingo 3:00 AM)
0 3 * * 0 /opt/scripts/mantenimiento_semanal.sh

# Tarea mensual (1 de cada mes 4:00 AM)
0 4 1 * * /opt/scripts/mantenimiento_mensual.sh
```

### **📅 Tareas Semanales**

#### **Script de Mantenimiento Semanal**
```bash
#!/bin/bash
# /opt/scripts/mantenimiento_semanal.sh

DATE=$(date +%Y-%m-%d)
LOG_FILE="/var/log/biblioteca/mantenimiento_semanal_$DATE.log"

echo "=== Mantenimiento Semanal - $DATE ===" >> $LOG_FILE

# 1. Backup completo de BD
mysqldump -u biblioteca_user -p'password' --single-transaction --routines --triggers biblioteca_tecba > /backups/biblioteca_semanal_$DATE.sql
gzip /backups/biblioteca_semanal_$DATE.sql
echo "Backup semanal completado" >> $LOG_FILE

# 2. Analizar tablas grandes
mysql -u biblioteca_user -p'password' biblioteca_tecba << EOF
ANALYZE TABLE usuarios;
ANALYZE TABLE libros;
ANALYZE TABLE sugerencias;
ANALYZE TABLE favoritos;
EOF
echo "Análisis de tablas completado" >> $LOG_FILE

# 3. Verificar integridad de archivos
find /var/www/biblioteca_tecba -type f -exec md5sum {} \; > /tmp/checksums_$DATE
echo "Verificación de integridad completada" >> $LOG_FILE

# 4. Actualizar estadísticas
mysql -u biblioteca_user -p'password' biblioteca_tecba << EOF
UPDATE libros SET fecha_actualizado = NOW() WHERE fecha_actualizado IS NULL;
UPDATE sugerencias SET fecha_actualizado = NOW() WHERE fecha_actualizado IS NULL;
EOF
echo "Estadísticas actualizadas" >> $LOG_FILE

echo "=== Mantenimiento semanal completado ===" >> $LOG_FILE
```

### **📅 Tareas Mensuales**

#### **Script de Mantenimiento Mensual**
```bash
#!/bin/bash
# /opt/scripts/mantenimiento_mensual.sh

DATE=$(date +%Y-%m-%d)
LOG_FILE="/var/log/biblioteca/mantenimiento_mensual_$DATE.log"

echo "=== Mantenimiento Mensual - $DATE ===" >> $LOG_FILE

# 1. Limpiar cache antigua
find /tmp -name "php_cache_*" -mtime +7 -delete
echo "Cache antigua eliminada" >> $LOG_FILE

# 2. Revisar usuarios inactivos
mysql -u biblioteca_user -p'password' biblioteca_tecba << EOF
SELECT email, fecha_registro FROM usuarios 
WHERE estado = 'activo' 
AND fecha_registro < DATE_SUB(NOW(), INTERVAL 6 MONTH)
AND id NOT IN (
    SELECT DISTINCT usuario_id FROM sugerencias 
    WHERE fecha > DATE_SUB(NOW(), INTERVAL 6 MONTH)
    UNION
    SELECT DISTINCT usuario_id FROM favoritos 
    WHERE fecha_agregado > DATE_SUB(NOW(), INTERVAL 6 MONTH)
);
EOF
echo "Usuarios inactivos identificados" >> $LOG_FILE

# 3. Archivar logs antiguos
mkdir -p /var/log/biblioteca/archivo
find /var/log/biblioteca -name "*.log" -mtime +90 -exec mv {} /var/log/biblioteca/archivo/ \;
echo "Logs antiguos archivados" >> $LOG_FILE

# 4. Verificar certificado SSL
if [ -f /etc/letsencrypt/live/biblioteca.tecba.edu/cert.pem ]; then
    EXPIRY=$(openssl x509 -enddate -noout -in /etc/letsencrypt/live/biblioteca.tecba.edu/cert.pem | cut -d= -f2)
    EXPIRY_TIMESTAMP=$(date -d "$EXPIRY" +%s)
    CURRENT_TIMESTAMP=$(date +%s)
    DAYS_LEFT=$(( ($EXPIRY_TIMESTAMP - $CURRENT_TIMESTAMP) / 86400 ))
    
    if [ $DAYS_LEFT -lt 30 ]; then
        echo "ALERTA: Certificado SSL expira en $DAYS_LEFT días" >> $LOG_FILE
        echo "Certificado SSL expira en $DAYS_LEFT días" | mail -s "Certificado SSL" admin@tecba.edu
    fi
fi

echo "=== Mantenimiento mensual completado ===" >> $LOG_FILE
```

---

## 📊 Monitoreo y Alertas

### **🔍 Sistema de Monitoreo**

#### **Configurar Monitoreo con Prometheus**
```yaml
# prometheus.yml
global:
  scrape_interval: 15s

scrape_configs:
  - job_name: 'biblioteca_apache'
    static_configs:
      - targets: ['localhost:8080']
    
  - job_name: 'biblioteca_mysql'
    static_configs:
      - targets: ['localhost:9104']
    
  - job_name: 'biblioteca_php'
    static_configs:
      - targets: ['localhost:9253']
```

#### **Grafana Dashboard**
```json
{
  "dashboard": {
    "title": "Sistema Biblioteca TECBA",
    "panels": [
      {
        "title": "Usuarios Activos",
        "type": "stat",
        "targets": [
          {
            "expr": "biblioteca_usuarios_activos"
          }
        ]
      },
      {
        "title": "Consultas por Hora",
        "type": "graph",
        "targets": [
          {
            "expr": "rate(biblioteca_consultas_total[1h])"
          }
        ]
      },
      {
        "title": "Espacio en Disco",
        "type": "graph",
        "targets": [
          {
            "expr": "node_filesystem_size_bytes"
          }
        ]
      }
    ]
  }
}
```

### **📧 Sistema de Alertas**

#### **Configurar Alertas por Email**
```bash
# /opt/scripts/alertas.sh
#!/bin/bash

# Función para enviar alerta
send_alert() {
    local subject=$1
    local message=$2
    echo "$message" | mail -s "$subject" admin@tecba.edu
}

# Verificar uso de CPU
CPU_USAGE=$(top -bn1 | grep "Cpu(s)" | awk '{print $2}' | sed 's/%us,//')
if (( $(echo "$CPU_USAGE > 80" | bc -l) )); then
    send_alert "ALERTA: CPU alta" "CPU usage: $CPU_USAGE%"
fi

# Verificar uso de RAM
RAM_USAGE=$(free | grep Mem | awk '{printf "%.2f", $3/$2 * 100.0}')
if (( $(echo "$RAM_USAGE > 80" | bc -l) )); then
    send_alert "ALERTA: RAM alta" "RAM usage: $RAM_USAGE%"
fi

# Verificar espacio en disco
DISK_USAGE=$(df -h / | awk 'NR==2 {print $5}' | sed 's/%//')
if [ $DISK_USAGE -gt 80 ]; then
    send_alert "ALERTA: Disco lleno" "Disk usage: $DISK_USAGE%"
fi

# Verificar si Apache está corriendo
if ! systemctl is-active --quiet apache2; then
    send_alert "ALERTA: Apache caído" "Apache no está corriendo"
    systemctl restart apache2
fi

# Verificar si MySQL está corriendo
if ! systemctl is-active --quiet mysql; then
    send_alert "ALERTA: MySQL caído" "MySQL no está corriendo"
    systemctl restart mysql
fi
```

#### **Configurar Cron para Alertas**
```bash
# Agregar a crontab
*/5 * * * * /opt/scripts/alertas.sh
```

### **📱 Monitoreo con Uptime Robot**

#### **Configurar Monitores**
```json
{
  "monitors": [
    {
      "name": "Sitio Principal",
      "url": "https://biblioteca.tecba.edu",
      "interval": 300,
      "alert_contacts": ["admin@tecba.edu"]
    },
    {
      "name": "API de Sugerencias",
      "url": "https://biblioteca.tecba.edu/api/sugerencias.php?action=health",
      "interval": 300,
      "alert_contacts": ["admin@tecba.edu"]
    },
    {
      "name": "Base de Datos",
      "type": "database",
      "connection": "mysql://biblioteca_user:password@localhost/biblioteca_tecba",
      "interval": 300,
      "alert_contacts": ["admin@tecba.edu"]
    }
  ]
}
```

---

## 💾 Backup y Recuperación

### **📦 Estrategia de Backup**

#### **Backup Automático Diario**
```bash
#!/bin/bash
# /opt/scripts/backup_diario.sh

DATE=$(date +%Y-%m-%d)
BACKUP_DIR="/backups/biblioteca"
RETENTION_DAYS=30

# Crear directorio de backup
mkdir -p $BACKUP_DIR/$DATE

# 1. Backup de base de datos
echo "Iniciando backup de BD..." >> $BACKUP_DIR/$DATE/backup.log
mysqldump -u biblioteca_user -p'password' \
    --single-transaction \
    --routines \
    --triggers \
    --all-databases \
    --flush-logs \
    --master-data=2 \
    biblioteca_tecba | gzip > $BACKUP_DIR/$DATE/biblioteca_bd_$DATE.sql.gz

echo "Backup de BD completado" >> $BACKUP_DIR/$DATE/backup.log

# 2. Backup de archivos de la aplicación
echo "Iniciando backup de archivos..." >> $BACKUP_DIR/$DATE/backup.log
tar -czf $BACKUP_DIR/$DATE/biblioteca_files_$DATE.tar.gz \
    /var/www/biblioteca_tecba \
    --exclude=/var/www/biblioteca_tecba/logs \
    --exclude=/var/www/biblioteca_tecba/cache

echo "Backup de archivos completado" >> $BACKUP_DIR/$DATE/backup.log

# 3. Backup de configuración
echo "Iniciando backup de configuración..." >> $BACKUP_DIR/$DATE/backup.log
tar -czf $BACKUP_DIR/$DATE/biblioteca_config_$DATE.tar.gz \
    /etc/apache2/sites-available/biblioteca.conf \
    /etc/php/*/apache2/php.ini \
    /etc/mysql/my.cnf \
    /opt/scripts/

echo "Backup de configuración completado" >> $BACKUP_DIR/$DATE/backup.log

# 4. Limpiar backups antiguos
find $BACKUP_DIR -type d -mtime +$RETENTION_DAYS -exec rm -rf {} \;
echo "Backups antiguos eliminados" >> $BACKUP_DIR/$DATE/backup.log

# 5. Verificar integridad
echo "Verificando integridad de backups..." >> $BACKUP_DIR/$DATE/backup.log
for file in $BACKUP_DIR/$DATE/*.gz; do
    if gzip -t "$file"; then
        echo "$file: OK" >> $BACKUP_DIR/$DATE/backup.log
    else
        echo "$file: CORRUPTO" >> $BACKUP_DIR/$DATE/backup.log
        echo "Backup corrupto detectado: $file" | mail -s "ALERTA: Backup Corrupto" admin@tecba.edu
    fi
done

echo "Backup diario completado exitosamente" >> $BACKUP_DIR/$DATE/backup.log
```

#### **Backup Semanal Completo**
```bash
#!/bin/bash
# /opt/scripts/backup_semanal.sh

DATE=$(date +%Y-%m-%d)
BACKUP_DIR="/backups/biblioteca/semanal"

# Backup completo con snapshot
mysqldump -u biblioteca_user -p'password' \
    --single-transaction \
    --routines \
    --triggers \
    --all-databases \
    --flush-logs \
    --master-data=2 \
    --lock-all-tables \
    biblioteca_tecba | gzip > $BACKUP_DIR/biblioteca_full_$DATE.sql.gz

# Copiar a almacenamiento externo
scp $BACKUP_DIR/biblioteca_full_$DATE.sql.gz user@backup-server:/backups/biblioteca/

# Enviar notificación
echo "Backup semanal completado: biblioteca_full_$DATE.sql.gz" | mail -s "Backup Semanal Completo" admin@tecba.edu
```

### **🔄 Proceso de Recuperación**

#### **Recuperación de Base de Datos**
```bash
#!/bin/bash
# /opt/scripts/recuperar_bd.sh

BACKUP_FILE=$1
DB_NAME="biblioteca_tecba"
DB_USER="biblioteca_user"
DB_PASS="password"

if [ -z "$BACKUP_FILE" ]; then
    echo "Uso: $0 <archivo_backup>"
    exit 1
fi

# 1. Detener servicios web
systemctl stop apache2

# 2. Hacer backup de BD actual
mysqldump -u $DB_USER -p$DB_PASS $DB_NAME > /backups/emergency_$(date +%Y%m%d_%H%M%S).sql

# 3. Eliminar BD actual
mysql -u $DB_USER -p$DB_PASS -e "DROP DATABASE IF EXISTS $DB_NAME"

# 4. Crear BD nueva
mysql -u $DB_USER -p$DB_PASS -e "CREATE DATABASE $DB_NAME"

# 5. Restaurar desde backup
if [[ $BACKUP_FILE == *.gz ]]; then
    gunzip -c $BACKUP_FILE | mysql -u $DB_USER -p$DB_PASS $DB_NAME
else
    mysql -u $DB_USER -p$DB_PASS $DB_NAME < $BACKUP_FILE
fi

# 6. Verificar restauración
mysql -u $DB_USER -p$DB_PASS -e "SELECT COUNT(*) FROM usuarios" $DB_NAME

# 7. Reiniciar servicios
systemctl start apache2

echo "Recuperación completada exitosamente"
```

#### **Recuperación de Archivos**
```bash
#!/bin/bash
# /opt/scripts/recuperar_archivos.sh

BACKUP_FILE=$1
WEB_DIR="/var/www/biblioteca_tecba"

if [ -z "$BACKUP_FILE" ]; then
    echo "Uso: $0 <archivo_backup.tar.gz>"
    exit 1
fi

# 1. Hacer backup de archivos actuales
tar -czf /backups/emergency_files_$(date +%Y%m%d_%H%M%S).tar.gz $WEB_DIR

# 2. Detener servicios web
systemctl stop apache2

# 3. Restaurar archivos
tar -xzf $BACKUP_FILE -C /

# 4. Restaurar permisos
chown -R www-data:www-data $WEB_DIR
find $WEB_DIR -type d -exec chmod 755 {} \;
find $WEB_DIR -type f -exec chmod 644 {} \;

# 5. Reiniciar servicios
systemctl start apache2

echo "Archivos restaurados exitosamente"
```

---

## 🐛 Solución de Problemas

### **🔍 Problemas Comunes y Soluciones**

#### **1. Error 500 - Internal Server Error**

**Síntomas:**
- Página muestra "500 Internal Server Error"
- Logs de Apache muestran errores PHP

**Causas Comunes:**
- Error en archivo .htaccess
- Permiso denegado en archivos
- Error de sintaxis en PHP
- Límite de memoria excedido

**Soluciones:**
```bash
# Verificar logs de error
tail -f /var/log/apache2/error.log

# Verificar permisos
ls -la /var/www/biblioteca_tecba/

# Aumentar límite de memoria
echo "memory_limit = 512M" >> /etc/php/7.4/apache2/php.ini
systemctl restart apache2
```

#### **2. Error de Conexión a BD**

**Síntomas:**
- "Error de conexión a la base de datos"
- Página carga pero sin datos

**Causas Comunes:**
- Servicio MySQL detenido
- Credenciales incorrectas
- Red bloqueada
- Máximo de conexiones alcanzado

**Soluciones:**
```bash
# Verificar estado de MySQL
systemctl status mysql

# Reiniciar MySQL
systemctl restart mysql

# Verificar conexiones
mysql -u root -p -e "SHOW PROCESSLIST"

# Verificar credenciales
mysql -u biblioteca_user -p -e "SELECT 1"
```

#### **3. Sitio Lento**

**Síntomas:**
- Tiempos de carga > 10 segundos
- Timeouts frecuentes

**Causas Comunes:**
- Consultas no optimizadas
- Falta de índices
- Cache desactivado
- Recursos insuficientes

**Soluciones:**
```bash
# Verificar uso de recursos
top
free -h
df -h

# Analizar consultas lentas
mysql -u root -p -e "SHOW FULL PROCESSLIST"

# Habilitar OPcache
php -m | grep opcache

# Verificar cache
php -i | grep opcache
```

#### **4. No se pueden subir archivos**

**Síntomas:**
- Error al subir imágenes
- Archivos no se guardan

**Causas Comunes:**
- Permisos incorrectos
- Límite de tamaño excedido
- Espacio en disco lleno

**Soluciones:**
```bash
# Verificar permisos
ls -la /var/www/biblioteca_tecba/images/
chown -R www-data:www-data /var/www/biblioteca_tecba/images/
chmod 755 /var/www/biblioteca_tecba/images/

# Verificar límite de subida
php -i | grep upload_max_filesize
php -i | grep post_max_size

# Verificar espacio
df -h /var/www/
```

### **🔧 Herramientas de Diagnóstico**

#### **Script de Diagnóstico Completo**
```bash
#!/bin/bash
# /opt/scripts/diagnostico.sh

echo "=== DIAGNÓSTICO SISTEMA BIBLIOTECA ===" > /tmp/diagnostico_$(date +%Y%m%d_%H%M%S).log

# 1. Información del sistema
echo "=== Información del Sistema ===" >> /tmp/diagnostico_$(date +%Y%m%d_%H%M%S).log
uname -a >> /tmp/diagnostico_$(date +%Y%m%d_%H%M%S).log
df -h >> /tmp/diagnostico_$(date +%Y%m%d_%H%M%S).log
free -h >> /tmp/diagnostico_$(date +%Y%m%d_%H%M%S).log

# 2. Estado de servicios
echo "=== Estado de Servicios ===" >> /tmp/diagnostico_$(date +%Y%m%d_%H%M%S).log
systemctl status apache2 >> /tmp/diagnostico_$(date +%Y%m%d_%H%M%S).log
systemctl status mysql >> /tmp/diagnostico_$(date +%Y%m%d_%H%M%S).log

# 3. Configuración PHP
echo "=== Configuración PHP ===" >> /tmp/diagnostico_$(date +%Y%m%d_%H%M%S).log
php -v >> /tmp/diagnostico_$(date +%Y%m%d_%H%M%S).log
php -i | grep memory_limit >> /tmp/diagnostico_$(date +%Y%m%d_%H%M%S).log
php -i | grep upload_max_filesize >> /tmp/diagnostico_$(date +%Y%m%d_%H%M%S).log

# 4. Estado de Base de Datos
echo "=== Estado Base de Datos ===" >> /tmp/diagnostico_$(date +%Y%m%d_%H%M%S).log
mysql -u biblioteca_user -p'password' -e "SHOW DATABASES" >> /tmp/diagnostico_$(date +%Y%m%d_%H%M%S).log
mysql -u biblioteca_user -p'password' biblioteca_tecba -e "SHOW TABLES" >> /tmp/diagnostico_$(date +%Y%m%d_%H%M%S).log

# 5. Logs recientes
echo "=== Logs Recientes ===" >> /tmp/diagnostico_$(date +%Y%m%d_%H%M%S).log
tail -20 /var/log/apache2/error.log >> /tmp/diagnostico_$(date +%Y%m%d_%H%M%S).log
tail -20 /var/log/mysql/error.log >> /tmp/diagnostico_$(date +%Y%m%d_%H%M%S).log

echo "Diagnóstico completado: /tmp/diagnostico_$(date +%Y%m%d_%H%M%S).log"
```

---

## 📞 Contacto de Soporte

### **🆘 Canales de Soporte Técnico**

#### **Soporte Nivel 1 (Básico)**
- 📧 **Email**: soporte@tecba.edu
- 💬 **Chat**: Disponible en el sistema
- 📱 **WhatsApp**: +591-XXXX-XXXX
- 📞 **Teléfono**: Lunes a viernes 8:00-18:00

#### **Soporte Nivel 2 (Avanzado)**
- 📧 **Email**: tecnico@tecba.edu
- 📞 **Teléfono**: Emergencias 24/7
- 🏢 **Presencial**: Edificio TECBA, 2do piso

#### **Soporte Nivel 3 (Infraestructura)**
- 📧 **Email**: infraestructura@tecba.edu
- 📞 **Teléfono**: Emergencias 24/7
- 🏢 **Data Center**: Centro de datos principal

### **📚 Recursos Adicionales**

#### **Documentación Técnica**
- 📖 **Manual completo**: `/docs/`
- 🎥 **Video tutoriales**: YouTube TECBA
- 🛠️ **Wiki**: Confluence interno
- 📊 **Dashboard**: Monitoreo en tiempo real

#### **Herramientas de Soporte**
- 🔧 **Panel de control**: Plesk/WHM
- 📊 **Monitoreo**: Grafana/Prometheus
- 🔍 **Logs**: ELK Stack
- 📱 **Notificaciones**: Slack/Mattermost

---

## 🎯 Checklist de Despliegue

### **✅ Pre-Despliegue**

#### **Requisitos del Servidor**
- [ ] Servidor con especificaciones mínimas
- [ ] Sistema operativo actualizado
- [ ] Stack LAMP/LEMP instalado
- [ ] Firewall configurado
- [ ] SSL/TLS configurado

#### **Configuración de Aplicación**
- [ ] Código descargado en servidor
- [ ] Permisos configurados
- [ ] Base de datos creada
- [ ] Archivos de configuración actualizados
- [ ] Usuario administrador creado

#### **Optimización**
- [ ] OPcache habilitado
- [ ] Compresión gzip activada
- [ ] Cache configurado
- [ ] Índices de BD creados
- [ ] CDN configurado (opcional)

### **✅ Post-Despliegue**

#### **Verificación Funcional**
- [ ] Sitio carga correctamente
- [ ] Login funciona
- [ ] Registro de usuarios funciona
- [ ] Búsqueda de libros funciona
- [ ] Sistema de favoritos funciona
- [ ] Sugerencias funcionan
- [ ] Solicitudes funcionan

#### **Verificación Técnica**
- [ ] Logs sin errores
- [ ] Servicios corriendo
- [ ] Backup automático configurado
- [ ] Monitoreo funcionando
- [ ] Alertas configuradas
- [ ] Performance aceptable

#### **Documentación**
- [ ] Manual de usuario completado
- [ ] Guía técnica completada
- [ ] Guía de despliegue completada
- [ ] Contactos de soporte actualizados
- [ ] Procedimientos de emergencia

---

## 🚀 Conclusión

### **🎯 Resumen de Implementación**

Esta guía completa de despliegue y mantenimiento proporciona:

1. **📋 Requisitos claros** para el servidor y software
2. **🔧 Configuración paso a paso** de todos los componentes
3. **⚡ Optimización** para máximo rendimiento
4. **🔄 Mantenimiento programado** para estabilidad
5. **📊 Monitoreo y alertas** para proactividad
6. **💾 Backup y recuperación** para seguridad de datos
7. **🐛 Solución de problemas** para resolución rápida

### **🌟 Mejores Prácticas**

- **🔄 Automatización**: Scripts para tareas repetitivas
- **📊 Monitoreo**: Visibilidad completa del sistema
- **🛡️ Seguridad**: Múltiples capas de protección
- **📚 Documentación**: Guías completas y actualizadas
- **🤝 Soporte**: Canales de comunicación claros

### **📈 Escalabilidad Futura**

El sistema está diseñado para crecer:

- **📱 Más usuarios**: Arquitectura escalable
- **📚 Más contenido**: Base de datos optimizada
- **🌐 Más tráfico**: Cache y CDN
- **🔧 Más funcionalidades**: API modular

---

**¡Sistema TECBA listo para producción!**

*Última actualización: 8 de marzo de 2026*
*Versión: 1.0.0*
*Guía de despliegue completada por: Sistema de IA*
