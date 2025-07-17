<?php
// Configuración de la aplicación
define('APP_NAME', 'Bigrado');

// Configuración del servidor SMTP Desarrollo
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
// URL del logo
define('LOGO_URL', '/bigrado/Views/Img/lOGO-BIGRADO_AZUL.png'); 

// Configuración de la API de países
// Reemplaza con tu clave de API real
define('API_COUNTRY_KEY', 'bjg5a3NzbkE3VGFSM3ZSbGFaSHNqMVRLQ1RQclpCTlZCbU8wU0p6cA=='); 
?>