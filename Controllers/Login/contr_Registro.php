<?php
session_start(); // Siempre al inicio
require_once "../Models/models-login_Usuario.php";


// 2. Validar Registro
$nombres = $_POST['name_User'];
$apellidos = $_POST['apellido_User'];
$email = $_POST['email_User'];
$clave = $_POST['password_User'];

$registro = new LoginUsuario();
$respuesta = $registro->registro_Usuario($nombres,$apellidos,$email, $clave);

// 4. Validar respuesta del login
if($respuesta instanceof Exception){
    echo '
        <div class="alert alert-error w-1/2 mx-auto mt-10 shadow-lg">
            <span>Error de servidor, intente más tarde</span>
        </div>';
        header("Location:../../views/index.html");
}

else if(!empty($respuesta)){   
    // var_dump($respuesta); 
// 3. Registrarse
    $_SESSION["id"]=$respuesta[0][0];   //para que utilizan el id
    $_SESSION["Rol_usuario"]=$respuesta[0][17];   //para controlar el tipo de usuario
    
   // Redirigir según el rol del usuario
   // 0 = Administrador, 1 = Coordinador, 2 = Profesional de Apoyo, 3 = Estudiante
    if($respuesta[0][17]== 1 && $respuesta[0][15]=="A"){
        header("location:../../Views/Page/Admin/Admin.html");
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