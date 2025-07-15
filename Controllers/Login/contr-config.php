<?php
// Configuración de la aplicación
define('APP_NAME', 'Bigrado');

// Configuración del servidor SMTP
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'tiquea043@gmail.com');
define('SMTP_PASS', 'tkis fmnp qouh kuhf');
define('SMTP_SECURE', 'tls'); // tls o ssl
define('SMTP_PORT', 587);

// Configuración de seguridad
define('MAX_RECOVERY_ATTEMPTS', 3);
define('RECOVERY_TIMEOUT', 3600); // 1 hora en segundos

// Otras configuraciones
define('BASE_URL', 'https://'.$_SERVER['HTTP_HOST']);
define('LOGO_URL', '../../Views/Img/lOGO-BIGRADO_AZUL.png'); // URL del logo

?>