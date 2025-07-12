<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../../img/lOGO-BIGRADO_AZUL.png" type="image/x-icon">
    <link rel="stylesheet" href="../../css/login.css">
    <title>Registro de Bigrado</title>
    
</head>
<body>
    <div class="login-container">
        <h2>Registrarse</h2>
        <form id="register-form" action="../../../Controllers/Login/contr_Registro.php" method="post" autocomplete="on">
            <div class="input-group">
                <input type="text" id="name_User" name="name_User" placeholder=" " required>
                <label for="name">Nombres</label>
            </div>
            <div class="input-group">
                <input type="text" id="apellido_User" name="apellido_User" placeholder=" " required>
                <label for="apellido_User">Apellidos</label>
            </div>
            <div class="input-group">
                <input type="email" id="email_User" name="email_User" placeholder=" " required>
                <label for="email">Correo electrónico</label>
            </div>
            <div class="input-group">
                <input type="password" id="password_User" name="password_User" placeholder=" " required>
                <label for="password">Contraseña</label>
                <span class="password-toggle"">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                </span>
            </div>
            <div class="input-group">
                <input type="password" id="password_User_confirm" name="password_User_confirm" placeholder=" " required>
                <label for="password">Confirmar Contraseña</label>
                <span class="password-toggle"">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                </span>
            </div>
            <button type="submit" id="" class="login-button">REGISTRARSE </button>
        </form>
    </div>
    <script src="../../Js/login_register.js"></script>

</body>
</html>