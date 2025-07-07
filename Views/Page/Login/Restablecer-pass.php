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
    <title>Restablecer Contraseña</title>
</head>
<body>
    <div class="login-container">
        <h2>Restablecer Contraseña</h2>
        <form method="post" action="../../../Controllers/Login/contr_envio_correo.php" id="login-form">
            <div class="input-group">
                <input type="email" id="email" name="Correo_Electronico" placeholder=" " required>
                <label for="email">Correo electrónico</label>
                <div class="error-message" id="email-error"></div>
            </div>
            <!-- Mostrar errores de validación -->

            <?php
                if (isset($_SESSION['error'])):
            ?>
            <h2>
                <?php
                echo $_SESSION['error'];
                ?>
            </h2>
            <?php
                unset($_SESSION['error']);
                endif;  
            ?>
            <!-- <button type="reset" class="login-button"> <a href="../Login/login.html">Cancelar</a></button> -->
            <button type="submit" class="login-button" name="send" >Restablecer Contraseña</button>
        </form>
        
    </div>

    <script src="../../Js/login.js"></script>
</body>
</html>