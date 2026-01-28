<?php
    include_once '../modelo/conexion.php';

//print_r($_POST);
// Verificar si todos los datos del formulario están presentes
if (isset($_POST['nombre']) && isset($_POST['apellido']) && isset($_POST['seccion']) && isset($_POST['correo']) && isset($_POST['contrasena'])) {
// Asignar los datos del formulario a variables
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $seccion = $_POST['seccion'];
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena'];
    $tipo_usuario = 'regular';

    // Verificar que ninguno de los campos esté vacío
    if (!empty($nombre) && !empty($apellido) && !empty($seccion) && !empty($correo) && !empty($contrasena)) {
        // Preparar la consulta SQL para insertar los datos en la base de datos
        $query = $conexion->prepare("INSERT INTO `usuario_registro`(`nombre`, `apellido`, `seccion`, `correo`, `contrasena`, `tipo_usuario` )  VALUES ( ?, ?, ?, ?, ?, ?)");
        
        // Vincular los parámetros con los valores de las variables
        $query->bind_param('ssssss', $nombre, $apellido, $seccion, $correo, $contrasena, $tipo_usuario);
        
        // Ejecutar la consulta y verificar si se realizó correctamente
        if ($query->execute()) {
            echo "<script>alert('Datos guardados.');window.location.href='../index.php';</script>"; // Mensaje de éxito
        } else {
            echo "<script>alert('Error.');window.location.href='../index.php';</script>"; // Mensaje de error si la consulta falló
        }

        // Cerrar la consulta
        $query->close();
    } else {
        echo "<script>alert('Uno o más campos están vacíos, verifique.');window.location.href='../index.php';</script>" ; // Mensaje de error si algún campo está vacío
    }
}