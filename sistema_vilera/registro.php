<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conectando Mundo-TEA - Registrarse</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e0f2f7; /* Fondo similar a la imagen */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            display: flex;
            width: 85%;
            max-width: 1100px;
            background-color: #f7fbfd; /* Fondo del contenedor */
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            position: relative;
        }
        .image-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 30px;
            position: relative;
        }
        .image-section .logo {
            position: absolute;
            top: 20px;
            left: 20px;
            display: flex;
            align-items: center;
        }
        .image-section .logo img {
            width: 40px;
            margin-right: 10px;
        }
        .image-section .logo span {
            font-weight: bold;
            color: #333;
        }
        .image-section img.main-image {
            width: 100%;
            max-width: 350px;
            height: auto;
            border-radius: 50%; /* La imagen está en un círculo/óvalo */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .register-section {
            flex: 2; /* Más espacio para el formulario */
            padding: 40px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-color: #e0f2f7; /* Fondo del formulario */
            position: relative;
        }
        h2 {
            margin-bottom: 30px;
            color: #333;
            font-size: 32px;
            font-weight: bold;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }
        form {
            width: 100%;
            max-width: 450px;
            text-align: center;
        }
        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }
        .input-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
            /* Ocultar la etiqueta si se usa solo placeholder como en la imagen */
            /* display: none; */
        }
        .input-group input {
            width: 100%;
            padding: 15px 20px;
            border: none; /* Sin borde */
            border-radius: 30px;
            font-size: 16px;
            background-color: #c5e3ed; /* Fondo del campo de entrada */
            box-sizing: border-box; /* Incluye padding en el ancho total */
            color: #333;
            outline: none;
        }
        .input-group input:focus {
            box-shadow: 0 0 5px rgba(91, 192, 222, 0.5); /* Sombra al enfocar */
        }
        .password-error {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 5px;
            display: none; /* Oculto por defecto */
        }
        .submit-button {
            width: 100%;
            padding: 15px;
            background-color: #5bc0de;
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 18px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease, opacity 0.3s ease;
            margin-top: 20px;
        }
        .submit-button:disabled {
            background-color: #9bd6e8; /* Color más claro para deshabilitado */
            cursor: not-allowed;
        }
        .submit-button:not(:disabled):hover {
            background-color: #46b8da;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="image-section">
            <div class="logo">
                <!-- <img src="https://via.placeholder.com/40/e0f2f7/000000?text=🧩" alt="Logo Árbol"> -->
                <span>Conectando Mundo-TEA</span>
            </div>
            <img src="img/libro.jpg" alt="Imagen de registro" class="main-image">
        </div>
        <div class="register-section">
            <h2>Registrarse</h2>
            <form id="registerForm" action="controlador/c_registro.php" method="POST">
                
                <div class="input-group">
                    <input type="text" id="nombre" name="nombre" placeholder="Nombre" >
                </div>
                
                <div class="input-group">
                    <input type="text" id="apellido" name="apellido" placeholder="Apellido" >
                </div>
                
                <div class="input-group">
                    <input type="text" id="seccion" name="seccion" placeholder="Sección" >
                </div>
                
                <div class="input-group">
                    <input type="email" id="correo" name="correo" placeholder="Correo" >
                </div>
                
                <div class="input-group">
                    <input type="password" id="contrasena" name="contrasena" placeholder="Contraseña" >
                </div>
                
                <div class="input-group">
                    <input type="password" id="confirmarContrasena" name="confirmarContrasena" placeholder="Confirmar Contraseña" >
                    <p class="password-error" id="passwordMatchError">Las contraseñas no coinciden.</p>
                </div>
                
                <button type="submit" id="registerButton" class="submit-button" disabled>
                    Registrar
                </button>
            </form>
        </div>
    </div>

    <script>
        const passwordField = document.getElementById('contrasena');
        const confirmPasswordField = document.getElementById('confirmarContrasena');
        const errorElement = document.getElementById('passwordMatchError');
        const registerButton = document.getElementById('registerButton');
        const formInputs = document.querySelectorAll('#registerForm input[required]');

        // Función para validar la coincidencia de contraseñas y habilitar/deshabilitar el botón
        function validateForm() {
            const password = passwordField.value;
            const confirmPassword = confirmPasswordField.value;
            let allFieldsFilled = true;

            // 1. Comprobar que todos los campos requeridos estén llenos
            formInputs.forEach(input => {
                if (input.value.trim() === '') {
                    allFieldsFilled = false;
                }
            });

            // 2. Comprobar la coincidencia de contraseñas
            const passwordsMatch = password === confirmPassword && password !== '';

            if (passwordsMatch) {
                errorElement.style.display = 'none';
            } else if (confirmPassword !== '') {
                errorElement.style.display = 'block';
            } else {
                errorElement.style.display = 'none';
            }
            
            // 3. Habilitar el botón solo si las contraseñas coinciden Y todos los campos están llenos
            registerButton.disabled = !(passwordsMatch && allFieldsFilled);
        }

        // Aplicar la validación al escribir en los campos de contraseña
        passwordField.addEventListener('input', validateForm);
        confirmPasswordField.addEventListener('input', validateForm);

        // Aplicar la validación al escribir en cualquier campo obligatorio
        formInputs.forEach(input => {
            input.addEventListener('input', validateForm);
        });

        // Llamar a validateForm al cargar para asegurar el estado inicial correcto
        validateForm();
    </script>
</body>
</html>