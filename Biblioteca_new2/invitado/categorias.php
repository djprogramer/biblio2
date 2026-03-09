<?php
session_start();
require_once '../includes/functions.php';

// Si ya está logueado, redirigir al dashboard
if (isset($_SESSION['usuario_id'])) {
    redirect('../index.php');
}

$pageTitle = 'Categorías - Invitado';
require_once '../includes/header_invitado.php';
?>

<div class="categorias-invitado-container">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="categorias-header">
                    <h2><i class="fas fa-list me-3"></i>Categorías de Libros</h2>
                    <p class="text-muted">Explora nuestras categorías disponibles. Para ver los libros, regístrate en nuestra plataforma.</p>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <?php
            // Categorías de ejemplo - deberías obtener estas de la base de datos
            $categorias = [
                ['id' => 1, 'nombre' => 'Programación', 'icono' => 'fas fa-code', 'descripcion' => 'Libros de programación y desarrollo', 'color' => '#007bff'],
                ['id' => 2, 'nombre' => 'Diseño', 'icono' => 'fas fa-palette', 'descripcion' => 'Diseño gráfico y UX/UI', 'color' => '#28a745'],
                ['id' => 3, 'nombre' => 'Negocios', 'icono' => 'fas fa-briefcase', 'descripcion' => 'Administración y gestión empresarial', 'color' => '#ffc107'],
                ['id' => 4, 'nombre' => 'Ciencias', 'icono' => 'fas fa-flask', 'descripcion' => 'Ciencias naturales y aplicadas', 'color' => '#17a2b8'],
                ['id' => 5, 'nombre' => 'Matemáticas', 'icono' => 'fas fa-calculator', 'descripcion' => 'Matemáticas y estadística', 'color' => '#6f42c1'],
                ['id' => 6, 'nombre' => 'Literatura', 'icono' => 'fas fa-book', 'descripcion' => 'Literatura y escritura creativa', 'color' => '#e83e8c'],
                ['id' => 7, 'nombre' => 'Historia', 'icono' => 'fas fa-landmark', 'descripcion' => 'Historia y ciencias sociales', 'color' => '#fd7e14'],
                ['id' => 8, 'nombre' => 'Tecnología', 'icono' => 'fas fa-microchip', 'descripcion' => 'Tecnología e innovación', 'color' => '#20c997']
            ];
            
            foreach ($categorias as $categoria) {
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="categoria-card-invited" onclick="showGuestMessage()">
                    <div class="categoria-icon" style="background-color: <?php echo $categoria['color']; ?>;">
                        <i class="<?php echo $categoria['icono']; ?>"></i>
                    </div>
                    <div class="categoria-content">
                        <h5><?php echo htmlspecialchars($categoria['nombre']); ?></h5>
                        <p class="text-muted"><?php echo htmlspecialchars($categoria['descripcion']); ?></p>
                        <div class="categoria-stats">
                            <span class="badge bg-secondary">
                                <i class="fas fa-lock me-1"></i>
                                Solo vistas
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
        
        <div class="row mt-5">
            <div class="col-12">
                <div class="upgrade-section">
                    <div class="text-center">
                        <h3><i class="fas fa-lock me-2"></i>Desbloquea Todo el Contenido</h3>
                        <p class="lead">Regístrate ahora para acceder a todos los libros de nuestras categorías</p>
                        <div class="d-flex gap-3 justify-content-center mt-4">
                            <a href="https://api.whatsapp.com/send?phone=59167408813&text=Hola%20TECBA,%20solicito%20m%C3%A1s%20informaci%C3%B3n%20de%20sus%20carreras.%20Mi%20nombre%20es" 
                               target="_blank" class="btn btn-primary btn-lg">
                                <i class="fab fa-whatsapp me-2"></i>
                                Más información
                            </a>
                            <a href="../invitado.php" class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-arrow-left me-2"></i>
                                Volver
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Estilos para categorías de invitados */
.categorias-invitado-container {
    background: linear-gradient(135deg, 
        rgba(255, 113, 0, 0.05) 0%, 
        rgba(255, 255, 255, 0.95) 50%, 
        rgba(255, 113, 0, 0.02) 100%);
    min-height: 100vh;
    padding: 2rem 0;
}

.categorias-header {
    text-align: center;
    margin-bottom: 3rem;
}

.categorias-header h2 {
    color: rgb(255, 113, 0);
    font-weight: 700;
    margin-bottom: 1rem;
}

.categoria-card-invited {
    background: white;
    border-radius: 15px;
    padding: 1.5rem;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    cursor: pointer;
    border: 1px solid rgba(255, 113, 0, 0.1);
    height: 100%;
}

.categoria-card-invited:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(255, 113, 0, 0.15);
    border-color: rgba(255, 113, 0, 0.3);
}

