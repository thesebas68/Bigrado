<?php
session_start();
include_once '../../../Models/Admin/models-usuarios.php';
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
        <?php include ("topbar_admin.php") ?>

        <!-- =============SECCIÓN PRINCIPAL=========== -->
        <main class="flex-1 p-4">
            <div class="flex flex-col gap-4">

                <!-- ============ENCABEZADO DE LA SECCIÓN================ -->
                <div class="flex justify-between items-center">
                    <h1 class="text-2xl font-bold">Bienvenido, <?= $nombreMostrar ?></h1>
                    <!-- <button class="btn btn-primary" onclick="document.getElementById('modal-crear').showModal()">
                        <i class="fi fi-rr-plus"></i>
                        Crear Usuario
                    </button> -->
                </div>        

                <!-- ======FILTROS Y BÚSQUEDA======== -->
                <!-- <div class="flex flex-col md:flex-row gap-4 bg-base-100 p-4 rounded-box shadow-sm">
                    <div class="flex-1">
                        <label class="input input-bordered flex items-center gap-2">
                            <input type="text" class="grow" placeholder="Buscar..." />
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4 opacity-70">
                                <path fill-rule="evenodd" d="M9.965 11.026a5 5 0 1 1 1.06-1.06l2.755 2.754a.75.75 0 1 1-1.06 1.06l-2.755-2.754ZM10.5 7a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" clip-rule="evenodd" />
                            </svg>
                        </label>
                    </div>
                    <div class="flex gap-2">
                        <select class="select select-bordered w-full max-w-xs">
                            <option disabled selected>Filtrar por rol</option>
                            <option>Administrador</option>
                            <option>Profesor</option>
                            <option>Estudiante</option>
                        </select>
                        <select class="select select-bordered w-full max-w-xs">
                            <option disabled selected>Filtrar por estado</option>
                            <option>Activos</option>
                            <option>Inactivos</option>
                            <option>Todos</option>
                        </select>
                    </div>
                </div>         -->

                <!-- ==================TABLA DE USUARIOS============= -->
                <!-- <div class="overflow-x-auto bg-base-100 rounded-box shadow-sm">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($listaUsuarios as $u): ?>
                            <tr>
                                <td><?= htmlspecialchars($u['id']) ?></td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="avatar">
                                            <div class="w-10 rounded-full">
                                                <img src="https://img.daisyui.com/images/stock/photo-1534528741775-53994a69daeb.webp" alt="Avatar" />
                                            </div>
                                        </div>
                                        <div>
                                            <div class="font-bold"><?= htmlspecialchars($u['Nombres'] . ' ' . $u['Apellidos']) ?></div>
                                            <div class="text-sm opacity-50"><?= htmlspecialchars($u['Correo_Electronico']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($u['Correo_Electronico']) ?></td>
                                <td><span class="badge badge-primary"><?= htmlspecialchars($u['Nombre_Rol']) ?></span></td>
                                <td>
                                    <span class="badge <?= $u['Estado_usuario'] == 'Activo' ? 'badge-success' : 'badge-error' ?>">
                                        <?= htmlspecialchars($u['Estado_usuario']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="flex gap-2">
                                        <button 
                                            class="btn btn-sm btn-outline btn-info btn-editar"
                                            data-id="<?= $u['id'] ?>"
                                            data-nombre="<?= htmlspecialchars($u['Nombres']) ?>"
                                            data-apellido="<?= htmlspecialchars($u['Apellidos']) ?>"
                                            data-correo="<?= htmlspecialchars($u['Correo_Electronico']) ?>"
                                            data-rol="<?= htmlspecialchars($u['Rol_usuario']) ?>"
                                            onclick="document.getElementById('modal-editar').showModal()"
                                        >
                                            <i class="fi fi-rr-pencil"></i>
                                        </button>
                                        <form method="POST" action="../../../Controllers/Admin/Usuarios/desactivar_usuario.php" class="form-desactivar">
                                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline btn-warning">
                                                    <i class="fi fi-rr-ban"></i>
                                                </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div> -->
            
                <!-- ================PAGINACIÓN================== -->
                <!-- <div class="flex justify-center">
                    <div class="join">
                        <button class="join-item btn">«</button>
                        <button class="join-item btn btn-active">1</button>
                        <button class="join-item btn">2</button>
                        <button class="join-item btn">3</button>
                        <button class="join-item btn">»</button>
                    </div>
                </div> -->
            </div>
        </main>
    </div>

    <!-- ============SIDEBAR LATERAL=============== -->
    <?php include ("sidebar_admin.php") ?>
</div>

<!-- =======================MODALES PARA ACCIONES DE USUARIO============== -->

<!-- MODAL: CREAR USUARIO -->
<dialog id="modal-crear" class="modal">
    <div class="modal-box max-w-2xl">
        <h3 class="font-bold text-lg">Crear nuevo usuario</h3>
        <div class="py-4">
            <form action="../../../Controllers/Admin/Usuarios/registrar_datos.php" method="POST" class="space-y-4">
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
            <form action="../../../Controllers/Admin/Usuarios/actualizar_datos.php" method="POST" class="space-y-4">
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
                        <option value="Profesional">Profesional</option>
                        <option value="Estudiante">Estudiante</option>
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
            <form action="../../../Controllers/Admin/Usuarios/consultar_datos.php" method="POST">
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
            document.querySelector('#editar-id-usuario').value = id;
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