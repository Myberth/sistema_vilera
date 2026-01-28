<?php
session_start();

if (!isset($_SESSION['nombre']) || $_SESSION['tipo_usuario'] != 'regular') {
    header("Location: ../index.php");
    exit();
}

// conexion a BD
include_once "../modelo/conexion.php";

// consulta para videos
$tabla_video = "SELECT * FROM `videos_educativos`";

// consulta para archivos
$tabla_archivos = "SELECT * FROM `materiales_pdf`";
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arturo Celestino Álvarez - recursos</title>
    <link rel="stylesheet" href="../estilos/style.css">
    <style>
        /* Estilos para el modal de video */
        .video-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.9);
            z-index: 10000;
            justify-content: center;
            align-items: center;
        }

        .video-modal.active {
            display: flex;
        }

        .modal-content {
            position: relative;
            width: 80%;
            max-width: 800px;
            background: #000;
            border-radius: 10px;
            overflow: hidden;
        }

        .video-player {
            width: 100%;
            height: auto;
            max-height: 80vh;
            display: block;
        }

        .close-modal {
            position: absolute;
            top: 10px;
            right: 15px;
            color: white;
            font-size: 30px;
            font-weight: bold;
            cursor: pointer;
            background: rgba(0, 0, 0, 0.5);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 10001;
        }

        .close-modal:hover {
            background: rgba(0, 0, 0, 0.8);
        }

        .video-info {
            padding: 15px;
            background: #fff;
        }

        .video-info h3 {
            margin: 0 0 10px 0;
            color: #333;
        }

        .video-info p {
            margin: 0;
            color: #666;
            font-size: 14px;
        }

        /* Efecto hover para las miniaturas */
        .ventaja-item img.logo_recursos {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }

        .ventaja-item img.logo_recursos:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>

