<?php
session_start();
// ID del usuario 
$id_usuario =  $_SESSION['id'];

if (!isset($_SESSION['nombre']) || $_SESSION['tipo_usuario'] != 'regular') {
    header("Location: ../index.php");
    exit();
}

// Definir las preguntas y respuestas (se mantiene igual para la visualización)
$areas_preguntas = [
    'A' => [
        'titulo' => 'Área A: Modificación del Ambiente físico (Sensorial y Estructural)',
        'preguntas' => [
            [
                'texto' => '¿Has adaptado la iluminación o reducido los niveles de ruido en áreas específicas?',
                'respuestas' => ['Ya lo aplico', 'Lo tengo planificado', 'Por explorar']
            ],
            [
                'texto' => '¿El aula cuenta con una agenda visual (pictogramas/horarios)?',
                'respuestas' => ['Ya lo aplico', 'Lo tengo planificado', 'Por explorar']
            ],
            [
                'texto' => '¿Existen zonas de "descanso sensorial" o refugio para momentos de sobre carga?',
                'respuestas' => ['Ya lo aplico', 'Lo tengo planificado', 'Por explorar']
            ]
        ]
    ],
    'B' => [
        'titulo' => 'Área B: Comunicación Efectiva',
        'preguntas' => [
            [
                'texto' => 'Utilizo frases simples, directas y evito el lenguaje figurado o sarcasmos.',
                'respuestas' => ['Ya lo aplico', 'Lo tengo planificado', 'Por explorar']
            ],
            [
                'texto' => 'Anticipo verbalmente y visualmente los cambios de actividad o transiciones.',
                'respuestas' => ['Ya lo aplico', 'Lo tengo planificado', 'Por explorar']
            ],
            [
                'texto' => 'Brindo instrucciones paso a paso (secuenciadas) de forma escrita o visual.',
                'respuestas' => ['Ya lo aplico', 'Lo tengo planificado', 'Por explorar']
            ]
        ]
    ],
    'C' => [
        'titulo' => 'Área C: Inclusión social y metodológica',
        'preguntas' => [
            [
                'texto' => 'Tengo asignadas actividades colaborativas con roles específicos para cada niño.',
                'respuestas' => ['Ya lo aplico', 'Lo tengo planificado', 'Por explorar']
            ],
            [
                'texto' => 'Utilizo "historias sociales" o guiones para explicar situaciones sociales nuevas.',
                'respuestas' => ['Ya lo aplico', 'Lo tengo planificado', 'Por explorar']
            ],
            [
                'texto' => 'Fomento el apoyo entre pares (sistema de "compañero tutor").',
                'respuestas' => ['Ya lo aplico', 'Lo tengo planificado', 'Por explorar']
            ]
        ]
    ]
];

// Definir las preguntas del quiz
$quiz_preguntas = [
    1 => [
        'texto' => 'Según el módulo de "Modificación de ambiente físico" ¿Qué beneficio tiene la creación de espacios de aprendizaje definido (lectura, trabajos en grupo, juego)?',
        'opciones' => [
            'A' => 'Eliminar por completo la necesidad de usar apoyos visuales',
            'B' => 'Fomenta que el niño ignore al docente.',
            'C' => 'Permite que el docente tenga más espacio libre en el centro del aula.',
            'D' => 'Ayuda a los niños a comprender que se espera de ellos en cada momento'
        ],
        'correcta' => 'D'
    ],
    2 => [
        'texto' => 'Dentro de la "Comunicación efectiva", ¿Cuál es una recomendación clave al usar lenguaje verbal con los niños con TEA?',
        'opciones' => [
            'A' => 'Utilizar metáforas y modismo para enriquecer su vocabulario',
            'B' => 'Hablar siempre en un tono de voz muy alto para asegurar la atención.',
            'C' => 'Usar frases simples y directas para facilitar la comprensión.',
            'D' => 'Usar frases largas y explicaciones detalladas para evitar dudas'
        ],
        'correcta' => 'C'
    ],
    3 => [
        'texto' => 'El software menciona la reducción de estímulos como estrategia ambiental. ¿Cuál es el objetivo principal de esta medida?',
        'opciones' => [
            'A' => 'Minimizar ruidos innecesarios e iluminación fuerte para reducir la ansiedad.',
            'B' => 'Que los compañeros de clase no puedan hablar en ningún momento.',
            'C' => 'Hacer que el aula parezca un lugar serio y estrictamente académico.',
            'D' => 'Impedir que el niño interactúe con cualquier material didáctico.'
        ],
        'correcta' => 'A'
    ],
    4 => [
        'texto' => 'En el apartado de "fomento de la inclusión social", ¿cuál es una actividad sugerida para integrar al niño mediante la colaboración?',
        'opciones' => [
            'A' => 'Asignar al niño con TEA tareas de limpieza mientras los demás juegan.',
            'B' => 'Realizar tareas en un grupo que permitan diferentes niveles de participación.',
            'C' => 'Separar físicamente al estudiante del resto del grupo durante las dinámicas.',
            'D' => 'Exigir que todos los niños realicen exactamente la misma acción al mismo tiempo.'
        ],
        'correcta' => 'B'
    ],
    5 => [
        'texto' => 'De acuerdo con el texto sobre "Educar a los compañeros" ¿cuál es el propósito de sensibilizarlos sobre el TEA?',
        'opciones' => [
            'A' => 'Crea una cultura de respeto y aceptación dentro del aula.',
            'B' => 'Lograr que los compañeros haga todo el trabajo escolar del alumno.',
            'C' => 'Identificar quienes son los alumnos que no quieren estar con él.',
            'D' => 'Que los compañeros puedan calificar el comportamiento de un niño con TEA.'
        ],
        'correcta' => 'A'
    ],
    6 => [
        'texto' => 'Un docente dice a un estudiante con TEA: "Échale un ojo a tus compañeros para ver qué hacen". El estudiante se acerca y se acerca a la cara de sus compañeros. ¿Qué concepto explica este comportamiento?',
        'opciones' => [
            'A' => 'Literalidad en la interpretación del lenguaje.',
            'B' => 'Conducta desafiante intencional.',
            'C' => 'Déficit de atención.',
            'D' => 'Búsqueda de interacción social táctil.'
        ],
        'correcta' => 'A'
    ],
    7 => [
        'texto' => '¿Por qué se recomienda el uso de una agenda visual incluso si el estudiante tiene un buen nivel de lenguaje verbal?',
        'opciones' => [
            'A' => 'Porque es más decorativo para el aula.',
            'B' => 'Porque así el docente no tiene que hablar.',
            'C' => 'Para que los padres vean que se trabaja.',
            'D' => 'Porque la información visual es más penetrante y reduce la carga cognitiva.'
        ],
        'correcta' => 'D'
    ],
    8 => [
        'texto' => 'Estas explicando "Aprendizaje sin error" para enseñar a un Niño a Lavarse las manos. ¿Qué debes hacer si ves que va a tomar el jabón antes de abrir el grifo (si el paso 1 es abrir el grifo).',
        'opciones' => [
            'A' => 'Dejar que lo haga mal y luego decirle «así no»',
            'B' => 'Intervenir físicamente o verbalmente justo antes para guiar su mano al grifo.',
            'C' => 'Preguntarle: ¿Estás seguro de que eso va primero?',
            'D' => 'Apagar la luz del baño.'
        ],
        'correcta' => 'B'
    ],
    9 => [
        'texto' => 'Al dar una instrucción, el docente dice: ¿Podrías sentarte y sacar tus cosas?, ¿Por qué esta frase podría ser confusa para un niño con TEA?',
        'opciones' => [
            'A' => 'Porque utiliza un lenguaje figurado y metáforas complejas',
            'B' => 'El tono del docente es demasiado suave',
            'C' => 'Porque es una instrucción indirecta que el niño puede interpretar como una opción en lugar que una orden',
            'D' => 'La instrucción es demasiado corta para ser comprendida'
        ],
        'correcta' => 'C'
    ],
    10 => [
        'texto' => 'Un estudiante con TEA parece abrumado durante la transición de la clase de matemáticas al recreo. ¿Qué herramienta de estructuración sería la más efectiva para reducir su ansiedad en ese momento?',
        'opciones' => [
            'A' => 'Permitir que el estudiante se quede en el aula solo durante todo el recreo',
            'B' => 'Una agenda visual con pictogramas que muestre la secuencia de actividades.',
            'C' => 'Darle una explicación verbal detallada sobre por qué es importante el recreo.',
            'D' => 'Pedirle a un compañero que lo tome de la mano y lo guíe hacia afuera.'
        ],
        'correcta' => 'B'
    ]
];

