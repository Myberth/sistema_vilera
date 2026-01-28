<?php
session_start();

if (!isset($_SESSION['nombre']) || $_SESSION['tipo_usuario'] != 'regular') {
  header("Location: ../index.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arturo Celestino Álvarez - Inicio</title>
    <link rel="stylesheet" href="../estilos/style.css">

</head>

<body>
    <!-- <a href="#top" id="scroll-top" aria-label="Ir a la parte superior">↑</a> -->

    <header class="navbar-container" id="top">
        <div class="navbar-content">
            <div class="logo">
                <p>Arturo Celestino Álvarez</p>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="dashboard.php" class="nav-link active" data-page="inicio">Inicio</a></li>
                    <li><a href="inclusion.php" class="nav-link" >Inclusión</a></li>
                    <li><a href="recursos.php" class="nav-link" data-page="recursos">Recursos</a></li>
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
            <h2>Ventajas de los softwares educativos <br> para niños con autismo</h2>
            <p>Los softwares educativos pueden ser herramientas muy valiosas para apoyar el aprendizaje y desarrollo de niños con Trastorno del Espectro Autista (TEA). Aquí te detallo algunas de las principales ventajas:</p>
        </div>
        <div class="ventajas-grid">

            <div class="ventaja-item">
                <span class="icon icon-circle icon-red">♿</span>
                <h3>Accesibilidad y Flexibilidad</h3>
                <p>Los softwares educativos están disponibles en múltiples dispositivos, lo que permite utilizarlos en casa, en la escuela o en terapia.</p>
            </div>

            <div class="ventaja-item">
                <span class="icon icon-circle icon-green">🧩</span>
                <h3>Juegos como herramienta Didáctica</h3>
                <p>Son una forma efectiva de enseñar conceptos complejos de manera divertida.</p>
            </div>

            <div class="ventaja-item">
                <span class="icon icon-circle icon-yellow">🏠</span>
                <h3>Habilidades Sociales</h3>
                <p>Estas herramientas y aplicaciones están diseñadas para incitar a los niños a interactuar y relacionarse mejor con su entorno.</p>
            </div>

            <div class="ventaja-item">
                <span class="icon icon-circle icon-blue">💡</span>
                <h3>Aprendizaje Personalizado y adaptativo</h3>
                <p>Los softwares educativos permiten personalizar el aprendizaje según las necesidades específicas de cada niño.</p>
            </div>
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
                    <li><a href="#">» Clases</a></li>
                    <li><a href="#">» Profesores</a></li>
                    <li><a href="#">» Estudiantes</a></li>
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
        document.addEventListener('DOMContentLoaded', () => {
            // Navegación activa
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', (e) => {
                    //e.preventDefault();
                    navLinks.forEach(l => l.classList.remove('active'));
                    e.target.classList.add('active');
                    console.log('Página activa:', e.target.getAttribute('data-page'));
                });
            });

            // Botón de scroll
            const scrollTopButton = document.getElementById('scroll-top');
            window.onscroll = function() {
                if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
                    scrollTopButton.style.display = "block";
                } else {
                    scrollTopButton.style.display = "none";
                }
            };

            // Carrusel de imágenes
            const carouselContainer = document.querySelector('.carousel-container');
            const slides = document.querySelectorAll('.carousel-slide');
            const indicators = document.querySelectorAll('.indicator');
            const prevButton = document.querySelector('.control-arrow.prev');
            const nextButton = document.querySelector('.control-arrow.next');
            
            let currentSlide = 0;
            const slideCount = slides.length;
            let slideInterval;

            // Función para mostrar una diapositiva específica
            function showSlide(index) {
                // Asegurarse de que el índice esté dentro de los límites
                if (index < 0) {
                    currentSlide = slideCount - 1;
                } else if (index >= slideCount) {
                    currentSlide = 0;
                } else {
                    currentSlide = index;
                }
                
                // Mover el carrusel
                carouselContainer.style.transform = `translateX(-${currentSlide * 100}%)`;
                
                // Actualizar indicadores
                indicators.forEach((indicator, i) => {
                    indicator.classList.toggle('active', i === currentSlide);
                });
            }

            // Función para avanzar al siguiente slide
            function nextSlide() {
                showSlide(currentSlide + 1);
            }

            // Función para retroceder al slide anterior
            function prevSlide() {
                showSlide(currentSlide - 1);
            }

            // Iniciar el carrusel automático
            function startCarousel() {
                slideInterval = setInterval(nextSlide, 5000); // Cambia cada 5 segundos
            }

            // Detener el carrusel automático
            function stopCarousel() {
                clearInterval(slideInterval);
            }

            // Event listeners para controles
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

            // Event listeners para indicadores
            indicators.forEach(indicator => {
                indicator.addEventListener('click', (e) => {
                    stopCarousel();
                    const slideIndex = parseInt(e.target.getAttribute('data-slide'));
                    showSlide(slideIndex);
                    startCarousel();
                });
            });

            // Pausar carrusel al pasar el ratón
            carouselContainer.addEventListener('mouseenter', stopCarousel);
            carouselContainer.addEventListener('mouseleave', startCarousel);

            // Iniciar el carrusel
            startCarousel();
        });
    </script>
</body>

</html>