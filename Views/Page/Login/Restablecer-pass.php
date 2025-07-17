<?php
session_start();
$token = $_GET['token'] ?? '';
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
        
        <form method="POST" action="../../../Controllers/Login/contr-guardar_nueva_clave.php">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
            
            <div class="input-group">
                <input type="password" id="clave" name="clave" placeholder=" " required>
                <label for="clave">Nueva contraseña:</label>
            </div>
            
            <div class="input-group">
                <input type="password" id="confirmar_clave" name="confirmar_clave" placeholder=" " required>
                <label for="confirmar_clave">Confirmar contraseña:</label>
            </div>
            
            <button type="submit" class="login-button">Cambiar contraseña</button>
        </form>
    </div>

    <script>
        // Validación para que las contraseñas coincidan
        document.querySelector('form').addEventListener('submit', function(e) {
            const clave = document.getElementById('clave').value;
            const confirmar = document.getElementById('confirmar_clave').value;
            
            if (clave !== confirmar) {
                e.preventDefault();
                alert('Las contraseñas no coinciden');
            }
        });
    </script>
</body>
</html>