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
    $titulo = trim($_POST['pdf_titulo']);
    $descripcion = trim($_POST['pdf_descripcion']);
    $categoria = $_POST['pdf_categoria'];
    $nivel_dificultad = $_POST['nivel_dificultad'];
    $id_usuario = $_SESSION['id'];

    // Validar campos obligatorios
    if (empty($titulo) || empty($categoria)) {
        header("Location: ../vista/setting.php?error=Título y categoría son obligatorios");
        exit();
    }

    // Validar archivo PDF
    if (!isset($_FILES['pdf_archivo']) || $_FILES['pdf_archivo']['error'] != UPLOAD_ERR_OK) {
        header("Location: ../vista/setting.php?error=Error al subir el archivo PDF");
        exit();
    }

    $pdfFile = $_FILES['pdf_archivo'];
    $portadaFile = $_FILES['pdf_portada'] ?? null;

    // Configuraciones de upload
    $uploadDir = "../uploads/pdfs/";
    $portadaDir = "../uploads/portadas/";
    $maxFileSize = 20 * 1024 * 1024; // 20MB
    $allowedPdfTypes = ['application/pdf'];
    $allowedImageTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];

    // Crear directorios si no existen
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    if (!file_exists($portadaDir)) {
        mkdir($portadaDir, 0777, true);
    }

    // Validar tipo de archivo PDF
    if (!in_array($pdfFile['type'], $allowedPdfTypes)) {
        header("Location: ../vista/setting.php?error=Solo se permiten archivos PDF");
        exit();
    }

    // Validar tamaño del PDF
    if ($pdfFile['size'] > $maxFileSize) {
        header("Location: ../vista/setting.php?error=El archivo PDF es demasiado grande. Máximo 20MB");
        exit();
    }

    // Generar nombres únicos para los archivos
    $pdfExtension = pathinfo($pdfFile['name'], PATHINFO_EXTENSION);
    $pdfFileName = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $titulo) . '.pdf';
    $pdfFilePath = $uploadDir . $pdfFileName;

    // Variables para la portada
    $portadaFileName = null;
    $portadaFilePath = null;

    // Procesar portada si se subió
    if ($portadaFile && $portadaFile['error'] == UPLOAD_ERR_OK) {
        // Validar tipo de imagen
        if (!in_array($portadaFile['type'], $allowedImageTypes)) {
            header("Location: ../vista/setting.php?error=Tipo de imagen no permitido para portada");
            exit();
        }

        // Validar tamaño de imagen
        if ($portadaFile['size'] > 5 * 1024 * 1024) { // 5MB
            header("Location: ../vista/setting.php?error=La portada es demasiado grande. Máximo 5MB");
            exit();
        }

        $portadaExtension = pathinfo($portadaFile['name'], PATHINFO_EXTENSION);
        $portadaFileName = 'portada_' . uniqid() . '.' . $portadaExtension;
        $portadaFilePath = $portadaDir . $portadaFileName;
    }

    try {
        // Mover archivo PDF
        if (!move_uploaded_file($pdfFile['tmp_name'], $pdfFilePath)) {
            throw new Exception("Error al guardar el archivo PDF");
        }

        // Mover portada si existe
        if ($portadaFilePath && !move_uploaded_file($portadaFile['tmp_name'], $portadaFilePath)) {
            throw new Exception("Error al guardar la portada");
        }

        // Insertar en la base de datos
        $query = $conexion->prepare("INSERT INTO materiales_pdf 
            (titulo, descripcion, categoria, nombre_archivo, ruta_archivo, 
             nombre_portada, ruta_portada, tamaño_archivo, nivel_dificultad, id_usuario_subio) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $rutaArchivoBD = "uploads/pdfs/" . $pdfFileName;
        $rutaPortadaBD = $portadaFileName ? "uploads/portadas/" . $portadaFileName : null;

        $query->bind_param('sssssssisi', 
            $titulo, 
            $descripcion, 
            $categoria, 
            $pdfFile['name'], // nombre original
            $rutaArchivoBD, 
            $portadaFileName,
            $rutaPortadaBD,
            $pdfFile['size'],
            $nivel_dificultad,
            $id_usuario
        );

        if ($query->execute()) {
            // Registrar en logs (opcional)
            $logQuery = $conexion->prepare("INSERT INTO logs_actividad 
                (id_usuario, accion, tipo_recurso, id_recurso, detalles) 
                VALUES (?, 'subir_pdf', 'pdf', LAST_INSERT_ID(), ?)");
            $detalles = "PDF: " . $titulo;
            $logQuery->bind_param('is', $id_usuario, $detalles);
            $logQuery->execute();
            $logQuery->close();

            header("Location: ../vista/setting.php?success=PDF subido correctamente");
        } else {
            // Si falla la inserción, eliminar archivos subidos
            if (file_exists($pdfFilePath)) unlink($pdfFilePath);
            if ($portadaFilePath && file_exists($portadaFilePath)) unlink($portadaFilePath);
            
            throw new Exception("Error al guardar en la base de datos: " . $conexion->error);
        }

        $query->close();

    } catch (Exception $e) {
        // Eliminar archivos en caso de error
        if (file_exists($pdfFilePath)) unlink($pdfFilePath);
        if ($portadaFilePath && file_exists($portadaFilePath)) unlink($portadaFilePath);
        
        header("Location: ../vista/setting.php?error=" . urlencode($e->getMessage()));
    }

} else {
    // Si no es POST, redirigir
    header("Location: ../vista/setting.php");
}

$conexion->close();
?>