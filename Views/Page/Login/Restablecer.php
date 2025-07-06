
<?php
$token = $_GET['token'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/src/css/login.css">
    <title>Login Responsive</title>
</head>
<body>
    <div class="login-container">
        <h2>Restablecer Contraseña</h2>
        <form method="POST" action="../../Controllers/guardar_nueva_clave.php">
        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
        <label>Nueva contraseña:</label>
        <input type="password" name="clave" required>
        <button type="submit">Cambiar contraseña</button>
        </form>


        <form id="login-form" method="POST" action="../../Controllers/guardar_nueva_clave.php">
            <div class="input-group">
                <input type="text" id="username" placeholder=" " required>
                <label for="username">Nueva contraseña:</label>
            </div>
            <button type="submit" class="login-button" >Restablecer Contraseña</button>
            
        </form>
    
    </div>

    <script src="/src/js/login.js"></script>
</body>
</html>