// Contar total de preguntas de la evaluación
$total_preguntas = 0;
foreach ($areas_preguntas as $area) {
    $total_preguntas += count($area['preguntas']);
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arturo Celestino Álvarez - Evaluación</title>
    <link rel="stylesheet" href="../estilos/style.css">
    <style>
        /* Estilos específicos para la evaluación (se mantienen igual) */
        .evaluation-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .area-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            border-left: 5px solid var(--primary-color);
        }

        .area-title {
            color: #002e4d;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
        }

        .pregunta-container {
            display: none;
            background: white;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .pregunta-container.active {
            display: block;
        }

        .pregunta-texto {
            font-size: 1.2em;
            font-weight: 500;
            margin-bottom: 25px;
            color: #333;
            line-height: 1.5;
        }

        .respuestas-container {
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-width: 600px;
        }

        .respuesta-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .respuesta-item:hover {
            border-color: var(--primary-color);
            background-color: #fff8f0;
        }

        .respuesta-item.selected {
            border-color: var(--primary-color);
            background-color: #fff8f0;
        }

        .respuesta-radio {
            margin-right: 15px;
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .respuesta-texto {
            font-size: 1.em;
            color: #555;
            flex: 1;
        }

        .navigation-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }

        .btn-navigation {
            padding: 12px 30px;
            font-size: 1em;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-prev {
            background-color: #6c757d;
            color: white;
            border: none;
        }

        .btn-next {
            background-color: var(--primary-color);
            color: white;
            border: none;
        }

        .btn-submit {
            background-color: var(--secondary-color);
            color: white;
            border: none;
            display: none;
        }

        .btn-prev:hover,
        .btn-next:hover,
        .btn-submit:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .progress-container {
            margin-bottom: 30px;
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
        }

        .progress-text {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 0.9em;
            color: #666;
        }

        .progress-bar {
            height: 10px;
            background: #e0e0e0;
            border-radius: 5px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: var(--primary-color);
            width: 0%;
            transition: width 0.5s ease;
        }

        .current-area {
            font-size: 1.1em;
            font-weight: 500;
            color: var(--primary-color);
            margin-bottom: 5px;
        }

        .question-counter {
            font-size: 0.9em;
            color: #666;
        }

        .form-hidden {
            display: none;
        }

        /* Estilos específicos para el QUIZ */
        .quiz-container {
            display: none;
            background: white;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .quiz-container.active {
            display: block;
        }

        .quiz-title {
            color: #002e4d;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
        }

        .quiz-pregunta-texto {
            font-size: 1.2em;
            font-weight: 500;
            margin-bottom: 25px;
            color: #333;
            line-height: 1.5;
        }

        .quiz-opcion-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 8px;
        }

        .quiz-opcion-item:hover {
            border-color: var(--primary-color);
            background-color: #fff8f0;
        }

        .quiz-opcion-item.selected {
            border-width: 3px;
        }

        .quiz-opcion-item.correct {
            border-color: #28a745;
            background-color: #d4edda;
        }

        .quiz-opcion-item.incorrect {
            border-color: #dc3545;
            background-color: #f8d7da;
        }

        .quiz-opcion-radio {
            margin-right: 15px;
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .quiz-opcion-texto {
            font-size: 1em;
            color: #555;
            flex: 1;
        }

        .quiz-feedback {
            margin-top: 15px;
            padding: 15px;
            border-radius: 8px;
            display: none;
        }

        .quiz-feedback.correct {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }

        .quiz-feedback.incorrect {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }

        .quiz-navigation-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }

        .quiz-progress-container {
            margin-bottom: 30px;
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
        }

        .quiz-progress-text {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 0.9em;
            color: #666;
        }

        .quiz-progress-bar {
            height: 10px;
            background: #e0e0e0;
            border-radius: 5px;
            overflow: hidden;
        }

        .quiz-progress-fill {
            height: 100%;
            background: #28a745;
            width: 0%;
            transition: width 0.5s ease;
        }

        .quiz-result-container {
            display: none;
            background: white;
            border-radius: 8px;
            padding: 40px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .quiz-result-container.active {
            display: block;
        }

        .quiz-result-title {
            color: #002e4d;
            margin-bottom: 20px;
            font-size: 2em;
        }

        .quiz-score {
            font-size: 3em;
            font-weight: bold;
            color: var(--primary-color);
            margin: 20px 0;
        }

        .quiz-score-text {
            font-size: 1.2em;
            color: #666;
            margin-bottom: 30px;
        }

        .quiz-answers-summary {
            text-align: left;
            max-width: 800px;
            margin: 0 auto;
        }

        .quiz-answer-item {
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 8px;
            background: #f8f9fa;
        }

        .quiz-answer-item.correct {
            border-left: 5px solid #28a745;
        }

        .quiz-answer-item.incorrect {
            border-left: 5px solid #dc3545;
        }

        .disabled {
            pointer-events: none;
            opacity: 0.7;
        }
        
        .quiz-submit-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
            text-align: center;
        }
        
        .quiz-final-message {
            margin-bottom: 20px;
            font-size: 1.1em;
            color: #666;
        }

        /* Estilos para el resumen de evaluación */
        .evaluation-result-container {
            background: white;
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .evaluation-summary {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
        }

        .evaluation-summary-item {
            padding: 15px;
            margin-bottom: 15px;
            background: white;
            border-radius: 6px;
            border-left: 4px solid var(--primary-color);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .evaluation-summary-item:hover {
            transform: translateX(5px);
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
        }

        .evaluation-summary-item .question-number {
            font-weight: bold;
            color: var(--primary-color);
            font-size: 1.1em;
            margin-bottom: 5px;
        }

        .evaluation-summary-item .area-name {
            font-size: 0.9em;
            color: #666;
            margin-bottom: 8px;
        }

        .evaluation-summary-item .question-text {
            font-weight: 500;
            margin-bottom: 8px;
            color: #333;
        }

        .evaluation-summary-item .selected-answer {
            color: #28a745;
            font-weight: 500;
        }

        .evaluation-summary-item .no-answer {
            color: #dc3545;
            font-weight: 500;
        }

        .evaluation-progress-summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .progress-stats {
            display: flex;
            gap: 20px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 1.5em;
            font-weight: bold;
            color: var(--primary-color);
        }

        .stat-label {
            font-size: 0.9em;
            color: #666;
        }

        .completed .stat-value {
            color: #28a745;
        }

        .pending .stat-value {
            color: #ffc107;
        }
    </style>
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
                    <li><a href="evaluacion.php" class="nav-link active" data-page="evaluacion">Evaluación</a></li>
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
                </div>
            </div>
            <div class="carousel-slide">
                <img src="../img/imagen2.jpg" alt="Herramientas educativas para niños">
                <div class="hero-text">
                    <h1>Herramientas adaptativas</h1>
                    <p>Contenido personalizado según las necesidades de cada niño</p>
                </div>
            </div>
            <div class="carousel-slide">
                <img src="../img/imagen3.jpg" alt="Juegos educativos para autismo">
                <div class="hero-text">
                    <h1>Aprendizaje a través del juego</h1>
                    <p>Los juegos como herramienta didáctica para conceptos complejos</p>
                </div>
            </div>
            <div class="carousel-slide">
                <img src="../img/imagen4.jpg" alt="Desarrollo de habilidades sociales">
                <div class="hero-text">
                    <h1>Desarrollo de habilidades</h1>
                    <p>Fomentando la interacción y relación con el entorno</p>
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
            <h2 class="centrar_h2">Registro de plan de acción inclusivo</h2>
            <p class="cuerpo_p">Instrucciones para el docente: seleccione el estado actual de cada estrategia en su aula. Solo es un registro del plan de acción, no es un examen.</p>
        </div>

        <div class="evaluation-container">
            <!-- Barra de progreso -->
            <div class="progress-container">
                <div class="progress-text">
                    <span class="current-area" id="current-area-text">Área A: Modificación del Ambiente físico</span>
                    <span class="question-counter">
                        Pregunta <span id="current-question">1</span> de <?php echo $total_preguntas; ?>
                    </span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" id="progress-fill"></div>
                </div>
            </div>

            <!-- Formulario de auto-evaluación -->
            <form id="evaluation-form" action="../controlador/procesar_auto_evaluacion.php" method="POST">
                <input type="hidden" name="id_usuario" value="<?php echo $id_usuario; ?>">
                
                <!-- Campos ocultos para cada respuesta -->
                <?php
                $question_num = 1;
                foreach ($areas_preguntas as $area_key => $area):
                    $preg_num = 1;
                    foreach ($area['preguntas'] as $pregunta):
                ?>
                <input type="hidden" name="respuesta_<?php echo $question_num; ?>" id="respuesta_<?php echo $question_num; ?>" value="">
                <?php
                        $question_num++;
                        $preg_num++;
                    endforeach;
                endforeach;
                ?>

                <!-- Contenedor de preguntas -->
                <div id="questions-container">
                    <?php
                    $question_num = 1;
                    foreach ($areas_preguntas as $area_key => $area):
                        $preg_num = 1;
                        foreach ($area['preguntas'] as $pregunta):
                    ?>
                            <div class="pregunta-container" id="pregunta-<?php echo $question_num; ?>" 
                                 data-area="<?php echo $area_key; ?>" 
                                 data-index="<?php echo $question_num; ?>"
                                 data-area-nombre="<?php echo $area['titulo']; ?>"
                                 data-pregunta-texto="<?php echo htmlspecialchars($pregunta['texto']); ?>">
                                <div class="area-title"><?php echo $area['titulo']; ?></div>
                                <div class="pregunta-texto"><?php echo $pregunta['texto']; ?></div>
                                <div class="respuestas-container">
                                    <?php foreach ($pregunta['respuestas'] as $resp_index => $respuesta): ?>
                                        <div class="respuesta-item" 
                                             data-value="<?php echo $respuesta; ?>" 
                                             data-respuesta="<?php echo $respuesta; ?>">
                                            <input type="radio"
                                                name="pregunta_<?php echo $question_num; ?>"
                                                id="p<?php echo $question_num; ?>_r<?php echo $resp_index + 1; ?>"
                                                class="respuesta-radio"
                                                value="<?php echo $respuesta; ?>">
                                            <label for="p<?php echo $question_num; ?>_r<?php echo $resp_index + 1; ?>" class="respuesta-texto">
                                                <?php echo $respuesta; ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                    <?php
                            $question_num++;
                            $preg_num++;
                        endforeach;
                    endforeach;
                    ?>
                </div>

                <!-- Resumen de respuestas (oculto inicialmente) -->
                <div class="evaluation-result-container" id="evaluation-result-container" style="display: none;">
                    <div class="section-header">
                        <h2 class="centrar_h2">Resumen de tu Evaluación</h2>
                        <p class="cuerpo_p">Revisa tus respuestas antes de enviar. Puedes modificar cualquier respuesta haciendo clic en el número de pregunta.</p>
                    </div>
                    
                    <div class="evaluation-summary" id="evaluation-summary">
                        <!-- Aquí se mostrará el resumen de respuestas -->
                    </div>
                    
                    <div class="evaluation-submit-section" style="text-align: center; margin-top: 30px;">
                        <p class="evaluation-final-message" style="margin-bottom: 20px; font-size: 1.1em; color: #666;">
                            ¿Estás satisfecho con tus respuestas? Envíalas para registrar tu plan de acción.
                        </p>
                        <button type="submit" class="btn btn-primary btn-navigation" style="padding: 12px 40px; font-size: 1.1em;">
                            ✅ Enviar Resultados de Evaluación
                        </button>
                        <button type="button" class="btn btn-prev btn-navigation" id="backToQuestionsBtn" style="margin-left: 15px;">
                            ← Volver a Modificar
                        </button>
                    </div>
                </div>

                <!-- Botones de navegación -->
                <div class="navigation-buttons" id="evaluation-navigation">
                    <button type="button" class="btn btn-prev btn-navigation" id="prevBtn" disabled>
                        ← Anterior
                    </button>
                    <button type="button" class="btn btn-next btn-navigation" id="nextBtn">
                        Siguiente →
                    </button>
                    <button type="button" class="btn btn-submit btn-navigation" id="showSummaryBtn" style="display: none;">
                        Ver Resumen de Respuestas →
                    </button>
                </div>
            </form>
        </div>
        
        <br><hr><br>
        
        <div class="section-header">
            <h2 class="centrar_h2">Quiz de conocimiento sobre ambientación del aula</h2>
            <p class="cuerpo_p"><strong>Inspiradora y Profesional</strong></p>
            <br>
            <p class="cuerpo_p">"¡Bienvenido/a! La inclusión no es solo un objetivo, es un camino que recorremos juntos para asegurar que cada estudiante alcance su máximo potencial. Este Quiz te permitirá reforzar las herramientas clave para transformar tu aula en un entorno seguro y accesible para niños con TEA. ¿Listo para poner a prueba tus conocimientos y seguir construyendo una educación para todos?"</p>
        </div>

        <div class="evaluation-container">
            <!-- Formulario para el Quiz -->
            <form id="quiz-form" action="../controlador/procesar_quiz.php" method="POST">
                <input type="hidden" name="id_usuario" value="<?php echo $id_usuario; ?>">
                
                <!-- Campos ocultos para cada respuesta del quiz -->
                <?php foreach ($quiz_preguntas as $numero => $pregunta): ?>
                <input type="hidden" name="respuesta_quiz_<?php echo $numero; ?>" id="respuesta_quiz_<?php echo $numero; ?>" value="">
                <?php endforeach; ?>
                
                <!-- Barra de progreso del Quiz -->
                <div class="quiz-progress-container">
                    <div class="quiz-progress-text">
                        <span class="current-area" id="quiz-current-question-text">Pregunta 1 de 10</span>
                        <span class="question-counter">
                            <span id="quiz-score-display">Puntuación: 0/0</span>
                        </span>
                    </div>
                    <div class="quiz-progress-bar">
                        <div class="quiz-progress-fill" id="quiz-progress-fill"></div>
                    </div>
                </div>

                <!-- Contenedor de preguntas del Quiz -->
                <div id="quiz-questions-container">
                    <?php foreach ($quiz_preguntas as $numero => $pregunta): ?>
                    <div class="quiz-container" id="quiz-pregunta-<?php echo $numero; ?>" data-numero="<?php echo $numero; ?>">
                        <div class="quiz-title">Pregunta <?php echo $numero; ?></div>
                        <div class="quiz-pregunta-texto"><?php echo $pregunta['texto']; ?></div>
                        <div class="respuestas-container">
                            <?php foreach ($pregunta['opciones'] as $letra => $texto): ?>
                            <div class="quiz-opcion-item" data-letra="<?php echo $letra; ?>" data-texto="<?php echo htmlspecialchars($texto); ?>">
                                <input type="radio"
                                       name="quiz_pregunta_<?php echo $numero; ?>"
                                       id="quiz_p<?php echo $numero; ?>_<?php echo $letra; ?>"
                                       class="quiz-opcion-radio"
                                       value="<?php echo $letra . '. ' . htmlspecialchars($texto); ?>">
                                <label for="quiz_p<?php echo $numero; ?>_<?php echo $letra; ?>" class="quiz-opcion-texto">
                                    <strong><?php echo $letra; ?>.</strong> <?php echo $texto; ?>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Feedback de respuesta -->
                        <div class="quiz-feedback" id="quiz-feedback-<?php echo $numero; ?>">
                            <!-- Aquí se mostrará el feedback -->
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <!-- Resultados finales del Quiz -->
                    <div class="quiz-result-container" id="quiz-result-container">
                        <div class="quiz-result-title">¡Quiz Completado!</div>
                        <div class="quiz-score" id="quiz-final-score">0/10</div>
                        <div class="quiz-score-text" id="quiz-performance-text"></div>
                        
                        <div class="quiz-answers-summary" id="quiz-answers-summary">
                            <!-- Aquí se mostrará el resumen de respuestas -->
                        </div>
                        
                        <div class="quiz-submit-section">
                            <p class="quiz-final-message">Revisa tus respuestas. Cuando estés listo, envía tus resultados.</p>
                            <button type="submit" class="btn btn-primary btn-navigation">
                                Enviar Resultados del Quiz
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Botones de navegación del Quiz -->
                <div class="quiz-navigation-buttons">
                    <button type="button" class="btn btn-prev btn-navigation" id="quiz-prevBtn" disabled>
                        ← Anterior
                    </button>
                    <button type="button" class="btn btn-next btn-navigation" id="quiz-nextBtn">
                        Siguiente →
                    </button>
                    <button type="button" class="btn btn-submit btn-navigation" id="quiz-submitBtn" style="display: none;">
                        Ver Resultados
                    </button>
                </div>
            </form>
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
        document.addEventListener('DOMContentLoaded', function() {
            // ============ VARIABLES GLOBALES ============
            
            // Variables para la evaluación principal
            let currentQuestion = 1;
            const totalQuestions = <?php echo $total_preguntas; ?>;
            const questions = document.querySelectorAll('.pregunta-container');
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const showSummaryBtn = document.getElementById('showSummaryBtn');
            const backToQuestionsBtn = document.getElementById('backToQuestionsBtn');
            const progressFill = document.getElementById('progress-fill');
            const currentQuestionSpan = document.getElementById('current-question');
            const currentAreaText = document.getElementById('current-area-text');
            let evaluationAnswers = {}; // Almacenar respuestas de auto-evaluación
            let showSummaryMode = false; // Controlar si estamos en modo resumen

            // Áreas y sus títulos
            const areas = {
                'A': 'Área A: Modificación del Ambiente físico (Sensorial y Estructural)',
                'B': 'Área B: Comunicación Efectiva',
                'C': 'Área C: Inclusión social y metodológica'
            };

            // Variables globales para el QUIZ
            let quizCurrentQuestion = 1;
            const totalQuizQuestions = 10;
            let quizScore = 0;
            let quizAnswers = {}; // Almacenar las respuestas del usuario
            let quizCorrectAnswers = <?php echo json_encode(array_column($quiz_preguntas, 'correcta')); ?>;
            const quizQuestions = document.querySelectorAll('.quiz-container');
            const quizPrevBtn = document.getElementById('quiz-prevBtn');
            const quizNextBtn = document.getElementById('quiz-nextBtn');
            const quizSubmitBtn = document.getElementById('quiz-submitBtn');
            const quizProgressFill = document.getElementById('quiz-progress-fill');
            const quizCurrentQuestionText = document.getElementById('quiz-current-question-text');
            const quizScoreDisplay = document.getElementById('quiz-score-display');
            const quizResultContainer = document.getElementById('quiz-result-container');
            const quizForm = document.getElementById('quiz-form');

            // ============ FUNCIONALIDAD PARA LA EVALUACIÓN PRINCIPAL ============

            // Función para mostrar/ocultar resumen de evaluación
            function toggleEvaluationSummary(show) {
                const questionsContainer = document.getElementById('questions-container');
                const evaluationNav = document.getElementById('evaluation-navigation');
                const resultContainer = document.getElementById('evaluation-result-container');
                
                if (show) {
                    // Mostrar resumen
                    questionsContainer.style.display = 'none';
                    evaluationNav.style.display = 'none';
                    resultContainer.style.display = 'block';
                    showSummaryMode = true;
                    showEvaluationSummary();
                } else {
                    // Volver a preguntas
                    questionsContainer.style.display = 'block';
                    evaluationNav.style.display = 'flex';
                    resultContainer.style.display = 'none';
                    showSummaryMode = false;
                }
            }

            // Función para mostrar el resumen de respuestas de evaluación
            function showEvaluationSummary() {
                const summaryContainer = document.getElementById('evaluation-summary');
                const totalQuestions = <?php echo $total_preguntas; ?>;
                const answeredQuestions = Object.keys(evaluationAnswers).length;
                
                // Crear estadísticas
                const statsHTML = `
                    <div class="evaluation-progress-summary">
                        <h3 style="margin: 0; color: #002e4d;">Resumen de tu evaluación</h3>
                        <div class="progress-stats">
                            <div class="stat-item completed">
                                <div class="stat-value">${answeredQuestions}</div>
                                <div class="stat-label">Respondidas</div>
                            </div>
                            <div class="stat-item pending">
                                <div class="stat-value">${totalQuestions - answeredQuestions}</div>
                                <div class="stat-label">Por responder</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">${totalQuestions}</div>
                                <div class="stat-label">Total</div>
                            </div>
                        </div>
                    </div>
                `;
                
                // Crear lista de preguntas
                let questionsHTML = '';
                
                for (let i = 1; i <= totalQuestions; i++) {
                    const questionDiv = document.getElementById(`pregunta-${i}`);
                    const areaNombre = questionDiv.dataset.areaNombre;
                    const preguntaTexto = questionDiv.dataset.preguntaTexto;
                    const userAnswer = evaluationAnswers[i] || null;
                    
                    questionsHTML += `
                        <div class="evaluation-summary-item" data-question="${i}" onclick="goToEvaluationQuestion(${i})">
                            <div class="question-number">Pregunta ${i}</div>
                            <div class="area-name">${areaNombre}</div>
                            <div class="question-text">${preguntaTexto}</div>
                            ${userAnswer ? 
                                `<div class="selected-answer">✅ Tu respuesta: <strong>${userAnswer}</strong></div>` :
                                `<div class="no-answer">❌ <strong>No has respondido esta pregunta</strong></div>`
                            }
                        </div>
                    `;
                }
                
                summaryContainer.innerHTML = statsHTML + questionsHTML;
            }

            // Función para ir a una pregunta específica desde el resumen
            function goToEvaluationQuestion(questionNumber) {
                toggleEvaluationSummary(false);
                currentQuestion = questionNumber;
                showQuestion(currentQuestion);
            }

            // Mostrar pregunta actual de la evaluación principal
            function showQuestion(index) {
                // Ocultar todas las preguntas
                questions.forEach(q => q.classList.remove('active'));

                // Mostrar pregunta actual
                const currentQ = document.getElementById(`pregunta-${index}`);
                if (currentQ) {
                    currentQ.classList.add('active');

                    // Obtener el área actual
                    const areaKey = currentQ.dataset.area;
                    currentAreaText.textContent = areas[areaKey] || 'Evaluación';

                    // Actualizar contador
                    currentQuestionSpan.textContent = index;

                    // Actualizar barra de progreso
                    const progress = ((index - 1) / totalQuestions) * 100;
                    progressFill.style.width = `${progress}%`;

                    // Actualizar estado de botones
                    prevBtn.disabled = (index === 1);

                    if (index === totalQuestions) {
                        nextBtn.style.display = 'none';
                        showSummaryBtn.style.display = 'block';
                    } else {
                        nextBtn.style.display = 'block';
                        showSummaryBtn.style.display = 'none';
                    }
                    
                    // Marcar respuesta seleccionada si existe
                    const userAnswer = evaluationAnswers[index];
                    if (userAnswer) {
                        const selectedRadio = currentQ.querySelector(`input[value="${userAnswer}"]`);
                        if (selectedRadio) {
                            selectedRadio.checked = true;
                            // Aplicar estilo de selección
                            const answerItems = currentQ.querySelectorAll('.respuesta-item');
                            answerItems.forEach(item => item.classList.remove('selected'));
                            if (selectedRadio.closest('.respuesta-item')) {
                                selectedRadio.closest('.respuesta-item').classList.add('selected');
                            }
                        }
                    }
                }
            }

            // Manejar selección de respuestas en evaluación principal
            function setupAnswerSelection() {
                questions.forEach(question => {
                    const questionNumber = parseInt(question.dataset.index);
                    const radioButtons = question.querySelectorAll('.respuesta-radio');
                    const answerItems = question.querySelectorAll('.respuesta-item');

                    answerItems.forEach(item => {
                        item.addEventListener('click', function(e) {
                            const radio = this.querySelector('.respuesta-radio');
                            if (radio) {
                                // Marcar el radio button como seleccionado
                                radio.checked = true;

                                // Remover selección de todos los items en esta pregunta
                                answerItems.forEach(i => i.classList.remove('selected'));

                                // Marcar el item seleccionado
                                this.classList.add('selected');
                                
                                // Guardar la respuesta
                                const userAnswer = radio.value;
                                evaluationAnswers[questionNumber] = userAnswer;
                                
                                // Guardar en campo oculto
                                document.getElementById(`respuesta_${questionNumber}`).value = userAnswer;
                            }
                        });
                    });

                    // Cuando se selecciona un radio button manualmente
                    radioButtons.forEach(radio => {
                        radio.addEventListener('change', function() {
                            // Remover selección de todos los items en esta pregunta
                            answerItems.forEach(item => item.classList.remove('selected'));

                            // Marcar el item seleccionado
                            if (this.checked) {
                                this.closest('.respuesta-item').classList.add('selected');
                                
                                // Guardar la respuesta
                                evaluationAnswers[questionNumber] = this.value;
                                document.getElementById(`respuesta_${questionNumber}`).value = this.value;
                            }
                        });
                    });
                });
            }

            // Navegación entre preguntas de evaluación principal
            function goToNextQuestion() {
                if (currentQuestion < totalQuestions) {
                    currentQuestion++;
                    showQuestion(currentQuestion);
                }
            }

            function goToPrevQuestion() {
                if (currentQuestion > 1) {
                    currentQuestion--;
                    showQuestion(currentQuestion);
                }
            }

            // Validar que todas las preguntas estén respondidas en evaluación principal
            function validateAllQuestions() {
                const answeredQuestions = Object.keys(evaluationAnswers).length;
                return answeredQuestions === totalQuestions;
            }

            // ============ FUNCIONALIDAD PARA EL QUIZ ============

            // Mostrar pregunta actual del Quiz
            function showQuizQuestion(index) {
                // Ocultar todas las preguntas del quiz
                quizQuestions.forEach(q => q.classList.remove('active'));
                
                // Ocultar resultados si están visibles
                quizResultContainer.classList.remove('active');
                
                // Mostrar botones de navegación normales
                quizPrevBtn.style.display = 'block';
                quizNextBtn.style.display = 'block';
                quizSubmitBtn.style.display = 'none';

                // Mostrar pregunta actual del quiz
                const currentQ = document.getElementById(`quiz-pregunta-${index}`);
                if (currentQ) {
                    currentQ.classList.add('active');

                    // Actualizar texto de la pregunta actual
                    quizCurrentQuestionText.textContent = `Pregunta ${index} de ${totalQuizQuestions}`;

                    // Actualizar barra de progreso del quiz
                    const progress = ((index - 1) / totalQuizQuestions) * 100;
                    quizProgressFill.style.width = `${progress}%`;

                    // Actualizar estado de botones del quiz
                    quizPrevBtn.disabled = (index === 1);

                    if (index === totalQuizQuestions) {
                        quizNextBtn.style.display = 'none';
                        quizSubmitBtn.style.display = 'block';
                    } else {
                        quizNextBtn.style.display = 'block';
                        quizSubmitBtn.style.display = 'none';
                    }

                    // Actualizar puntuación
                    updateQuizScoreDisplay();

                    // Marcar respuesta seleccionada si existe
                    const userAnswer = quizAnswers[index];
                    if (userAnswer) {
                        const selectedRadio = currentQ.querySelector(`input[value="${userAnswer}"]`);
                        if (selectedRadio) {
                            selectedRadio.checked = true;
                            // Aplicar estilos basados en si la respuesta es correcta o no
                            applyQuizAnswerStyles(currentQ, userAnswer, index);
                        }
                    }
                }
            }

            // Aplicar estilos a las respuestas del quiz
            function applyQuizAnswerStyles(questionElement, userAnswer, questionNumber) {
                // Extraer solo la letra de la respuesta (ej: "D. Ayuda a los niños..." -> "D")
                const userAnswerLetter = userAnswer.charAt(0);
                const correctAnswer = quizCorrectAnswers[questionNumber - 1];
                const allOptions = questionElement.querySelectorAll('.quiz-opcion-item');
                
                // Deshabilitar todos los radio buttons
                allOptions.forEach(option => {
                    const radio = option.querySelector('.quiz-opcion-radio');
                    radio.disabled = true;
                    option.classList.add('disabled');
                });

                // Remover todos los estilos previos
                allOptions.forEach(option => {
                    option.classList.remove('selected', 'correct', 'incorrect');
                });

                // Encontrar y estilizar la opción seleccionada por el usuario
                const userOption = questionElement.querySelector(`.quiz-opcion-item[data-letra="${userAnswerLetter}"]`);
                if (userOption) {
                    userOption.classList.add('selected');
                    
                    // Mostrar feedback
                    const feedbackDiv = document.getElementById(`quiz-feedback-${questionNumber}`);
                    if (feedbackDiv) {
                        if (userAnswerLetter === correctAnswer) {
                            userOption.classList.add('correct');
                            feedbackDiv.textContent = "✅ Respuesta correcta";
                            feedbackDiv.className = "quiz-feedback correct";
                        } else {
                            userOption.classList.add('incorrect');
                            feedbackDiv.textContent = `❌ La respuesta correcta es la ${correctAnswer}`;
                            feedbackDiv.className = "quiz-feedback incorrect";
                        }
                        feedbackDiv.style.display = 'block';
                    }
                }

                // También marcar la respuesta correcta en verde
                const correctOption = questionElement.querySelector(`.quiz-opcion-item[data-letra="${correctAnswer}"]`);
                if (correctOption && userAnswerLetter !== correctAnswer) {
                    correctOption.classList.add('correct');
                }
            }

            // Manejar selección de respuestas en el Quiz
            function setupQuizAnswerSelection() {
                quizQuestions.forEach(question => {
                    const questionNumber = parseInt(question.dataset.numero);
                    const radioButtons = question.querySelectorAll('.quiz-opcion-radio');
                    const answerItems = question.querySelectorAll('.quiz-opcion-item');

                    answerItems.forEach(item => {
                        item.addEventListener('click', function(e) {
                            // Solo permitir selección si no se ha respondido antes
                            if (!quizAnswers[questionNumber]) {
                                const radio = this.querySelector('.quiz-opcion-radio');
                                if (radio) {
                                    // Marcar el radio button como seleccionado
                                    radio.checked = true;
                                    
                                    // Guardar la respuesta del usuario (con texto completo)
                                    const userAnswer = radio.value;
                                    quizAnswers[questionNumber] = userAnswer;
                                    
                                    // Guardar en campo oculto del formulario
                                    document.getElementById(`respuesta_quiz_${questionNumber}`).value = userAnswer;
                                    
                                    // Verificar si es correcta y actualizar puntuación
                                    const userAnswerLetter = userAnswer.charAt(0);
                                    const correctAnswer = quizCorrectAnswers[questionNumber - 1];
                                    if (userAnswerLetter === correctAnswer) {
                                        quizScore++;
                                    }
                                    
                                    // Aplicar estilos y mostrar feedback
                                    applyQuizAnswerStyles(question, userAnswer, questionNumber);
                                    
                                    // Actualizar puntuación en pantalla
                                    updateQuizScoreDisplay();
                                    
                                    // Despachar evento change
                                    const changeEvent = new Event('change');
                                    radio.dispatchEvent(changeEvent);
                                }
                            }
                        });
                    });
                });
            }

            // Actualizar la pantalla de puntuación del Quiz
            function updateQuizScoreDisplay() {
                const answeredQuestions = Object.keys(quizAnswers).length;
                quizScoreDisplay.textContent = `Puntuación: ${quizScore}/${answeredQuestions}`;
            }

            // Navegación entre preguntas del Quiz
            function goToNextQuizQuestion() {
                if (quizCurrentQuestion < totalQuizQuestions) {
                    quizCurrentQuestion++;
                    showQuizQuestion(quizCurrentQuestion);
                }
            }

            function goToPrevQuizQuestion() {
                if (quizCurrentQuestion > 1) {
                    quizCurrentQuestion--;
                    showQuizQuestion(quizCurrentQuestion);
                }
            }

            // Mostrar resultados finales del Quiz
            function showQuizResults() {
                // Ocultar todas las preguntas
                quizQuestions.forEach(q => q.classList.remove('active'));
                
                // Ocultar botones de navegación
                quizPrevBtn.style.display = 'none';
                quizNextBtn.style.display = 'none';
                quizSubmitBtn.style.display = 'none';
                
                // Mostrar contenedor de resultados
                quizResultContainer.classList.add('active');
                
                // Calcular porcentaje
                const percentage = (quizScore / totalQuizQuestions) * 100;
                
                // Actualizar puntuación final
                document.getElementById('quiz-final-score').textContent = `${quizScore}/${totalQuizQuestions}`;
                
                // Mostrar texto de desempeño
                const performanceText = document.getElementById('quiz-performance-text');
                if (percentage >= 90) {
                    performanceText.textContent = "¡Excelente! Dominas completamente los conceptos de inclusión.";
                } else if (percentage >= 70) {
                    performanceText.textContent = "¡Muy bien! Tienes un buen conocimiento de los conceptos de inclusión.";
                } else if (percentage >= 50) {
                    performanceText.textContent = "Bien. Tienes conocimientos básicos, pero puedes mejorar.";
                } else {
                    performanceText.textContent = "Te recomendamos revisar los materiales de inclusión para mejorar.";
                }
                
                // Mostrar resumen de respuestas
                const answersSummary = document.getElementById('quiz-answers-summary');
                answersSummary.innerHTML = '<h3>Resumen de respuestas:</h3>';
                
                for (let i = 1; i <= totalQuizQuestions; i++) {
                    const userAnswer = quizAnswers[i] || 'No respondida';
                    const userAnswerLetter = userAnswer.charAt(0);
                    const correctAnswer = quizCorrectAnswers[i - 1];
                    const isCorrect = userAnswerLetter === correctAnswer;
                    
                    const answerItem = document.createElement('div');
                    answerItem.className = `quiz-answer-item ${isCorrect ? 'correct' : 'incorrect'}`;
                    answerItem.innerHTML = `
                        <strong>Pregunta ${i}:</strong> ${isCorrect ? '✅' : '❌'}
                        <br>Tu respuesta: ${userAnswer}
                        ${!isCorrect ? `<br>Respuesta correcta: ${correctAnswer}. ${quizQuestions[i-1].querySelector(`.quiz-opcion-item[data-letra="${correctAnswer}"]`).dataset.texto}` : ''}
                    `;
                    
                    answersSummary.appendChild(answerItem);
                }
            }

            // ============ EVENT LISTENERS ============

            // Enviar formulario de evaluación principal
            document.getElementById('evaluation-form').addEventListener('submit', function(e) {
                // Solo validar si estamos en modo de envío normal
                if (!showSummaryMode) {
                    e.preventDefault();
                    toggleEvaluationSummary(true);
                } else {
                    // Validar que todas las preguntas estén respondidas
                    const totalQuestions = <?php echo $total_preguntas; ?>;
                    const answeredQuestions = Object.keys(evaluationAnswers).length;
                    
                    if (answeredQuestions < totalQuestions) {
                        e.preventDefault();
                        alert('Por favor responde todas las preguntas antes de enviar.');
                        
                        // Encontrar la primera pregunta sin responder
                        for (let i = 1; i <= totalQuestions; i++) {
                            if (!evaluationAnswers[i]) {
                                toggleEvaluationSummary(false);
                                currentQuestion = i;
                                showQuestion(currentQuestion);
                                break;
                            }
                        }
                    } else {
                        if (!confirm('¿Estás seguro de que quieres enviar tu evaluación?')) {
                            e.preventDefault();
                            toggleEvaluationSummary(false);
                        }
                    }
                }
            });

            // Validar formulario del quiz antes de enviar
            quizForm.addEventListener('submit', function(e) {
                // Verificar que se hayan respondido todas las preguntas
                if (Object.keys(quizAnswers).length < totalQuizQuestions) {
                    e.preventDefault();
                    alert('Por favor responde todas las preguntas del quiz antes de enviar.');
                    
                    // Encontrar la primera pregunta sin responder
                    for (let i = 1; i <= totalQuizQuestions; i++) {
                        if (!quizAnswers[i]) {
                            quizCurrentQuestion = i;
                            showQuizQuestion(quizCurrentQuestion);
                            break;
                        }
                    }
                } else {
                    if (!confirm('¿Estás seguro de que quieres enviar tus respuestas del quiz?')) {
                        e.preventDefault();
                    }
                }
            });

            // Event listeners para evaluación principal
            nextBtn.addEventListener('click', goToNextQuestion);
            prevBtn.addEventListener('click', goToPrevQuestion);
            showSummaryBtn.addEventListener('click', function() {
                toggleEvaluationSummary(true);
            });
            backToQuestionsBtn.addEventListener('click', function() {
                toggleEvaluationSummary(false);
            });

            // Event listeners para navegación del quiz
            quizNextBtn.addEventListener('click', goToNextQuizQuestion);
            quizPrevBtn.addEventListener('click', goToPrevQuizQuestion);
            quizSubmitBtn.addEventListener('click', showQuizResults);

            // Hacer la función goToEvaluationQuestion disponible globalmente
            window.goToEvaluationQuestion = goToEvaluationQuestion;

            // ============ INICIALIZACIÓN ============

            // Inicializar evaluación principal
            showQuestion(1);
            setupAnswerSelection();

            // Inicializar quiz
            showQuizQuestion(1);
            setupQuizAnswerSelection();
        });
    </script>

    <script>
        // Script para el carrusel (se mantiene igual)
        document.addEventListener('DOMContentLoaded', () => {
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', (e) => {
                    navLinks.forEach(l => l.classList.remove('active'));
                    e.target.classList.add('active');
                });
            });

            const scrollTopButton = document.getElementById('scroll-top');
            window.onscroll = function() {
                if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
                    scrollTopButton.style.display = "block";
                } else {
                    scrollTopButton.style.display = "none";
                }
            };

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