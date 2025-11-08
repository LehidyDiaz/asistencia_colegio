<?php
require_once '../../validations/session/login.php';
require_once '../../Core/Database.php';
$ViewData = [
    'title' => 'Comercio - Inicio de Sesión',
    'links' => [
        '<link rel="stylesheet" href="../../../public/css/login.css">',
        '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">',
        '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.min.css">',
        '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>',
        '<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>',
    ],
];

include '../_shared/head.php';
?>
<body>

    <div class="container">
        <div class="form-container">
            <div class="logo">
                <a href="index.php">
                    <img src="<?php echo URL_IMAGES; ?>logo.png" alt="Logo comercio">
                </a>
            </div>
            <div class="login-form">
                <h2>INICIO DE SESIÓN</h2>
                <form id="formLogin" class="form" action="login.php" method="POST">
                <!-- Usuario (DNI) -->
                <div class="input-group">
                    <label for="usuario">Usuario:</label>
                    <input type="text" id="usuario" name="usuario" required autofocus>
                    <div id="respuesta"></div>
                </div>
                <!-- Contrasena -->
                <div class="input-group">
                    <div class="password-wrapper">
                        <label for="contraseña">Contraseña:</label><br>
                        <input type="password" id="password" name="contrasena" required>
                        <i class="fas fa-eye" id="togglePassword"></i>
                    </div>
                </div>
                <!-- boton de inicio -->
                <button class="button_interactivo" type="submit" id="btnEnviar">
                    Acceder
                </button>
                
            </form>
            </div>
        </div>
        
        <img class="img_fondo" src="<?php echo URL_IMAGES; ?>fondo_comercio.jpg" alt="Andrés Avelino Cáceres">
    </div>

    <script src="<?php echo URL_JS; ?>/login/index.js"></script>
    
</body>
</html>
