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
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="error-message"><?= $_SESSION['error'] ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['mensaje'])): ?>
            <div class="success-message"><?= $_SESSION['mensaje'] ?></div>
            <?php unset($_SESSION['mensaje']); ?>
        <?php endif; ?>
        
        <form method="post" action="../../../Controllers/Login/contr_envio_correo.php" id="login-form">
            <div class="input-group">
                <input type="email" id="Correo_Electronico" name="Correo_Electronico" placeholder=" " required>
                <label for="Correo_Electronico">Correo electrónico</label>
            </div>
            
            <button type="submit" class="login-button" name="send">Restablecer Contraseña</button>
            <a href="../Login/login.html" class="cancel-button">Cancelar</a>
        </form>
    </div>
</body>
</html>