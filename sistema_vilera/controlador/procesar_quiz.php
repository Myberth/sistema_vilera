<?php
include_once '../modelo/conexion.php';
// print_r($_POST);
// exit;
// Verificar si todos los datos del formulario están presentes
if (
    isset($_POST['id_usuario']) && 
    isset($_POST['respuesta_quiz_1']) && isset($_POST['respuesta_quiz_2']) && 
    isset($_POST['respuesta_quiz_3']) && isset($_POST['respuesta_quiz_4']) && 
    isset($_POST['respuesta_quiz_5']) && isset($_POST['respuesta_quiz_6']) && 
    isset($_POST['respuesta_quiz_7']) && isset($_POST['respuesta_quiz_8']) && 
    isset($_POST['respuesta_quiz_9']) && isset($_POST['respuesta_quiz_10'])
) {
    // Asignar los datos del formulario a variables
    $id_user = $_POST['id_usuario'];
    $respuesta1 = $_POST['respuesta_quiz_1'];
    $respuesta2 = $_POST['respuesta_quiz_2'];
    $respuesta3 = $_POST['respuesta_quiz_3'];
    $respuesta4 = $_POST['respuesta_quiz_4'];
    $respuesta5 = $_POST['respuesta_quiz_5'];
    $respuesta6 = $_POST['respuesta_quiz_6'];
    $respuesta7 = $_POST['respuesta_quiz_7'];
    $respuesta8 = $_POST['respuesta_quiz_8'];
    $respuesta9 = $_POST['respuesta_quiz_9'];
    $respuesta10 = $_POST['respuesta_quiz_10'];

    // Verificar que todos los campos estén completos (ejemplo básico)
    if (
        !empty($id_user) && 
        !empty($respuesta1) && !empty($respuesta2) && 
        !empty($respuesta3) && !empty($respuesta4) && 
        !empty($respuesta5) && !empty($respuesta6) && 
        !empty($respuesta7) && !empty($respuesta8) && 
        !empty($respuesta9) && !empty($respuesta10)
    ) {
        // Preparar la consulta SQL para insertar los datos
        // El campo 'id' es autoincrement, así que se omite o se usa NULL
        $query = $conexion->prepare("INSERT INTO quiz_resultados 
            (id_user, respuesta1, respuesta2, respuesta3, respuesta4, 
             respuesta5, respuesta6, respuesta7, respuesta8, respuesta9, respuesta10) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        // Vincular los parámetros (11 parámetros: id_user + 10 respuestas)
        $query->bind_param(
            'issssssssss', // i: entero, s: string (ajusta según el tipo de tus respuestas)
            $id_user, 
            $respuesta1, $respuesta2, $respuesta3, 
            $respuesta4, $respuesta5, $respuesta6, 
            $respuesta7, $respuesta8, $respuesta9, 
            $respuesta10
        );
        
        // Ejecutar la consulta
        if ($query->execute()) {
            echo "<script>alert('Resultados del quiz guardados exitosamente.');window.location.href='../vista/dashboard.php';</script>";
        } else {
            echo "<script>alert('Error al guardar los resultados.');window.location.href='../vista/evaluacion.php';</script>";
        }

        // Cerrar la consulta
        $query->close();
    } else {
        echo "<script>alert('Todos los campos del quiz son obligatorios.');window.location.href='../vista/evaluacion.php';</script>";
    }
} else {
    echo "<script>alert('Datos incompletos del quiz.');window.location.href='../vista/evaluacion.php';</script>";
}

$conexion->close();
?>