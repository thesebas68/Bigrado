<!DOCTYPE html>
<?php
// Iniciar sesión para manejar variables globales como alertas o mensajes temporales
session_start();
?>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../../Img/lOGO-BIGRADO_AZUL.png" type="image/x-icon">
    <link rel="stylesheet" href="../../Css/login.css">
    <title>Inicio de sesión - Bigrado</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
</head>
<body>
    <div class="login-container">
        <h2 class="text-3xl font-bold text-center mb-6">Bigrado</h2>
        <form action="../../../Controllers/Login/contr-reCapcha-login.php" method="post" id="login-form" novalidate onsubmit="return false;">
            <div class="input-group">
                <input type="email" id="email" name="Correo_Electronico" placeholder="" required autocomplete="username">
                <label for="email" name="" >Correo electrónico</label>
                <div class="error-message" id="email-error"></div>
            </div>
            <div class="input-group">
                <input type="password" id="password" name="clave"  placeholder=" " required autocomplete="current-password" minlength="8" maxlength="20">
                <label for="password">Contraseña</label>
                <div class="error-message" id="password-error"></div>
                <span class="password-toggle" id="togglePassword"  tabindex="0" aria-label="Mostrar contraseña">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                </span>
            </div>
            <div class="g-recaptcha" data-sitekey="6LdZUmwrAAAAAGR8qHUL0GS7UqUd8fZtdg5HO7Ky"></div>

            <br>    

            <button type="submit" class="login-button" >INICIAR SESIÓN</button>
            <div class="extra-options">
                <label><input type="checkbox" id="remember"> Recordarme</label>
                <a href="../login/Recuperar.php">¿Olvidaste tu contraseña?</a>
            </div>
            <div class="extra-options">
                <a href="#" target="_blank" rel="noopener noreferrer">Política de datos</a>
                <a href="../login/Register.php">Registrarse</a>
            </div>
        </form>
        <div id="form-feedback" class="feedback-message"></div>
    </div>

    <script src="../../Js/login.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
 <!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Mostrar alertas flotantes con SweetAlert si hay mensajes en sesión -->
<?php if (isset($_SESSION['alerta'])): ?>
<script>
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true,
        background: '#ffffff',
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    Toast.fire({
        icon: '<?= $_SESSION['alerta']['tipo'] ?>',    // success, error, warning, etc.
        title: '<?= $_SESSION['alerta']['mensaje'] ?>' // Solo mostramos el mensaje como título
    });
</script>
<?php unset($_SESSION['alerta']); endif; ?>
    

</body>

</html>

