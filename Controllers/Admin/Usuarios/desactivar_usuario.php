<?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id_usuario"])) {
    include_once "../../../Models/Admin/admin.php";
    $usuario = new crear_usuario();

    $id = $_POST["id_usuario"];
    $resultado = $usuario->desactivarUsuario($id);

    if ($resultado === true) {
        header("Location: ../../../Views/Page/Admin/inicio.php?desactivado=ok");
        exit();
    } else {
        // Manejar error
        echo "Error al desactivar usuario: " . $resultado->getMessage();
    }
} else {
    echo "Solicitud no válida.";
}
?>
