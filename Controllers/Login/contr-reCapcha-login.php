<?php
session_start(); // Siempre al inicio
require_once "../../Models/Login/models-login_Usuario.php";

// 1. Verificar si se envió el formulario correctamente
if (!isset($_POST['Correo_Electronico']) || !isset($_POST['clave']) || !isset($_POST['g-recaptcha-response'])) {
    $_SESSION['alerta'] = [
        'tipo' => 'error',
        'mensaje' => 'Datos incompletos o reCAPTCHA no verificado.'
    ];
    header("Location:../../Views/Page/Login/login.html");
    exit;
}

// Verificar reCAPTCHA
$secretKey = "6LdZUmwrAAAAAP2hDoRnHy4W6T-7jJ-FB2QR_d6m"; // Clave secreta proporcionada por Google
$recaptchaResponse = $_POST['g-recaptcha-response'];

if (empty($recaptchaResponse)) {
    $_SESSION['alerta'] = [
        'tipo' => 'error',
        'mensaje' => 'Por favor verifique el reCAPTCHA.'
    ];
    header("Location:../../Views/Page/Login/login.html");
    exit;
}

// Verificar con la API de Google
$verificacion = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$recaptchaResponse}");
$respuestaRecaptcha = json_decode($verificacion);

if (!$respuestaRecaptcha->success) {
    $_SESSION['alerta'] = [
        'tipo' => 'error',
        'mensaje' => 'Verificación reCAPTCHA fallida. Intente nuevamente.'
    ];
    header("Location:../../Views/Page/Login/login.html");
    exit;
}
// 2. Validar login
$usuario = $_POST['Correo_Electronico'];
$clave = $_POST['clave'];

$login = new LoginUsuario();
$respuesta = $login->inicio_Sesion($usuario, $clave);

// 4. Validar respuesta del login
if($respuesta instanceof Exception){
    echo '
        <div class="alert alert-error w-1/2 mx-auto mt-10 shadow-lg">
            <span>Error de servidor, intente más tarde</span>
        </div>';
        header("Location:../../Views/Page/Login/login.html");
}

else if(!empty($respuesta)){   
    // var_dump($respuesta); 
// 3. Iniciar sesión
    $_SESSION["id"]=$respuesta[0][0];   //para que utilizan el id
    $_SESSION["Rol_usuario"]=$respuesta[0][17];   //para controlar el tipo de usuario
    $_SESSION["Estado_usuario"]=$respuesta[0][15];   //para controlar el estado del usuario
    
   // Redirigir según el rol del usuario
   // 0 = Administrador, 1 = Coordinador, 2 = Profesional de Apoyo, 3 = Estudiante
    if($_SESSION["Rol_usuario"]== 1 && $_SESSION["Estado_usuario"]=="A"){
        header("location:../../Views/Page/Admin/inicio.php");
    }
    // else if($respuesta[0][17]== 2 && $respuesta[0][15]=="A"){
    //     header("location:../../Views/Page/coordinador/coordinador.php");
    // }
    else if($_SESSION["Rol_usuario"]== 3 && $_SESSION["Estado_usuario"]=="A"){
        header("location:../../Views/Page/Profesional/Profesional.php");
    }
    else{
        header("location:../../Views/Page/estudiante/estudiante.html");
    }
}
else{
    echo "<script>
            alert('Vuelva a intentar, error de credenciales');
            location.href='../../Views/Page/Login/login.html';
        </script>
    ";
}


?>