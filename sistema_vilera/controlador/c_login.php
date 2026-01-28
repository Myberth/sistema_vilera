<?php
include_once '../modelo/conexion.php';

    session_start(); // Iniciar sesión
    //print_r($query);
    if (isset($_POST['usuario']) && isset($_POST['contrasena'])) {
        $usuario = $_POST['usuario'];
        $contrasena = $_POST['contrasena'];
    
        $query = $conexion->prepare("SELECT * FROM usuario_registro WHERE correo = ? AND contrasena = ? ");
        $query->bind_param('ss', $usuario, $contrasena);
        $query->execute();
        $result = $query->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            $_SESSION['id'] = $user['id'];
            $_SESSION['nombre'] = $user['nombre'];
            
            //$_SESSION['nombre'] = $user['nombre'];
            $_SESSION['tipo_usuario'] = $user['tipo_usuario'];
    
            // Redirige según el tipo de usuario
            if ($user['tipo_usuario'] == 'regular') {
                header("Location: ../vista/dashboard.php");
            } elseif ($user['tipo_usuario'] == 'admin') {
                header("Location: ../vista/setting.php");
            } 
        } else {
            echo "<script>alert('Usuario o contraseña incorrectos');window.location.href='../index.php';</script>";
        }
        $query->close();
        $conexion->close();
    }