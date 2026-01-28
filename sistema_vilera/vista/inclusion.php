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
                    <li><a href="inclusion.php" class="nav-link active">Inclusión</a></li>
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
            <h2 class="centrar_h2"> Estrategia pedagógica inclusiva <br> para la enseñanza de niños con TEA</h2>
            <p class="cuerpo_p">La educación inclusiva se fundamenta en la aceptación y el respeto hacia la diversidad en el aula, especialmente en el caso de niños con Trastorno del Espectro Autista (TEA). La implementación de estrategias pedagógicas inclusivas permite a estos estudiantes participar activamente en su proceso de aprendizaje, favoreciendo su desarrollo social, emocional y académico. A continuación, se presentan varias estrategias prácticas que los docentes pueden utilizar para fomentar un entorno educativo accesible y adaptado a las necesidades de niños con TEA.</p>
        </div>

        <div class="section-header">
            <h2 class="centrar_h2"> Comprensión del TEA </h2>
            <p class="cuerpo_p">Es fundamental que los educadores comprendan las características y variabilidad del TEA. Este trastorno puede manifestarse de diversas maneras, afectando la comunicación, la interacción social y la conducta. Conocer a fondo estas características permite a los docentes adaptar su enfoque y ser más receptivos a las necesidades individuales de sus alumnos.</p>
            <br>
            <a href="https://riseupforautism.com/es/blog/autism-levels-and-types">Comprender los tipos y niveles de autismo</a>
        </div>

        <div class="section-header">
            <h2 class="centrar_h2"> Modificación del ambiente físico </h2>
            <p class="cuerpo_p">El entorno físico del aula puede tener un impacto significativo en la concentración y el comportamiento de los estudiantes con TEA. Algunas estrategias incluyen:</p>
            <br>
            <ul>
                <li>Espacios de aprendizaje definidos: Crear áreas específicas para diferentes actividades (lectura, trabajo en grupo, juego) ayuda a los niños a comprender lo que se espera de ellos en cada momento.</li>
                <br>
                <li>Reducción de estímulos: Minimizar ruidos innecesarios y usar iluminación suave ayuda a los niños con TEA a mantener la atención y reducir la ansiedad.</li>
                <br>
                <li>Visuales: Utilizar apoyos visuales como pictogramas, horarios visuales y etiquetas para objetos dentro del aula facilita la comprensión de las rutinas diarias.</li>
            </ul>
            <br>
            <a href="https://www.redcenit.com/pautas-de-modificacion-ambiental-para-ninos-con-autismo">Pautas de modificación ambiental para niños con autismo</a>
        </div>

        <div class="section-header">
            <h2 class="centrar_h2"> Comunicación efectiva </h2>
            <p class="cuerpo_p">La comunicación es un aspecto clave en la educación de niños con TEA. Las estrategias a aplicar incluyen:</p>
            <br>
            <ul>
                <li>Lenguaje claro y conciso: Usar frases simples y directas para facilitar la comprensión. Evitar el uso de metáforas o expresiones idiomáticas que puedan ser confusas.</li>
                <br>
                <li>Apoyos visuales: Incorporar imágenes y gráficos que complementen la información verbal, facilitando así la comprensión de conceptos.</li>
                <br>
                <li>Modelado de habilidades comunicativas: Enseñar explícitamente habilidades sociales y comunicativas mediante juegos de rol y dramatizaciones que permitan la práctica en un entorno seguro.</li>
            </ul>
            <br>
            <!-- <h3> Estimulemos el lenguaje: Autismo l ACTIVIDADES DE LENGUAJE </h3> -->
            <br>
            <a href="https://www.youtube.com/watch?v=hY-Vg5QjjIQ">Lenguaje y comunicación en niños con #TEA</a>
            <br>
            <a href="https://www.youtube.com/watch?v=23KU2vQ-sQI">Estimulemos el lenguaje: Autismo l ACTIVIDADES DE LENGUAJE l Mi terapia con Ximena</a>
        </div>

        <div class="section-header">
            <h2 class="centrar_h2"> Fomento de la inclusión social </h2>
            <p class="cuerpo_p">Promover un ambiente social inclusivo es esencial para el desarrollo integral del niño con TEA. Esto se puede lograr mediante: </p>
            <br>
            <ul>
                <li>Actividades colaborativas: Fomentar la integración mediante tareas en grupo que permitan a los niños interactuar y colaborar, aunque sean en papeles de diferentes niveles de participación.</li>
                <br>
                <li>Educar a los compañeros: Sensibilizar a los compañeros sobre las características del TEA y crear una cultura de respeto y aceptación dentro del aula.</li>
                <br>
                <li>Juegos y dinámicas grupales: Incorporar actividades lúdicas que fomenten la interacción social y la cohesión grupal, permitiendo que los estudiantes se conozcan en un contexto menos formal.</li>
            </ul>

        </div>

        <div class="section-header">
            <h3> Conclusión - Estrategias pedagógicas inclusivas para la enseñanza de niños con TEA </h3>
            <p class="cuerpo_p">Al implementar estrategias pedagógicas inclusivas, los docentes pueden crear un ambiente de aprendizaje positivo y accesible para todos los niños con TEA. </p>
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