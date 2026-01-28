<?php
session_start();
include_once '../modelo/conexion.php';

// Verificar que el usuario esté autenticado y sea admin
if (!isset($_SESSION['id']) || $_SESSION['tipo_usuario'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

// Verificar que se envió el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener datos del formulario
    $titulo = trim($_POST['video_titulo']);
    $descripcion = trim($_POST['video_descripcion']);
    $categoria = $_POST['video_categoria'];
    $id_usuario = $_SESSION['id'];

    // Validar campos obligatorios
    if (empty($titulo) || empty($categoria)) {
        header("Location: ../vista/setting.php?error=Título y categoría son obligatorios");
        exit();
    }

    // Validar archivo de video
    if (!isset($_FILES['video_archivo']) || $_FILES['video_archivo']['error'] != UPLOAD_ERR_OK) {
        header("Location: ../vista/setting.php?error=Error al subir el archivo de video");
        exit();
    }

    $videoFile = $_FILES['video_archivo'];
    $thumbnailFile = $_FILES['video_thumbnail'] ?? null;

    // Configuraciones de upload
    $uploadDir = "../uploads/videos/";
    $thumbnailDir = "../uploads/thumbnails/";
    $maxFileSize = 50 * 1024 * 1024; // 50MB
    $allowedVideoTypes = ['video/mp4', 'video/avi', 'video/mov', 'video/mkv'];
    $allowedImageTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];

    // Crear directorios si no existen
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    if (!file_exists($thumbnailDir)) {
        mkdir($thumbnailDir, 0777, true);
    }

    // Validar tipo de archivo de video
    if (!in_array($videoFile['type'], $allowedVideoTypes)) {
        header("Location: ../vista/setting.php?error=Tipo de archivo no permitido. Use MP4, AVI o MOV");
        exit();
    }

    // Validar tamaño del video
    if ($videoFile['size'] > $maxFileSize) {
        header("Location: ../vista/setting.php?error=El archivo es demasiado grande. Máximo 50MB");
        exit();
    }

    // Generar nombres únicos para los archivos
    $videoExtension = pathinfo($videoFile['name'], PATHINFO_EXTENSION);
    $videoFileName = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $titulo) . '.' . $videoExtension;
    $videoFilePath = $uploadDir . $videoFileName;

    // Variables para la miniatura
    $thumbnailFileName = null;
    $thumbnailFilePath = null;

    // Procesar miniatura si se subió
    if ($thumbnailFile && $thumbnailFile['error'] == UPLOAD_ERR_OK) {
        // Validar tipo de imagen
        if (!in_array($thumbnailFile['type'], $allowedImageTypes)) {
            header("Location: ../vista/setting.php?error=Tipo de imagen no permitido para miniatura");
            exit();
        }

        // Validar tamaño de imagen
        if ($thumbnailFile['size'] > 5 * 1024 * 1024) { // 5MB
            header("Location: ../vista/setting.php?error=La miniatura es demasiado grande. Máximo 5MB");
            exit();
        }

        $thumbnailExtension = pathinfo($thumbnailFile['name'], PATHINFO_EXTENSION);
        $thumbnailFileName = 'thumb_' . uniqid() . '.' . $thumbnailExtension;
        $thumbnailFilePath = $thumbnailDir . $thumbnailFileName;
    }

    try {
        // Mover archivo de video
        if (!move_uploaded_file($videoFile['tmp_name'], $videoFilePath)) {
            throw new Exception("Error al guardar el archivo de video");
        }

        // Mover miniatura si existe
        if ($thumbnailFilePath && !move_uploaded_file($thumbnailFile['tmp_name'], $thumbnailFilePath)) {
            throw new Exception("Error al guardar la miniatura");
        }

        // Insertar en la base de datos
        $query = $conexion->prepare("INSERT INTO videos_educativos 
            (titulo, descripcion, categoria, nombre_archivo, ruta_archivo, 
             nombre_thumbnail, ruta_thumbnail, tamaño_archivo, id_usuario_subio) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $rutaArchivoBD = "uploads/videos/" . $videoFileName;
        $rutaThumbnailBD = $thumbnailFileName ? "uploads/thumbnails/" . $thumbnailFileName : null;

        $query->bind_param('sssssssii', 
            $titulo, 
            $descripcion, 
            $categoria, 
            $videoFile['name'], // nombre original
            $rutaArchivoBD, 
            $thumbnailFileName,
            $rutaThumbnailBD,
            $videoFile['size'],
            $id_usuario
        );

        if ($query->execute()) {
            // Registrar en logs (opcional)
            $logQuery = $conexion->prepare("INSERT INTO logs_actividad 
                (id_usuario, accion, tipo_recurso, id_recurso, detalles) 
                VALUES (?, 'subir_video', 'video', LAST_INSERT_ID(), ?)");
            $detalles = "Video: " . $titulo;
            $logQuery->bind_param('is', $id_usuario, $detalles);
            $logQuery->execute();
            $logQuery->close();

            header("Location: ../vista/setting.php?success=Video subido correctamente");
        } else {
            // Si falla la inserción, eliminar archivos subidos
            if (file_exists($videoFilePath)) unlink($videoFilePath);
            if ($thumbnailFilePath && file_exists($thumbnailFilePath)) unlink($thumbnailFilePath);
            
            throw new Exception("Error al guardar en la base de datos: " . $conexion->error);
        }

        $query->close();

    } catch (Exception $e) {
        // Eliminar archivos en caso de error
        if (file_exists($videoFilePath)) unlink($videoFilePath);
        if ($thumbnailFilePath && file_exists($thumbnailFilePath)) unlink($thumbnailFilePath);
        
        header("Location: ../vista/setting.php?error=" . urlencode($e->getMessage()));
    }

} else {
    // Si no es POST, redirigir
    header("Location: ../vista/setting.php");
}

$conexion->close();
?>