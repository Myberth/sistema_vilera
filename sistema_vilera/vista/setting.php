<?php
session_start();

if (!isset($_SESSION['nombre']) || $_SESSION['tipo_usuario'] != 'admin') {
  header("Location: ../index.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arturo Celestino Álvarez - Administración</title>
    <link rel="stylesheet" href="../estilos/style.css">
    <style>
        /* Estilos específicos para el panel de administración */
        .admin-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .admin-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .admin-header h1 {
            font-size: 2.5em;
            color: #333;
            margin-bottom: 10px;
        }

        .admin-header p {
            color: #666;
            font-size: 1.1em;
        }

        .upload-forms {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .upload-card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border: 1px solid #e0e0e0;
        }

        .upload-card h3 {
            color: #333;
            margin-bottom: 20px;
            font-size: 1.4em;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .upload-card h3::before {
            font-size: 1.2em;
        }

        .video-icon::before { content: "🎬"; }
        .pdf-icon::before { content: "📄"; }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }

        .form-group input[type="text"],
        .form-group input[type="file"],
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary-color);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .file-info {
            font-size: 0.9em;
            color: #666;
            margin-top: 5px;
        }

        .submit-btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
            width: 100%;
        }

        .submit-btn:hover {
            background-color: #e67e00;
        }

        .file-preview {
            margin-top: 15px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 2px dashed #ddd;
            text-align: center;
        }

        .file-preview img {
            max-width: 100%;
            max-height: 200px;
            border-radius: 5px;
        }

        .file-preview p {
            margin: 10px 0;
            color: #666;
        }

        .requirements {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 5px;
            padding: 15px;
            margin-top: 20px;
        }

        .requirements h4 {
            color: #856404;
            margin-bottom: 10px;
        }

        .requirements ul {
            color: #856404;
            padding-left: 20px;
        }

        .requirements li {
            margin-bottom: 5px;
        }

        /* Mensajes de estado */
        .message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .upload-forms {
                grid-template-columns: 1fr;
            }
            
            .admin-header h1 {
                font-size: 2em;
            }
        }
    </style>
</head>

