<?php
session_start();
require_once '../../Models/Login/models-login_Usuario.php';
require_once '../lib/PHPMailer/src/PHPMailer.php';
require_once '../lib/PHPMailer/src/SMTP.php';
require_once '../lib/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Configuración (debería estar en un archivo aparte config.php)
require_once '../contr-config.php'; // Archivo con las constantes de configuración

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Validar y sanitizar el correo electrónico
    $email = filter_var($_POST['Correo_Electronico'] ?? '', FILTER_SANITIZE_EMAIL);
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Por favor ingrese un correo electrónico válido.';
        header('Location: ../../Views/Page/Login/Recuperar-pass.php');
        exit();
    }

    // 2. Implementar límite de intentos
    $max_intentos = 3;
    $clave_intentos = 'intentos_recuperacion_' . md5($email);
    
    
    if (!isset($_SESSION[$clave_intentos])) {
        $_SESSION[$clave_intentos] = 0;
    }
    
    if ($_SESSION[$clave_intentos] >= $max_intentos) {
        $_SESSION['error'] = 'Has excedido el número máximo de intentos. Por favor espera 1 hora o contacta al soporte.';
        header('Location: ../../Views/Page/Login/Recuperar-pass.php');
        exit();
    }

    $usuarioModel = new LoginUsuario();
    $usuario = $usuarioModel->inicio_Sesion($email);

    if ($usuario) {
        $token = bin2hex(random_bytes(32));
        if ($usuarioModel->guardarTokenRecuperacion($email, $token)) {
            // 3. Usar HTTPS en el enlace
            $link = "https://".$_SERVER['HTTP_HOST']."/Bigrado/Views/Page/Login/Restablecer-pass.php?token=$token";
            $logo_url = LOGO_URL; // Definido en config.php
            $mail = new PHPMailer(true);
            try {
                // Configuración del servidor SMTP desde variables de configuración
                $mail->isSMTP();
                $mail->Host = SMTP_HOST; // Definido en config.php
                $mail->SMTPAuth = true;
                $mail->Username = SMTP_USER; // Definido en config.php
                $mail->Password = SMTP_PASS; // Definido en config.php
                $mail->SMTPSecure = defined('SMTP_SECURE') ? SMTP_SECURE : PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = defined('SMTP_PORT') ? SMTP_PORT : 587;
                
                // Remitente y destinatario
                $mail->setFrom(SMTP_USER, APP_NAME); // APP_NAME definido en config.php
                $mail->addAddress($email);
                
                // 4. Mejorar diseño del correo con plantilla
                $mail->isHTML(true); // Habilitar HTML
                $mail->CharSet = 'UTF-8';  // Asegurar la codificación correcta
                $mail->Encoding = 'base64'; // Codificación del cuerpo del mensaje
                $mail->Subject = '=?UTF-8?B?'.base64_encode('Recuperación de contraseña - ' . APP_NAME).'?='; // Asunto del correo
                
                // Plantilla HTML mejorada
                $mail->Body = '
                    <!DOCTYPE html>
                    <html>
                    <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <title>Restablecer Contraseña</title>
                        <style>
                            body {
                                font-family: \'Arial\', sans-serif;
                                line-height: 1.6;
                                color: #333333;
                                background-color: #f5f5f5;
                                margin: 0;
                                padding: 0;
                            }
                            .container {
                                max-width: 600px;
                                margin: 20px auto;
                                background-color: #ffffff;
                                border-radius: 8px;
                                overflow: hidden;
                                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                            }
                            .header {
                                background-color: #ffffff;
                                padding: 30px 20px;
                                text-align: center;
                                border-bottom: 1px solid #eeeeee;
                            }
                            .logo {
                                max-height: 60px;
                                width: auto;
                            }
                            .content {
                                padding: 30px;
                            }
                            h1 {
                                color: #2c3e50;
                                font-size: 24px;
                                margin-top: 0;
                            }
                            p {
                                margin-bottom: 20px;
                                font-size: 16px;
                            }
                            .button {
                                display: inline-block;
                                padding: 12px 24px;
                                background-color: #3498db;
                                color: white;
                                text-decoration: none;
                                border-radius: 4px;
                                font-weight: bold;
                                margin: 15px 0;
                                text-align: center;
                            }
                            .link-code {
                                background-color: #f8f9fa;
                                padding: 10px;
                                border-radius: 4px;
                                word-break: break-all;
                                font-family: monospace;
                                font-size: 14px;
                            }
                            .footer {
                                background-color: #f8f9fa;
                                padding: 20px;
                                text-align: center;
                                font-size: 12px;
                                color: #7f8c8d;
                                border-top: 1px solid #eeeeee;
                            }
                            .expiration-notice {
                                color: #e74c3c;
                                font-weight: bold;
                            }
                            .signature {
                                margin-top: 30px;
                                color: #7f8c8d;
                            }
                        </style>
                    </head>
                    <body>
                        <div class="container">
                            <div class="header">
                                <img src="'.LOGO_URL.'" alt="'.APP_NAME.'" class="logo">
                            </div>
                            <div class="content">
                                <h1>Restablecer tu contraseña</h1>
                                <p>Hola,</p>
                                <p>Hemos recibido una solicitud para restablecer la contraseña asociada a tu cuenta en '.APP_NAME.'.</p>
                                <p>Para continuar con el proceso, haz clic en el siguiente botón:</p>
                                
                                <p style="text-align: center;">
                                    <a href="'.$link.'" class="button">Restablecer contraseña</a>
                                </p>
                                
                                <p>Si el botón no funciona, copia y pega el siguiente enlace en tu navegador:</p>
                                <p class="link-code">'.$link.'</p>
                                
                                <p class="expiration-notice">⚠️ Este enlace expirará en 1 hora por motivos de seguridad.</p>
                                
                                <p>Si no solicitaste este cambio, puedes ignorar este mensaje. Tu contraseña permanecerá igual.</p>
                                
                                <div class="signature">
                                    <p>Atentamente,</p>
                                    <p>El equipo de '.APP_NAME.'</p>
                                </div>
                            </div>
                            <div class="footer">
                                <p>Este mensaje fue enviado automáticamente. Por favor no respondas a este correo.</p>
                                <p>&copy; '.date('Y').' '.APP_NAME.'. Todos los derechos reservados.</p>
                                <p><small>Para cualquier consulta, contacta con nuestro equipo de soporte.</small></p>
                            </div>
                        </div>
                    </body>
                    </html>
                    ';
                
                // Versión alternativa para clientes de correo sin soporte HTML
                $mail->AltBody = "Recuperación de contraseña - ".APP_NAME."\n\n" .
                                 "Para restablecer tu contraseña, visita el siguiente enlace:\n" .
                                 "$link\n\n" .
                                 "Este enlace expirará en 1 hora.\n\n" .
                                 "Si no solicitaste este cambio, ignora este mensaje.";

                if ($mail->send()) {
                    $_SESSION[$clave_intentos]++; // Incrementar contador de intentos
                    $_SESSION['mensaje'] = 'Se ha enviado un enlace de recuperación a tu correo electrónico.';
                    header('Location: ../../Views/Page/Login/login.php');
                    exit();
                }
            } catch (Exception $e) {
                error_log("Error al enviar correo: " . $e->getMessage());
                $_SESSION[$clave_intentos]++; // Incrementar contador de intentos
                $_SESSION['error'] = "Ocurrió un error al enviar el correo. Por favor intenta nuevamente más tarde.";
                header('Location: ../../Views/Page/Login/Recuperar-pass.php');
                exit();
            }
        } else {
            $_SESSION[$clave_intentos]++; // Incrementar contador de intentos
            $_SESSION['error'] = 'Error al procesar tu solicitud. Por favor intenta nuevamente.';
            header('Location: ../../Views/Page/Login/Recuperar-pass.php');
            exit();
        }
    } else {
        $_SESSION[$clave_intentos]++; // Incrementar contador de intentos
        $_SESSION['error'] = 'No encontramos una cuenta asociada a este correo electrónico.';
        header('Location: ../../Views/Page/Login/Recuperar-pass.php');
        exit();
    }
}