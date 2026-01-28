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
    <title>Arturo Celestino Álvarez - inclusion</title>
    <link rel="stylesheet" href="../estilos/style.css">

</head>

<body>

    <header class="navbar-container" id="top">
        <div class="navbar-content">
            <div class="logo">
                <p>Arturo Celestino Álvarez</p>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="dashboard.php" class="nav-link" data-page="inicio">Inicio</a></li>
                    <li><a href="inclusion.php" class="nav-link">Inclusión</a></li>
                    <li><a href="recursos.php" class="nav-link" data-page="recursos">Recursos</a></li>
                    <li><a href="evaluacion.php" class="nav-link" data-page="evaluacion">Evaluación</a></li>
                    <li><a href="soporte_ayuda.php" class="nav-link active" data-page="evaluacion">Soporte y Ayuda</a></li>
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
            <h2 class="centrar_h2"> El módulo de ayuda o soporte, proporciona ayuda al usuario en cuanto a la utilización del software y la solución a los problemas comunes:</h2>
            <br>
            <ul>
                <li>Ofrece la información de la Guía Rápida y de las Preguntas frecuentes (FAQ).</li>
                <br>
                <li>Proporciona información de contacto y ayuda de soporte técnico.</li>
                <br>
                <li>Da consejos de uso para que se use el software de manera óptima.</li>
            </ul>
        </div>

        <div class="section-header">
            <h2 class="centrar_h2"> ¿Por qué este Software Educativo es tu mejor aliado en el aula? </h2>
            <p class="cuerpo_p">Entendemos que la labor docente es un reto constante de adaptación. Este software no es solo una plataforma de consulta, sino una herramienta diseñada para  Arturo Celestino Álvarez para transformar la educación inclusiva en un proceso ágil, estructurado y humano.</p>
            <br>
            <p class="cuerpo_p"><strong>Beneficios clave para tu práctica profesional:</strong></p>
            <ul>
                <li><strong>Optimización del Tiempo:</strong> Ya no necesitas buscar información en múltiples fuentes. Aquí tienes estrategias validadas, desde la modificación del aula hasta técnicas de comunicación, organizadas en un solo lugar</li>
                <li><strong>Reducción de la Incertidumbre:</strong> Al comprender profundamente el TEA y contar con pautas claras (como el uso de visuales y lenguaje conciso), disminuyes el estrés de no saber cómo actuar ante situaciones desafiantes.</li>
                <li><strong>Resultados Tangibles:</strong> El software te guía para crear un entorno predecible. Un aula organizada bajo estos pilares reduce la ansiedad de los estudiantes, mejorando significativamente el comportamiento y el enfoque del grupo completo.</li>
                <li><strong>Formación Auto gestionada:</strong> Con el Módulo de Evaluación, puedes medir tus propios conocimientos a tu ritmo, asegurándote de que estás aplicando las mejores prácticas pedagógicas de la actualidad.</li>
                <li><strong>Fomento de la Cohesión Grupal:</strong> Más que enseñar a un estudiante, este software te da las herramientas para sensibilizar a todo el grupo, creando una cultura de respeto que facilita tu gestión del aula.</li>
            </ul>
            <br>
            <p class="cuerpo_p">Este software no viene a darte más trabajo, viene a darte mejores herramientas para que tu vocación de enseñar llegue a todos los estudiantes por igual, sin dejar a nadie atrás.</p>
        </div>
        
        <div class="section-header">
            <h2 class="centrar_h2">Una frase para destacar:</h2>
            <br>
            <p class="cuerpo_p"><I>"Un docente preparado no solo enseña, transforma entornos. Este software es el puente entre la teoría de la inclusión y la realidad de tu aula."</I></p>
        </div>

        <div class="section-header">
            <h2 class="centrar_h2">Preguntas Frecuentes (FAQ) Sobre el uso del Software</h2>
            <br>
            <ol>
                <li><strong>¿Cómo puedo acceder a los videos de apoyo mencionados en el texto?</strong> En los módulos de "Inclusión" y "Comunicación", encontrarás enlaces en color azul. Al hacer clic en ellos (como el de "Mi terapia con Ximena"), el sistema te redirigirá automáticamente al recurso multimedia externo.</li>
                <li><strong>¿El software guarda mi progreso en las lecturas?</strong> Sí, la barra de navegación superior te permite moverte entre secciones. El sistema marcará visualmente los módulos que ya has visitado para que retomes tu formación donde la dejaste.</li>
            </ol>
        </div>

        <div class="section-header">
            <h2 class="centrar_h2">Sobre la Aplicación Pedagógica</h2>
            <br>
            <ol>
                <li><strong>¿Las estrategias de "Modificación del Ambiente" sirven para todo el grupo?</strong> ¡Absolutamente! Aunque están diseñadas para niños con TEA, la reducción de ruidos, la iluminación suave y los apoyos visuales benefician a todos los estudiantes, creando un aula más calma y organizada para todos.</li>
            </ol>
        </div>
        
        <div class="section-header">
            <h2 class="centrar_h2">Sobre la Evaluación</h2>
            <br>
            <ol>
                <li><strong>¿Qué pasa si repruebo el Quiz en el módulo de Evaluación?</strong> No te preocupes, el quiz es una herramienta de aprendizaje, no de castigo. Puedes repetirlo las veces que sea necesario. El software te mostrará una justificación en cada respuesta para que comprendas el concepto correcto.</li>
            </ol>
        </div>

        <div class="section-header">
            <h2 class="centrar_h2">Soporte Técnico</h2>
            <br>
            <ol>
                <li><strong>¿A quién contacto si un enlace no funciona o el software se traba?</strong> En la parte inferior de la pantalla (Footer), tienes la sección "Ponte en contacto". Allí encontrarás el correo electrónico institucional y el número de teléfono de soporte técnico.</li>
            </ol>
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