<?php
session_start();
include_once '../../../Models/Profesional/profesional.php';
// Verificar si el usuario está logueado
if (!isset($_SESSION['id'])) {
    header("Location: ../../Views/Page/Login/login.php");
    exit;
}
// Obtener el nombre completo del usuario para mostrar en la interfaz
$nombreMostrar = isset($_SESSION['Nombres'], $_SESSION['Apellidos']) 
    ? htmlspecialchars($_SESSION['Nombres'] . ' ' . $_SESSION['Apellidos'])
    : (isset($_SESSION['Nombre_Completo']) 
        ? htmlspecialchars($_SESSION['Nombre_Completo']) 
        : 'Usuario');

// Extraer el primer nombre para mostrar
$usuario = new crear_usuario();
$listaUsuarios = $usuario->obtenerTodosLosUsuarios();
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <!-- ======METADATOS Y ESTILOS PRINCIPALES==== -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="../../Img/lOGO-BIGRADO_AZUL.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-regular-rounded/css/uicons-regular-rounded.css" />
    <title>Bigrado</title>
</head>
<body>

<!-- ======================CONTENEDOR PRINCIPAL CON SIDEBAR Y CONTENIDO======= -->
<div class="drawer lg:drawer-open">
    <input id="drawer-toggle" type="checkbox" class="drawer-toggle" />

    <!-- ==================CONTENIDO PRINCIPAL================ -->
    <div class="drawer-content flex flex-col bg-base-200 min-h-screen">

        <!-- ==============HEADER SUPERIOR============= -->
        <?php include ("topbar_profesional.php") ?>

        <!-- =============SECCIÓN PRINCIPAL=========== -->
        <main class="flex-1 p-4">
            <div class="flex flex-col gap-4">
                <main class="flex-1 px-12 py-8">
                    <div class="flex flex-col gap-4">
                        <!-- ============ENCABEZADO DE LA SECCIÓN================ -->
                        <div class="flex justify-between items-center">
                            <div>
                                <h1 class="text-2xl font-bold mb-3">Bienvenido, <?= $nombreMostrar ?></h1>
                                <!-- <button class="btn btn-primary" onclick="document.getElementById('modal-crear').showModal()">
                                    <i class="fi fi-rr-plus"></i>
                                    Crear Usuario
                                </button> -->
                                <p class="text-sm text-gray-500">Dirígete al módulo de tu preferencia.</p>
                            </div>
                        </div>

                        <!-- Cards de inicio -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
                            <!-- Card: Usuarios -->
                            <a href="usuarios_profesional.php" class="bg-white px-6 py-10 flex items-center justify-between gap-4 rounded-box shadow-sm hover:bg-gray-100 transition cursor-pointer">
                                <span class="label-text font-bold">Usuarios</span>
                                <img src="../../Img/usuarios.png" alt="Usuarios" class="w-25 h-25 object-contain">
                            </a>

                            <!-- Card: Programas curriculares -->
                            <a href="programas_curriculares_profesional.php" class="bg-white px-6 py-10 flex items-center justify-between gap-3 rounded-box shadow-sm hover:bg-gray-100 transition cursor-pointer">
                                <span class="label-text font-bold">Programas curriculares</span>
                                <img src="../../Img/programas.png" alt="Programas curriculares" class="w-25 h-25 object-contain">
                            </a>
                            
                            <!-- Card: Convenios -->
                            <a href="convenios_profesional.php" class="bg-white px-6 py-10 flex items-center justify-between gap-3 rounded-box shadow-sm hover:bg-gray-100 transition cursor-pointer">
                                <span class="label-text font-bold">Convenios</span>
                                <img src="../../Img/convenios.png" alt="Convenios" class="w-25 h-25 object-contain">
                            </a>

                            <!-- Card: Convocatorias -->
                            <a href="convocatorias_profesional.php" class="bg-white px-6 py-10 flex items-center justify-between gap-3 rounded-box shadow-sm hover:bg-gray-100 transition cursor-pointer">
                                <span class="label-text font-bold">Convocatorias</span>
                                <img src="../../Img/convocatorias.png" alt="Convocatorias" class="w-25 h-25 object-contain">
                            </a>

                            <!-- Card: Postulaciones -->
                            <a href="postulaciones_profesional.php" class="bg-white px-6 py-10 flex items-center justify-between gap-3 rounded-box shadow-sm hover:bg-gray-100 transition cursor-pointer">
                                <span class="label-text font-bold">Postulaciones</span>
                                <img src="../../Img/postulaciones.png" alt="Postulaciones" class="w-25 h-25 object-contain">
                            </a>

                            <!-- Card: Seguimientos -->
                            <a href="seguimientos_profesional.php" class="bg-white px-6 py-10 flex items-center justify-between gap-3 rounded-box shadow-sm hover:bg-gray-100 transition cursor-pointer">
                                <span class="label-text font-bold">Seguimientos</span>
                                <img src="../../Img/seguimiento.png" alt="Seguimientos" class="w-25 h-25 object-contain">
                            </a>

                            <!-- Card: Reportes -->
                            <a href="reportes_profesional.php" class="bg-white px-6 py-10 flex items-center justify-between gap-3 rounded-box shadow-sm hover:bg-gray-100 transition cursor-pointer">
                                <span class="label-text font-bold">Reportes</span>
                                <img src="../../Img/reportes.png" alt="Reportes" class="w-25 h-25 object-contain">
                            </a>

                            <!-- Card: Ajustes -->
                            <a href="ajustes_profesional.php" class="bg-white px-6 py-10 flex items-center justify-between gap-3 rounded-box shadow-sm hover:bg-gray-100 transition cursor-pointer">
                                <span class="label-text font-bold">Ajustes</span>
                                <img src="../../Img/ajustes.png" alt="Ajustes" class="w-25 h-25 object-contain">
                            </a>
                        </div>
                    </div>
                </main>

            </div>
        </main>
    </div>

    <!-- ============SIDEBAR LATERAL=============== -->
    <?php include ("sidebar_profesional.php") ?>
