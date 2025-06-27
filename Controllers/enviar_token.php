<?php
require '../Models/conexion.php'; // Conexión a la BD
require '../vendor/autoload.php'; // PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
    $email = $_POST['email'];
    $token = bin2hex(random_bytes(32));
    $expira = date("Y-m-d H:i:s", strtotime('+1 hour'));

    // Guardar token en la base de datos
    $stmt = $conn->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $email, $token, $expira);
    $stmt->execute();

    // Enviar correo
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.tu-servidor.com';  // Cambia esto
        $mail->SMTPAuth = true;
        $mail->Username = 'no-responder@tudominio.com'; // Cambia esto
        $mail->Password = 'tu-clave'; // Cambia esto
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('no-responder@tudominio.com', 'Soporte Bigrado');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Restablecer tu contraseña';
        
        $enlace = "http://tudominio.com/Views/Page/Login/reset.php?token=$token";
        $mail->Body = "<h3>Restablece tu contraseña</h3>
            <p>Haz clic en el siguiente enlace para crear una nueva contraseña:</p>
            <p><a href='$enlace'>$enlace</a></p>
            <p>Este enlace expirará en 1 hora.</p>";

        $mail->send();
        header("Location: ../Views/Page/Login/correo_enviado.html"); // Página informativa
    } catch (Exception $e) {
        echo "No se pudo enviar el correo: {$mail->ErrorInfo}";
    }
} else {
    echo "Solicitud no válida.";
}
?>