<body>
    <header class="navbar-container" id="top">
        <div class="navbar-content">
            <div class="logo">
                <p>Arturo Celestino Álvarez - Panel Admin</p>
            </div>
            <nav class="main-nav">
                <ul>
                    <!-- <li><a href="dashboard.php">Inicio</a></li>
                    <li><a href="recursos.php">Recursos</a></li> -->
                </ul>
            </nav>
            <a href="../controlador/cerrar_sesion.php" class="btn btn-primary">Salir →</a>
        </div>
    </header>

    <div class="admin-container">
        <div class="admin-header">
            <h1>Panel de Administración</h1>
            <p>Gestiona y sube contenido educativo para la plataforma</p>
        </div>

        <!-- Mostrar mensajes de éxito/error -->
        <?php if (isset($_GET['success'])): ?>
            <div class="message success">
                ✅ Archivo subido correctamente
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="message error">
                ❌ Error al subir el archivo: <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <div class="upload-forms">
            <!-- Formulario para subir videos -->
            <div class="upload-card">
                <h3 class="video-icon">Subir Video Educativo</h3>
                <form action="../controlador/c_upload_video.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="video_titulo">Título del Video:</label>
                        <input type="text" id="video_titulo" name="video_titulo" required placeholder="Ej: Aprendiendo los colores">
                    </div>

                    <div class="form-group">
                        <label for="video_descripcion">Descripción:</label>
                        <textarea id="video_descripcion" name="video_descripcion" placeholder="Breve descripción del contenido del video..."></textarea>
                    </div>

                    <div class="form-group">
                        <label for="video_categoria">Categoría:</label>
                        <select id="video_categoria" name="video_categoria" required>
                            <option value="">Selecciona una categoría</option>
                            <option value="comunicacion">Comunicación</option>
                            <option value="Habilidades_sociales">Habilidades Sociales</option>
                            <option value="emociones">Emociones</option>
                            <option value="academico">Académico</option>
                            <option value="juegos_educativos">Juegos Educativos</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="video_archivo">Seleccionar Video:</label>
                        <input type="file" id="video_archivo" name="video_archivo" accept="video/*" required>
                        <div class="file-info">Formatos aceptados: MP4, AVI, MOV (Máx. 50MB)</div>
                    </div>

                    <div class="form-group">
                        <label for="video_thumbnail">Miniatura (opcional):</label>
                        <input type="file" id="video_thumbnail" name="video_thumbnail" accept="image/*">
                        <div class="file-info">Formatos: JPG, PNG (Máx. 5MB)</div>
                    </div>

                    <button type="submit" class="submit-btn">Subir Video</button>
                </form>

                <div class="requirements">
                    <h4>Requisitos para videos:</h4>
                    <ul>
                        <li>Duración máxima: 15 minutos</li>
                        <li>Resolución recomendada: 720p o superior</li>
                        <li>Audio claro y sin ruido de fondo</li>
                        <li>Contenido apropiado para niños</li>
                    </ul>
                </div>
            </div>

            <!-- Formulario para subir PDFs -->
            <div class="upload-card">
                <h3 class="pdf-icon">Subir Material PDF</h3>
                <form action="../controlador/c_upload_pdf.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="pdf_titulo">Título del Material:</label>
                        <input type="text" id="pdf_titulo" name="pdf_titulo" required placeholder="Ej: Guía de actividades sensoriales">
                    </div>

                    <div class="form-group">
                        <label for="pdf_descripcion">Descripción:</label>
                        <textarea id="pdf_descripcion" name="pdf_descripcion" placeholder="Descripción del contenido del material..."></textarea>
                    </div>

                    <div class="form-group">
                        <label for="pdf_categoria">Categoría:</label>
                        <select id="pdf_categoria" name="pdf_categoria" required>
                            <option value="">Selecciona una categoría</option>
                            <option value="guia_para_Padres">Guías para Padres</option>
                            <option value="actividad_Practicas">Actividades Prácticas</option>
                            <option value="Material_teoria">Material Teórico</option>
                            <option value="ejercicios">Ejercicios</option>
                            <option value="recursos_Adicionales">Recursos Adicionales</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="pdf_archivo">Seleccionar Archivo PDF:</label>
                        <input type="file" id="pdf_archivo" name="pdf_archivo" accept=".pdf" required>
                        <div class="file-info">Solo archivos PDF (Máx. 20MB)</div>
                    </div>

                    <div class="form-group">
                        <label for="pdf_portada">Imagen de Portada (opcional):</label>
                        <input type="file" id="pdf_portada" name="pdf_portada" accept="image/*">
                        <div class="file-info">Formatos: JPG, PNG (Máx. 5MB)</div>
                    </div>

                    <div class="form-group">
                        <label for="nivel_dificultad">Nivel de Dificultad:</label>
                        <select id="nivel_dificultad" name="nivel_dificultad">
                            <option value="básico">Básico</option>
                            <option value="intermedio">Intermedio</option>
                            <option value="avanzado">Avanzado</option>
                        </select>
                    </div>

                    <button type="submit" class="submit-btn">Subir PDF</button>
                </form>

                <div class="requirements">
                    <h4>Requisitos para PDFs:</h4>
                    <ul>
                        <li>Archivos PDF válidos y legibles</li>
                        <li>Contenido educativo y apropiado</li>
                        <li>Imágenes de buena calidad</li>
                        <li>Texto claro y tamaño adecuado</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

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
                    <li><a href="setting.php">» Administración</a></li>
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
        // Preview de archivos seleccionados
        document.addEventListener('DOMContentLoaded', function() {
            // Preview para miniaturas de video
            const videoThumbnailInput = document.getElementById('video_thumbnail');
            if (videoThumbnailInput) {
                videoThumbnailInput.addEventListener('change', function(e) {
                    previewImage(this, 'video-preview');
                });
            }

            // Preview para portadas de PDF
            const pdfPortadaInput = document.getElementById('pdf_portada');
            if (pdfPortadaInput) {
                pdfPortadaInput.addEventListener('change', function(e) {
                    previewImage(this, 'pdf-preview');
                });
            }

            function previewImage(input, previewType) {
                const file = input.files[0];
                if (file) {
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        // Crear o actualizar el área de preview
                        let previewArea = input.parentNode.querySelector('.file-preview');
                        if (!previewArea) {
                            previewArea = document.createElement('div');
                            previewArea.className = 'file-preview';
                            input.parentNode.appendChild(previewArea);
                        }
                        
                        previewArea.innerHTML = `
                            <img src="${e.target.result}" alt="Vista previa">
                            <p>Vista previa de la imagen</p>
                        `;
                    }
                    
                    reader.readAsDataURL(file);
                }
            }
        });
    </script>
</body>

</html>