<body>
    <!-- <a href="#top" id="scroll-top" aria-label="Ir a la parte superior">↑</a> -->

    <!-- Modal para videos -->
    <div class="video-modal" id="videoModal">
        <div class="modal-content">
            <span class="close-modal" id="closeModal">&times;</span>
            <video controls class="video-player" id="modalVideo">
                Tu navegador no soporta la reproducción de videos.
            </video>
            <div class="video-info">
                <h3 id="videoTitle"></h3>
                <p id="videoDescription"></p>
            </div>
        </div>
    </div>

    <header class="navbar-container" id="top">
        <div class="navbar-content">
            <div class="logo">
                <p>Arturo Celestino Álvarez</p>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="dashboard.php" class="nav-link" data-page="inicio">Inicio</a></li>
                    <li><a href="inclusion.php" class="nav-link">Inclusión</a></li>
                    <li><a href="recursos.php" class="nav-link active" data-page="recursos">Recursos</a></li>
                    <li><a href="evaluacion.php" class="nav-link" data-page="evaluacion">Evaluación</a></li>
                    <li><a href="soporte_ayuda.php" class="nav-link" data-page="evaluacion">Soporte y Ayuda</a></li>
                </ul>
            </nav>
            <a href="../controlador/cerrar_sesion.php" class="btn btn-primary">Salir →</a>
        </div>
    </header>

    <section class="hero-section">
        <div class="carousel-container">
            <div class="carousel-slide">
                <img src="../img/imagen1.jpg" alt="Niño aprendiendo con software educativo">
                <div class="hero-text">
                    <h1>¡Aprende a tu ritmo!</h1>
                    <p>Descubre herramientas interactivas que hacen el aprendizaje divertido</p>
                    <!-- <a href="#" class="btn btn-secondary">Comienza →</a> -->
                </div>
            </div>
            <div class="carousel-slide">
                <img src="../img/imagen2.jpg" alt="Herramientas educativas para niños">
                <div class="hero-text">
                    <h1>Herramientas adaptativas</h1>
                    <p>Contenido personalizado según las necesidades de cada niño</p>
                    <!-- <a href="#" class="btn btn-secondary">Comienza →</a> -->
                </div>
            </div>
            <div class="carousel-slide">
                <img src="../img/imagen3.jpg" alt="Juegos educativos para autismo">
                <div class="hero-text">
                    <h1>Aprendizaje a través del juego</h1>
                    <p>Los juegos como herramienta didáctica para conceptos complejos</p>
                    <!-- <a href="#" class="btn btn-secondary">Comienza →</a> -->
                </div>
            </div>
            <div class="carousel-slide">
                <img src="../img/imagen4.jpg" alt="Desarrollo de habilidades sociales">
                <div class="hero-text">
                    <h1>Desarrollo de habilidades</h1>
                    <p>Fomentando la interacción y relación con el entorno</p>
                    <!-- <a href="#" class="btn btn-secondary">Comienza →</a> -->
                </div>
            </div>
        </div>
        <div class="carousel-controls">
            <span class="control-arrow prev">⟨</span>
            <span class="control-arrow next">⟩</span>
        </div>
        <div class="carousel-indicators">
            <span class="indicator active" data-slide="0"></span>
            <span class="indicator" data-slide="1"></span>
            <span class="indicator" data-slide="2"></span>
            <span class="indicator" data-slide="3"></span>
        </div>
    </section>

    <section class="ventajas-section">
        <div class="section-header">
            <h2>Explora y Aprende</h2>
            <p>A continuacion podras utilizar los recursos visuales para impulsar tu aprendisaje:</p>
        </div>
        <div class="section-header">
            <h2>Videos</h2>
        </div>

        <div class="ventajas-grid">
            <?php 
            $resultado = mysqli_query($conexion, $tabla_video); 
            while ($row = mysqli_fetch_assoc($resultado)) { 
                // Si no hay miniatura, usar una por defecto
                $thumbnail = !empty($row['ruta_thumbnail']) ? "../" . $row['ruta_thumbnail'] : "../img/libro.jpg";
                $videoPath = "../" . $row['ruta_archivo'];
                $titulo = htmlspecialchars($row['titulo']);
                $descripcion = htmlspecialchars($row['descripcion'] ?? '');
            ?>
                <div class="ventaja-item">
                    <!-- Miniatura del video - ahora abre modal -->
                    <img src="<?php echo $thumbnail; ?>" 
                         alt="<?php echo $titulo; ?>" 
                         class="logo_recursos"
                         data-video="<?php echo $videoPath; ?>"
                         data-title="<?php echo $titulo; ?>"
                         data-description="<?php echo $descripcion; ?>"
                         onclick="openVideoModal(this)">
                    <!-- titulo del video -->
                    <h3><?php echo $titulo; ?></h3>
                </div>
            <?php }
            mysqli_free_result($resultado); ?>
        </div>
    </section>

    <section class="ventajas-section">
        <div class="section-header">
            <h2>Plantillas</h2>
        </div>

        <div class="ventajas-grid">
            <?php 
            $resultado = mysqli_query($conexion, $tabla_archivos);
            while ($row = mysqli_fetch_assoc($resultado)) { 
                // Si no hay portada, usar una por defecto
                $portada = !empty($row['ruta_portada']) ? "../" . $row['ruta_portada'] : "../img/libro.jpg";
                $pdfPath = "../" . $row['ruta_archivo'];
                $titulo = htmlspecialchars($row['titulo']);
            ?>
                <div class="ventaja-item">
                    <a href="<?php echo $pdfPath; ?>" download>
                        <img src="<?php echo $portada; ?>" 
                             alt="<?php echo $titulo; ?>" 
                             class="logo_recursos">
                    </a>
                    <h3><?php echo $titulo; ?></h3>
                </div>
            <?php }
            mysqli_free_result($resultado); ?>
        </div>
    </section>

    <footer class="main-footer">
        <div class="footer-content">
            <div class="footer-group contact-info">
                <h3>Ponte en contacto</h3>
                <p>📍 3302 San Juan de los Morros Venezuela</p>
                <p>📞 02468967534</p>
                <p>📧 leonicamenca@example.com</p>
                <div class="social-links">
                    <a href="#" aria-label="Twitter">🕊️</a>
                    <a href="#" aria-label="Facebook">📘</a>
                    <a href="#" aria-label="Instagram">📸</a>
                    <a href="#" aria-label="LinkedIn">🔗</a>
                </div>
            </div>

            <div class="footer-group quick-links">
                <h3>Links Rápidos</h3>
                <ul>
                    <li><a href="dashboard.php">» Inicio</a></li>
                    <li><a href="recursos.php">» Recursos</a></li>
                    <li><a href="actividad.php">» Actividades</a></li>
                </ul>
            </div>

            <div class="footer-group footer-logo">
            </div>
        </div>
        <div class="copyright">
            <p>© 2025 Arturo Celestino Álvarez</p>
        </div>
    </footer>

    <script>
        // Funcionalidad del modal de video
        function openVideoModal(element) {
            const videoPath = element.getAttribute('data-video');
            const videoTitle = element.getAttribute('data-title');
            const videoDescription = element.getAttribute('data-description');
            
            const modal = document.getElementById('videoModal');
            const videoPlayer = document.getElementById('modalVideo');
            const titleElement = document.getElementById('videoTitle');
            const descriptionElement = document.getElementById('videoDescription');
            
            // Configurar el video
            videoPlayer.src = videoPath;
            videoPlayer.load();
            
            // Configurar información
            titleElement.textContent = videoTitle;
            descriptionElement.textContent = videoDescription || 'Sin descripción disponible';
            
            // Mostrar modal
            modal.classList.add('active');
            
            // Reproducir automáticamente (opcional)
            // videoPlayer.play();
        }

        function closeVideoModal() {
            const modal = document.getElementById('videoModal');
            const videoPlayer = document.getElementById('modalVideo');
            
            // Detener el video
            videoPlayer.pause();
            videoPlayer.currentTime = 0;
            
            // Ocultar modal
            modal.classList.remove('active');
        }

        // Event listeners para el modal
        document.getElementById('closeModal').addEventListener('click', closeVideoModal);
        
        // Cerrar modal al hacer clic fuera del contenido
        document.getElementById('videoModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeVideoModal();
            }
        });

        // Cerrar modal con tecla ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeVideoModal();
            }
        });

        // El resto del código del carrusel se mantiene igual
        document.addEventListener('DOMContentLoaded', () => {
            // Navegación activa
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', (e) => {
                    navLinks.forEach(l => l.classList.remove('active'));
                    e.target.classList.add('active');
                    console.log('Página activa:', e.target.getAttribute('data-page'));
                });
            });

            // Carrusel de imágenes
            const carouselContainer = document.querySelector('.carousel-container');
            const slides = document.querySelectorAll('.carousel-slide');
            const indicators = document.querySelectorAll('.indicator');
            const prevButton = document.querySelector('.control-arrow.prev');
            const nextButton = document.querySelector('.control-arrow.next');

            let currentSlide = 0;
            const slideCount = slides.length;
            let slideInterval;

            function showSlide(index) {
                if (index < 0) {
                    currentSlide = slideCount - 1;
                } else if (index >= slideCount) {
                    currentSlide = 0;
                } else {
                    currentSlide = index;
                }

                carouselContainer.style.transform = `translateX(-${currentSlide * 100}%)`;
                indicators.forEach((indicator, i) => {
                    indicator.classList.toggle('active', i === currentSlide);
                });
            }

            function nextSlide() {
                showSlide(currentSlide + 1);
            }

            function prevSlide() {
                showSlide(currentSlide - 1);
            }

            function startCarousel() {
                slideInterval = setInterval(nextSlide, 5000);
            }

            function stopCarousel() {
                clearInterval(slideInterval);
            }

            nextButton.addEventListener('click', () => {
                stopCarousel();
                nextSlide();
                startCarousel();
            });

            prevButton.addEventListener('click', () => {
                stopCarousel();
                prevSlide();
                startCarousel();
            });

            indicators.forEach(indicator => {
                indicator.addEventListener('click', (e) => {
                    stopCarousel();
                    const slideIndex = parseInt(e.target.getAttribute('data-slide'));
                    showSlide(slideIndex);
                    startCarousel();
                });
            });

            carouselContainer.addEventListener('mouseenter', stopCarousel);
            carouselContainer.addEventListener('mouseleave', startCarousel);

            startCarousel();
        });
    </script>
</body>

</html>