</div>

<!-- =======================MODALES PARA ACCIONES DE USUARIO============== -->

<!-- MODAL: CREAR USUARIO -->
<dialog id="modal-crear" class="modal">
    <div class="modal-box max-w-2xl">
        <h3 class="font-bold text-lg">Crear nuevo usuario</h3>
        <div class="py-4">
            <form action="../../../Controllers/Profesional_apoyo/registrar_datos.php" method="POST" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text">Nombre</span>
                        </label>
                        <input type="text" placeholder="Nombre" name="nombre" class="input input-bordered w-full" required />
                    </div>
                    <div class="form-control">
                        <label class="label">
                        <span class="label-text">Apellido</span>
                        </label>
                        <input type="text" placeholder="Apellido" name="apellido" class="input input-bordered w-full" required />
                    </div>
                    <div class="form-control">
                        <label class="label">
                        <span class="label-text">Numero de Documento</span>
                        </label>
                        <select name="tipo_documento" class="select select-bordered w-full" required>
                            <option disabled selected>Seleccione un tipo de documento</option>
                            <option value="Cédula de Ciudadanía">Cédula de Ciudadanía</option>
                            <option value="Cédula de Extranjería">Cédula de Extranjería</option>
                            <option value="Tarjeta de Identidad">Tarjeta de Identidad</option>
                            <option value="Pasaporte">Pasaporte</option>
                        </select>
                    </div>
                    <div class="form-control">
                        <label class="label">
                        <span class="label-text">Numero de Documento</span>
                        </label>
                        <input type="number" placeholder="Numero de Documento" name="numero_documento" class="input input-bordered w-full" required />
                    </div>
                </div>            
                <div class="form-control">
                    <label class="label">
                        <span class="label-text">Email</span>
                    </label>
                    <input type="email" placeholder="Email" name="correo" class="input input-bordered w-full" required />
                </div>            
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label">
                        <span class="label-text">Contraseña</span>
                        </label>
                        <input type="password" placeholder="Contraseña" name="contrasena" class="input input-bordered w-full" required />
                    </div>
                    <div class="form-control">
                        <label class="label">
                        <span class="label-text">Confirmar Contraseña</span>
                        </label>
                        <input type="password" placeholder="Confirmar Contraseña" name="confirmar_contrasena"class="input input-bordered w-full" required />
                    </div>
                </div>            
                <div class="form-control">
                    <label class="label">
                        <span class="label-text">Rol</span>
                    </label>
                    <select class="select select-bordered w-full" name="rol" required>
                        <option disabled selected>Seleccione un rol</option>
                        <option value="Administrador">Administrador</option>
                        <option value="Profesional">Profesional</option>
                        <option value="Estudiante">Estudiante</option>
                    </select>
                </div>
                <div class="form-control">
                    <label class="label cursor-pointer justify-start gap-2">
                        <input type="checkbox" checked class="checkbox checkbox-primary" />
                        <span class="label-text">Usuario activo</span>
                    </label>
                </div>
                <div class="modal-action">
                    <form method="dialog">
                        <button class="btn">Cancelar</button>
                    </form>
                        <button class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</dialog>

