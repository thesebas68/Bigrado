<?php
require_once '../../Models/Login/models-login_Usuario.php';
require_once '../lib/PHPMailer/src/PHPMailer.php';
require_once '../lib/PHPMailer/src/SMTP.php';
require_once '../lib/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['Correo_Electronico']; // Cambiado para coincidir con el nombre del campo del formulario
    $usuarioModel = new LoginUsuario();
    $usuario = $usuarioModel->inicio_Sesion($email);

    if ($usuario) {
        $token = bin2hex(random_bytes(32)); // Token más seguro
        if ($usuarioModel->guardarTokenRecuperacion($email, $token)) {
            $link = "http://".$_SERVER['HTTP_HOST']."/Views/Page/Login/Restablecer-pass.php?token=$token";

            $mail = new PHPMailer(true);
            try {
                // Configuración del servidor SMTP (actualiza con tus datos)
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'tiquea043@gmail.com'; // Tu dirección de Gmail completa
                $mail->Password = 'tkis fmnp qouh kuhf'; // Tu contraseña normal O la contraseña de aplicación generada
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                // Configuración adicional recomendada
                $mail->SMTPOptions = array(
                    'ssl' => array(
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true
                    )
                );
                // Destinatario
                $mail->setFrom('tiquea043@gmail.com', 'anderson.tique@cun.edu.co');
                $mail->addAddress($email);
                $mail->isHTML(true);
                $mail->Subject = 'Recuperación de contraseña';
                $mail->Body = "
                    <p>Hola,</p>
                    <p>Haz clic en el siguiente enlace para restablecer tu contraseña:</p>
                    <a href='$link'>Restablecer contraseña</a>
                    <p>Este enlace es válido por 1 hora.</p>
                    <p>Si no solicitaste este cambio, ignora este mensaje.</p>
                ";

                $mail->send();
                $_SESSION['mensaje'] = 'Se ha enviado un enlace de recuperación al correo.';
                header('Location: ../../Views/Page/Login/login.php');
                exit();
            } catch (Exception $e) {
                $_SESSION['error'] = "Error al enviar el correo: {$mail->ErrorInfo}";
                header('Location: ../../Views/Page/Login/Recuperar-pass.php');
                exit();
            }
        } else {
            $_SESSION['error'] = 'Error al generar el token de recuperación.';
            header('Location: ../../Views/Page/Login/Recuperar-pass.php');
            exit();
        }
    } else {
        $_SESSION['error'] = 'Correo no encontrado o usuario inactivo.';
        header('Location: ../../Views/Page/Login/Recuperar-pass.php');
        exit();
    }
}
?>