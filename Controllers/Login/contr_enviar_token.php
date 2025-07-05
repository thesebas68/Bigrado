<?php
require_once '../../Models/Login/models-login_Usuario.php';
require_once '../lib/PHPMailer/src/PHPMailer.php';
require_once '../lib/PHPMailer/src/SMTP.php';
require_once '../lib/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $usuarioModel = new LoginUsuario();
    $usuario = $usuarioModel->inicio_Sesion($email);

    if ($usuario) {
        $token = bin2hex(random_bytes(16));
        $usuarioModel->guardarTokenRecuperacion($email, $token);

        $link = "../../Views/Page/Login/Restablecer-pass.html?token=$token";

        $mail = new PHPMailer(true);
        try {
            // Configuración del servidor SMTP
            $mail->isSMTP();
            $mail->Host = 'smtp.tuservidor.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'correo@tusitio.com';
            $mail->Password = 'clave_correo';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Destinatario
            $mail->setFrom('no-reply@tusitio.com', 'Soporte');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Recuperación de contraseña';
            $mail->Body = "
                <p>Hola,</p>
                <p>Haz clic en el siguiente enlace para restablecer tu contraseña:</p>
                <a href='$link'>$link</a>
                <p>Este enlace es válido por un tiempo limitado.</p>
            ";

            $mail->send();
            echo "<script>alert('Se ha enviado un enlace de recuperación al correo.'); window.location.href='../index.php';</script>";
        } catch (Exception $e) {
            echo "Error al enviar el correo: {$mail->ErrorInfo}";
        }
    } else {
        echo "<script>alert('Correo no encontrado o usuario inactivo.'); window.history.back();</script>";
    }
}
?>