.categoria-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    color: white;
    font-size: 1.5rem;
    transition: transform 0.3s ease;
}

.categoria-card-invited:hover .categoria-icon {
    transform: scale(1.1);
}

.categoria-content h5 {
    color: rgb(255, 113, 0);
    font-weight: 600;
    margin-bottom: 0.5rem;
    text-align: center;
}

.categoria-content p {
    font-size: 0.9rem;
    color: #666;
    margin-bottom: 1rem;
    text-align: center;
    min-height: 40px;
}

.categoria-stats {
    text-align: center;
}

.upgrade-section {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 15px;
    padding: 3rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    border: 2px solid rgba(255, 113, 0, 0.2);
}

.upgrade-section h3 {
    color: rgb(255, 113, 0);
    font-weight: 700;
    margin-bottom: 1rem;
}

.btn-primary {
    background: rgb(255, 113, 0);
    border-color: rgb(255, 113, 0);
}

.btn-primary:hover {
    background: rgb(220, 90, 0);
    border-color: rgb(220, 90, 0);
    transform: translateY(-2px);
}

/* Animaciones */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes logoFloat {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

.login-logo {
    animation: logoFloat 3s ease-in-out infinite;
}

.login-logo:hover {
    animation-play-state: paused;
}

.categoria-card-invited {
    animation: fadeInUp 0.6s ease-out;
}

/* Responsive */
@media (max-width: 768px) {
    .categorias-invitado-container {
        padding: 1rem 0;
    }
    
    .categoria-card-invited {
        margin-bottom: 1rem;
    }
    
    .upgrade-section {
        padding: 2rem 1rem;
    }
}
</style>

<!-- Script para mensaje emergente -->
<script>
function showGuestMessage() {
    // Crear modal
    const modal = document.createElement('div');
    modal.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: fadeIn 0.3s ease;
    `;
    
    const modalContent = document.createElement('div');
    modalContent.style.cssText = `
        background: white;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        max-width: 400px;
        width: 90%;
        text-align: center;
        animation: slideInUp 0.3s ease;
    `;
    
    modalContent.innerHTML = `
        <h3 style="color: rgb(255, 113, 0); margin-bottom: 1rem;">
            <i class="fas fa-lock me-2"></i>
            Acceso Restringido
        </h3>
        <p style="color: #666; margin-bottom: 1.5rem; line-height: 1.6;">
            Para ver los libros de esta categoría, solicita más información.
            Contáctanos directamente para conocer nuestras opciones de acceso.
        </p>
        <div style="display: flex; gap: 1rem; justify-content: center;">
            <a href="https://api.whatsapp.com/send?phone=59167408813&text=Hola%20TECBA,%20solicito%20m%C3%A1s%20informaci%C3%B3n%20de%20sus%20carreras.%20Mi%20nombre%20es" 
               target="_blank" 
               style="background: #25D366; color: white; border: none; 
                      padding: 10px 20px; border-radius: 8px; cursor: pointer; text-decoration: none; display: inline-block;">
                <i class="fab fa-whatsapp me-2"></i>
                Más información
            </a>
            <button onclick="this.closest('.modal').remove()" 
                    style="background: #6c757d; color: white; border: none; 
                           padding: 10px 20px; border-radius: 8px; cursor: pointer;">
                <i class="fas fa-times me-2"></i>
                Cerrar
            </button>
        </div>
    `;
    
    modal.appendChild(modalContent);
    modal.className = 'modal';
    document.body.appendChild(modal);
    
    // Cerrar al hacer clic fuera del contenido
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.remove();
        }
    });
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideInUp {
    from { 
        opacity: 0;
        transform: translateY(30px);
    }
    to { 
        opacity: 1;
        transform: translateY(0);
    }
}
</script>

<?php require_once '../includes/footer_simple.php'; ?>
