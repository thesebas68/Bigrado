<?php
session_start();
$usuario = $_POST['Correo_Electronico'];
$clave = $_POST['clave'];

// Validar reCAPTCHA
$secret = "6Lf6VWsrAAAAAJ9DUV1huZs1-95K1kyjAcb4fO_b"; // Tu clave secreta
$response = $_POST['g-recaptcha-response'];
$remoteip = $_SERVER['REMOTE_ADDR'];

$verificacion = file_get_contents(
    "https://www.google.com/recaptcha/api/siteverify?secret=$secret&response=$response&remoteip=$remoteip"
);

$datos = json_decode($verificacion);

if ($datos->success) {
    // Aquí iría tu lógica de autenticación con la BD
    echo "Acceso permitido. Bienvenido $usuario.";
} else {
    echo "Por favor verifica el reCAPTCHA.";
}
?>

<?php

require 'config.php';

$usuario = $_POST['usuario'];
$clave = $_POST['clave'];
$recaptcha = $_POST['g-recaptcha-response'];

// Validar reCAPTCHA
$secret = "TU_SECRET_KEY";
$remoteip = $_SERVER['REMOTE_ADDR'];

$verificacion = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secret&response=$recaptcha&remoteip=$remoteip");
$datos = json_decode($verificacion);

if (!$datos->success) {
    die("Por favor verifica el reCAPTCHA.");
}

// Consultar en la base de datos
$clave_encriptada = hash('sha256', $clave);
$sql = "SELECT * FROM usuarios WHERE usuario = ? AND clave = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $usuario, $clave_encriptada);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
    $_SESSION['usuario'] = $usuario;
    header("Location: dashboard.php");
} else {
    echo "Credenciales incorrectas.";
}
?>