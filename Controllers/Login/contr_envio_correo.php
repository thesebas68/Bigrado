<?php

require_once '../../Models/Db/conexioDB.php';
require_once '../../Models/Db/variablesDB.php';
require_once '../../Models/Login/models-login_Usuario.php';


$correo = $_POST['Correo_Electronico'];

if(isset($_POST['send'])):
    // Validar que el correo no esté vacío
    $login = new LoginUsuario();
    $correoDB = $login -> consultarUsuarioPorCorreo($correo);

    if(count($correoDB) > 0){
        echo "El correo se ha enviado correctamente a: $correo";
    }else{
        echo "El correo no ha enviado correctamente a: $correo";
    }
        
        
endif;






?>