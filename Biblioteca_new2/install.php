<?php
/**
 * Script de instalación para Biblioteca TECBA
 * Este archivo debe ser eliminado después de la instalación
 */

session_start();
$error = '';
$success = '';

// Verificar si ya está instalado
if (file_exists('config/installed.lock')) {
    die('El sistema ya está instalado. Por favor, elimina el archivo install.php por seguridad.');
}

// Procesar formulario de instalación
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db_host = $_POST['db_host'] ?? 'localhost';
    $db_name = $_POST['db_name'] ?? '';
    $db_user = $_POST['db_user'] ?? '';
    $db_pass = $_POST['db_pass'] ?? '';
    
    // Validar campos
    if (empty($db_name) || empty($db_user)) {
        $error = 'Por favor, completa todos los campos requeridos.';
    } else {
        // Probar conexión
        try {
            $dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";
            $pdo = new PDO($dsn, $db_user, $db_pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Verificar si las tablas existen
            $tables = ['libros', 'categorias', 'libro_categorias'];
            $missing_tables = [];
            
            foreach ($tables as $table) {
                $stmt = $pdo->prepare("SHOW TABLES LIKE ?");
                $stmt->execute([$table]);
                if ($stmt->rowCount() === 0) {
                    $missing_tables[] = $table;
                }
            }
            
            if (!empty($missing_tables)) {
                $error = 'Faltan las siguientes tablas en la base de datos: ' . implode(', ', $missing_tables) . 
                        '. Por favor, importa el archivo SQL primero.';
            } else {
                // Crear archivo de configuración
                $config_content = "<?php\n/**\n * Configuración de la base de datos para Biblioteca TECBA\n */\n\nclass Database {\n    private \$host = '$db_host';\n    private \$db_name = '$db_name';\n    private \$username = '$db_user';\n    private \$password = '$db_pass';\n    private \$charset = 'utf8mb4';\n    \n    public \$conn;\n    \n    // Obtener conexión a la base de datos\n    public function getConnection() {\n        \$this->conn = null;\n        \n        try {\n            \$dsn = \"mysql:host=\" . \$this->host . \";dbname=\" . \$this->db_name . \";charset=\" . \$this->charset;\n            \$this->conn = new PDO(\$dsn, \$this->username, \$this->password);\n            \$this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);\n            \$this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);\n        } catch(PDOException \$exception) {\n            echo \"Error de conexión: \" . \$exception->getMessage();\n        }\n        \n        return \$this->conn;\n    }\n}\n?>";
                
                if (file_put_contents('config/database.php', $config_content)) {
                    // Crear archivo de bloqueo
                    file_put_contents('config/installed.lock', date('Y-m-d H:i:s'));
                    $success = '¡Instalación completada con éxito! El sistema está listo para usar.';
                    
                    // Redireccionar después de 3 segundos
                    header('refresh: 3; url=index.php');
                } else {
                    $error = 'Error al crear el archivo de configuración. Verifica los permisos de la carpeta config/';
                }
            }
        } catch (PDOException $e) {
            $error = 'Error de conexión a la base de datos: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalación - Biblioteca TECBA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .install-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .install-header {
            background: linear-gradient(135deg, #0d6efd, #0056b3);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .install-body {
            padding: 2rem;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }
        .btn-primary {
            background: linear-gradient(135deg, #0d6efd, #0056b3);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #0056b3, #004085);
        }
        .requirements {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }
        .requirement-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        .requirement-item i {
            margin-right: 0.5rem;
        }
        .requirement-met {
            color: #198754;
        }
        .requirement-not-met {
            color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="install-container">
                    <div class="install-header">
                        <i class="fas fa-book-open fa-3x mb-3"></i>
                        <h1>Biblioteca TECBA</h1>
                        <p class="lead mb-0">Asistente de Instalación</p>
                    </div>
                    
                    <div class="install-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <?php echo $error; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i>
                                <?php echo $success; ?>
                            </div>
                            <div class="text-center">
                                <p>Serás redirigido automáticamente a la página principal...</p>
                                <a href="index.php" class="btn btn-primary">
                                    <i class="fas fa-arrow-right me-2"></i>
                                    Ir al Sitio
                                </a>
                            </div>
                        <?php else: ?>
                            <!-- Requisitos del sistema -->
                            <div class="requirements">
                                <h6 class="mb-3">
                                    <i class="fas fa-check-circle me-2"></i>
                                    Requisitos del Sistema
                                </h6>
                                <div class="requirement-item">
                                    <i class="fas fa-<?php echo version_compare(PHP_VERSION, '8.0.0', '>=') ? 'check-circle requirement-met' : 'times-circle requirement-not-met'; ?>"></i>
                                    PHP 8.0 o superior (Actual: <?php echo PHP_VERSION; ?>)
                                </div>
                                <div class="requirement-item">
                                    <i class="fas fa-<?php echo extension_loaded('pdo') && extension_loaded('pdo_mysql') ? 'check-circle requirement-met' : 'times-circle requirement-not-met'; ?>"></i>
                                    PDO y PDO MySQL
                                </div>
                                <div class="requirement-item">
                                    <i class="fas fa-<?php echo extension_loaded('json') ? 'check-circle requirement-met' : 'times-circle requirement-not-met'; ?>"></i>
                                    Extensión JSON
                                </div>
                                <div class="requirement-item">
                                    <i class="fas fa-<?php echo is_writable('config') ? 'check-circle requirement-met' : 'times-circle requirement-not-met'; ?>"></i>
                                    Carpeta config con permisos de escritura
                                </div>
                            </div>
                            
                            <!-- Formulario de instalación -->
                            <form method="POST">
                                <h5 class="mb-4">
                                    <i class="fas fa-database me-2"></i>
                                    Configuración de Base de Datos
                                </h5>
                                
                                <div class="mb-3">
                                    <label for="db_host" class="form-label">Servidor de Base de Datos</label>
                                    <input type="text" class="form-control" id="db_host" name="db_host" 
                                           value="localhost" required>
                                    <div class="form-text">Generalmente "localhost" en hosting compartido</div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="db_name" class="form-label">Nombre de la Base de Datos *</label>
                                    <input type="text" class="form-control" id="db_name" name="db_name" 
                                           placeholder="biblioteca_tecba" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="db_user" class="form-label">Usuario de la Base de Datos *</label>
                                    <input type="text" class="form-control" id="db_user" name="db_user" 
                                           placeholder="root" required>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="db_pass" class="form-label">Contraseña de la Base de Datos</label>
                                    <input type="password" class="form-control" id="db_pass" name="db_pass" 
                                           placeholder="Dejar en blanco si no hay contraseña">
                                </div>
                                
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Importante:</strong> Asegúrate de haber importado el archivo SQL 
                                    con la estructura y datos de la base de datos antes de continuar.
                                </div>
                                
                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-rocket me-2"></i>
                                    Instalar Biblioteca TECBA
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