<!-- MODAL: EDITAR USUARIO -->
<dialog id="modal-editar" class="modal">
    <div class="modal-box max-w-2xl">
        <h3 class="font-bold text-lg">Editar Usuario</h3>
        <div class="py-4">
            <form action="../../../Controllers/Profesional_apoyo/actualizar_datos.php" method="POST" class="space-y-4">
                <!-- ID oculto del usuario -->
                <input type="hidden" name="id_usuario" id="editar-id-usuario" />
                <!-- Nombre y Apellido -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text">Nombre</span>
                        </label>
                        <input name="nombre" type="text" class="input input-bordered w-full" required />
                    </div>
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text">Apellido</span>
                        </label>
                        <input name="apellido" type="text" class="input input-bordered w-full" required />
                    </div>
                </div>
                <!-- Correo -->
                <div class="form-control">
                    <label class="label">
                        <span class="label-text">Email</span>
                    </label>
                     <input name="correo" type="email" class="input input-bordered w-full" required />
                </div>
                <!-- Rol -->
                <div class="form-control">
                    <label class="label">
                        <span class="label-text">Rol</span>
                    </label>
                    <select name="rol" class="select select-bordered w-full" required>
                        <option value="Administrador">Administrador</option>
                        <option value="Profesional">Profesor</option>
                        <option value="Estudiante"  >Estudiante</option>
                    </select>
                </div>
                <!-- Estado (solo visual) -->
                <div class="form-control">
                    <label class="label cursor-pointer justify-start gap-2">
                        <input type="checkbox" checked class="checkbox checkbox-primary" disabled />
                        <span class="label-text">Usuario activo</span>
                    </label>
                </div>
                <!-- Botones -->
                <div class="modal-action">
                    <form method="dialog">
                        <button class="btn">Cancelar</button>
                    </form>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</dialog>

<!-- MODAL: CONSULTAR USUARIO -->
<dialog id="modal-consultar" class="modal">
    <div class="modal-box">
        <h3 class="font-bold text-lg">Consultar Usuario</h3>
        <div class="py-4">
            <p>Nombre: <span class="font-semibold">María González</span></p>
            <p>Email: <span class="font-semibold">maria.gonzalez@example.com</span></p>
            <p>Rol: <span class="font-semibold">Profesor</span></p>
            <p>Estado: <span class="font-semibold">Activo</span></p>
        </div>
        <div class="modal-action">
            <form action="../../../Controllers/Profesional_apoyo/consultar_datos.php" method="POST">
                <button class="btn">Cerrar</button>
            </form>
        </div>
    </div>
</dialog>

<!-- ===================================================
     SCRIPTS JS PARA FUNCIONALIDAD DE MODALES Y BOTONES
=================================================== -->
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    // Seleccionar todos los botones de editar
    const botonesEditar = document.querySelectorAll('.btn-editar');

    botonesEditar.forEach(boton => {
        boton.addEventListener('click', function () {
            // Obtener datos del botón
            const id = this.dataset.id;
            const nombre = this.dataset.nombre;
            const apellido = this.dataset.apellido;
            const correo = this.dataset.correo;
            const rol = this.dataset.rol;

            // Llenar los campos del modal
            document.querySelector('#editar-id').value = id;
            document.querySelector('#modal-editar input[name="nombre"]').value = nombre;
            document.querySelector('#modal-editar input[name="apellido"]').value = apellido;
            document.querySelector('#modal-editar input[name="correo"]').value = correo;
            document.querySelector('#modal-editar select[name="rol"]').value = rol;
        });
    });
});
</script>
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_SESSION['alerta'])): ?>
<script>
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true,
        background: '#ffffff',
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    Toast.fire({
        icon: '<?= $_SESSION['alerta']['tipo'] ?>',    // success, error, warning, etc.
        title: '<?= $_SESSION['alerta']['mensaje'] ?>' // Solo mostramos el mensaje como título
    });
</script>
<?php unset($_SESSION['alerta']); endif; ?>
</body>
</html>