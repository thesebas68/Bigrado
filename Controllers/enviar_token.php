<?php
require_once '../Models/conexioDB.php'; // tu conexión
require '../vendor/autoload.php'; // si usas PHPMailer

use PHPMailer\PHPMailer\PHPMailer;

if (!isset($_POST['email'])) {
    die("Correo no proporcionado");
}

$email = $_POST['email'];
$token = bin2hex(random_bytes(16));
$expira = date("Y-m-d H:i:s", strtotime('+1 hour'));

// Guardar en DB
$conn = new mysqli("localhost", "usuario", "clave", "bd");
$stmt = $conn->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $email, $token, $expira);
$stmt->execute();

// Enviar correo
$mail = new PHPMailer();
$mail->isSMTP();
$mail->Host = 'smtp.tu-servidor.com';
$mail->SMTPAuth = true;
$mail->Username = 'tu@correo.com';
$mail->Password = 'clave';
$mail->SMTPSecure = 'tls';
$mail->Port = 587;

$mail->setFrom('no-responder@tuweb.com', 'Soporte');
$mail->addAddress($email);
$mail->Subject = 'Recuperar contraseña';
$mail->Body = "Haz clic para restablecer tu contraseña: http://tudominio.com/Views/Page/Login/reset.php?token=$token";

if ($mail->send()) {
    echo "Correo enviado";
} else {
    echo "Error al enviar: " . $mail->ErrorInfo;
}
?>
