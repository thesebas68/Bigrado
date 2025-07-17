<?php
require_once '../../contr-config.php'; // Corregido: añadido punto y coma

// Verificar si la clave API está definida en contr-config.php
if (!defined('API_COUNTRY_KEY') || empty(API_COUNTRY_KEY)) {
    die('Error: La clave API no está configurada correctamente');
}

// Configuración de la API de países
$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => 'https://api.countrystatecity.in/v1/countries',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'X-CSCAPI-KEY: ' . API_COUNTRY_KEY // Usando la constante definida
    ],
    CURLOPT_FAILONERROR => true, // Para manejar errores HTTP
    CURLOPT_TIMEOUT => 10 // Timeout de 10 segundos
]);

$response = curl_exec($curl);

// Manejo de errores
if (curl_errno($curl)) {
    $error_msg = curl_error($curl);
    curl_close($curl);
    header('Content-Type: application/json');
    die(json_encode([
        'error' => true,
        'message' => 'Error en la solicitud URL: ' . $error_msg
    ]));
}

$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
curl_close($curl);

// Verificar código de respuesta HTTP
if ($httpCode !== 200) {
    header('Content-Type: application/json');
    die(json_encode([
        'error' => true,
        'message' => 'La API devolvió un código HTTP ' . $httpCode,
        'response' => json_decode($response, true)
    ]));
}

// Establecer cabecera JSON y devolver respuesta
header('Content-Type: application/json');
echo $response;
?>
