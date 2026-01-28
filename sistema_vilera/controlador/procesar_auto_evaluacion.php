<?php
// procesar_auto_evaluacion.php
//  print_r($_POST);
//  exit;
session_start();

// Incluir conexión a la base de datos
require_once '../modelo/conexion.php';

// Verificar si el usuario está autenticado
if (!isset($_SESSION['id']) || $_SESSION['tipo_usuario'] != 'regular') {
    header("Location: ../index.php");
    exit();
}

// Verificar si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Verificar que el id_usuario coincida con la sesión (seguridad)
    if ($_POST['id_usuario'] != $_SESSION['id']) {
        echo "<script>
                alert('Error de autenticación.');
                window.location.href='../vista/evaluacion.php';
              </script>";
        exit();
    }
    
    // Array con los nombres de los campos esperados
    $campos_requeridos = [
        'id_usuario',
        'respuesta_1', 'respuesta_2', 'respuesta_3',
        'respuesta_4', 'respuesta_5', 'respuesta_6',
        'respuesta_7', 'respuesta_8', 'respuesta_9'
    ];
    
    // Verificar que todos los campos requeridos estén presentes
    $campos_faltantes = [];
    foreach ($campos_requeridos as $campo) {
        if (!isset($_POST[$campo]) || empty($_POST[$campo])) {
            $campos_faltantes[] = $campo;
        }
    }
    
    if (empty($campos_faltantes)) {
        // Todos los campos están presentes
        $id_user = $_POST['id_usuario'];
        $respuesta_areaA1 = $_POST['respuesta_1'];
        $respuesta_areaA2 = $_POST['respuesta_2'];
        $respuesta_areaA3 = $_POST['respuesta_3'];
        $respuesta_areaB1 = $_POST['respuesta_4'];
        $respuesta_areaB2 = $_POST['respuesta_5'];
        $respuesta_areaB3 = $_POST['respuesta_6'];
        $respuesta_areaC1 = $_POST['respuesta_7'];
        $respuesta_areaC2 = $_POST['respuesta_8'];
        $respuesta_areaC3 = $_POST['respuesta_9'];
        
        // Preparar la consulta SQL
        $sql = "INSERT INTO auto_evaluaciones 
                (id_user, respuesta_areaA1, respuesta_areaA2, respuesta_areaA3, 
                 respuesta_areaB1, respuesta_areaB2, respuesta_areaB3, 
                 respuesta_areaC1, respuesta_areaC2, respuesta_areaC3) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $query = $conexion->prepare($sql);
        
        if ($query) {
            // Vincular parámetros
            $query->bind_param('isssssssss', 
                $id_user, 
                $respuesta_areaA1, 
                $respuesta_areaA2, 
                $respuesta_areaA3,
                $respuesta_areaB1,
                $respuesta_areaB2,
                $respuesta_areaB3,
                $respuesta_areaC1,
                $respuesta_areaC2,
                $respuesta_areaC3
            );
            
            // Ejecutar consulta
            if ($query->execute()) {
                $id_evaluacion = $query->insert_id; // Obtener el ID de la evaluación insertada
                
                echo "<script>
                        alert('Evaluación registrada exitosamente. ID de evaluación: $id_evaluacion');
                        window.location.href='../vista/dashboard.php';
                      </script>";
            } else {
                echo "<script>
                        alert('Error en la base de datos: " . $query->error . "');
                        window.location.href='../vista/evaluacion.php';
                      </script>";
            }
            
            $query->close();
        } else {
            echo "<script>
                    alert('Error al preparar la consulta: " . $conexion->error . "');
                    window.location.href='../vista/evaluacion.php';
                  </script>";
        }
        
    } else {
        // Mostrar qué campos faltan
        $campos_texto = implode(', ', $campos_faltantes);
        echo "<script>
                alert('Faltan las siguientes respuestas: $campos_texto');
                window.location.href='../vista/evaluacion.php';
              </script>";
    }
} else {
    // Si se accede directamente al archivo sin enviar formulario
    header("Location: ../vista/evaluacion.php");
    exit();
}

// Cerrar conexión
$conexion->close();
?>