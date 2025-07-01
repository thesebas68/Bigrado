<?php
session_start(); // Siempre primero
session_unset(); // Limpia todas las variables de sesión
session_destroy(); // Destruye la sesión

// Opcional: Redirigir al login
header("Location:../Views/Page/Login/login.html");
exit;
?>