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

// Ruta base de la aplicación calculada dinámicamente según el directorio raíz del servidor
// Esto permite que la aplicación funcione sin importar en qué subdirectorio esté instalada
$_appRoot = realpath(dirname(__DIR__));
$_docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
if (!empty($_docRoot) && strpos($_appRoot, $_docRoot) === 0) {
    $_basePath = str_replace(DIRECTORY_SEPARATOR, '/', substr($_appRoot, strlen($_docRoot)));
} else {
    $_basePath = '';
}
define('BASE_PATH', rtrim($_basePath, '/'));

// URL del logo
define('LOGO_URL', BASE_URL . BASE_PATH . '/Views/Img/lOGO-BIGRADO_AZUL.png'); 

// Configuración de la API de países
// Reemplaza con tu clave de API real
define('API_COUNTRY_KEY', 'bjg5a3NzbkE3VGFSM3ZSbGFaSHNqMVRLQ1RQclpCTlZCbU8wU0p6cA=='); 
?>