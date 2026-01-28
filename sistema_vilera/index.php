<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conectando Mundo-TEA - Iniciar Sesión</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e0f2f7;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            position: relative;
        }
        .container {
            display: flex;
            width: 80%;
            max-width: 1000px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            position: relative;
        }
        .image-section {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background-color: #e0f2f7;
            position: relative;
        }
        .image-section img {
            max-width: 100%;
            height: auto;
            display: block;
        }
        .login-section {
            flex: 1.5;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            background-color: #f7fbfd;
        }
        .register-button-top {
            position: absolute;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background-color: #5bc0de;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
        }
        .register-button-top:hover {
            background-color: #46b8da;
        }
        h2 {
            margin-bottom: 30px;
            color: #333;
            font-size: 24px;
        }
        form {
            width: 100%;
            max-width: 350px;
            text-align: center;
        }
        .input-group {
            margin-bottom: 20px;
            position: relative;
        }
        .input-group label {
            display: none;
        }
        .input-group input {
            width: 100%;
            padding: 12px 45px 12px 40px; /* Espacio para ambos iconos */
            border: 1px solid #ccc;
            border-radius: 25px;
            font-size: 16px;
            background-color: #e9f5f9;
            color: #333;
            box-sizing: border-box;
        }
        /* Iconos izquierdos (usuario/candado) */
        .input-group .left-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
            pointer-events: none; /* No es clickeable */
            z-index: 1;
        }
        /* Icono derecho del ojo - COMPLETAMENTE INDEPENDIENTE */
        .eye-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #888;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
            background: transparent;
            border: none;
            padding: 0;
        }
        .eye-toggle:hover {
            color: #555;
        }
        /* Asegurar que solo el área del icono sea clickeable */
        .eye-toggle::before {
            font-size: 18px;
        }
        .forgot-password {
            display: block;
            text-align: right;
            margin-top: -10px;
            margin-bottom: 20px;
            color: #5bc0de;
            text-decoration: none;
            font-size: 14px;
        }
        .forgot-password:hover {
            text-decoration: underline;
        }
        .submit-button {
            width: 100%;
            padding: 15px;
            background-color: #5bc0de;
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 18px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        .submit-button:hover {
            background-color: #46b8da;
        }
        .logo-text {
            position: absolute;
            bottom: 20px;
            left: 20px;
            font-size: 24px;
            font-weight: bold;
            color: #333;
            line-height: 1.2;
        }

        /* Iconos - ahora separados por funcionalidad */
        .icon-user::before { content: "👤"; }
        .icon-lock::before { content: "🔒"; }
        .icon-eye::before { content: "👁️"; }
        .icon-eye-slash::before { content: "🙈"; }

    </style>
</head>
<body>
    <div class="container">
        <div class="image-section">
            <img src="img/arbol.jpg" alt="Conectando Mundo-TEA Logo">
        </div>
        
        <div class="login-section">
            <a href="registro.php" class="register-button-top">Registrar</a>

            <h2>Inicia sesión</h2>
            <form action="controlador/c_login.php" method="POST">
                <div class="input-group">
                    <span class="left-icon icon-user"></span>
                    <label for="usuario">Usuario:</label>
                    <input type="text" id="usuario" name="usuario" placeholder="usuario" required>
                </div>
                <div class="input-group">
                    <span class="left-icon icon-lock"></span>
                    <label for="contrasena">Contraseña:</label>
                    <input type="password" id="contrasena" name="contrasena" placeholder="Contraseña" required>
                    <button type="button" class="eye-toggle icon-eye" id="togglePassword"></button>
                </div>
                <button type="submit" class="submit-button">Entrar</button>
            </form>
            <div class="logo-text">Conectando Mundo-TEA</div>
        </div>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('contrasena');

        togglePassword.addEventListener('click', function() {
            // Alternar el tipo de input entre 'password' y 'text'
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            // Cambiar el icono del ojo
            this.classList.toggle('icon-eye');
            this.classList.toggle('icon-eye-slash');
        });
    </script>
</body>
</html>