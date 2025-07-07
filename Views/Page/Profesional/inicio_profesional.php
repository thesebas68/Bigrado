<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="../../Img/lOGO-BIGRADO_AZUL.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-regular-rounded/css/uicons-regular-rounded.css" />
    <title>Bigrado</title>
    
</head>
<body>

<div class="drawer lg:drawer-open">
    <input id="drawer-toggle" type="checkbox" class="drawer-toggle" />
    
    <!-- CONTENIDO PRINCIPAL -->
    <div class="drawer-content flex flex-col bg-base-200 min-h-screen">

    <!-- HEADER -->
    <?php include ("topbar_profesional.php") ?>

    <!-- CONTENIDO -->
    <main class="flex-1 p-4">
        <div class="flex flex-col gap-4">
            <!-- Encabezado de la sección -->
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold">Bienvenido [Nombre]</h1>
                <button class="btn btn-primary" onclick="document.getElementById('modal-crear').showModal()">
                    <i class="fi fi-rr-plus"></i>
                    Crear Usuario
                </button>
            </div>        
            <!-- Filtros y búsqueda -->
            <div class="flex flex-col md:flex-row gap-4 bg-base-100 p-4 rounded-box shadow-sm">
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
            </div>        
            <!-- Tabla de usuarios -->
            <div class="overflow-x-auto bg-base-100 rounded-box shadow-sm">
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
                        <!-- Ejemplo de fila de usuario -->
                        <tr>
                            <td>1</td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="avatar">
                                    <div class="w-10 rounded-full">
                                        <img src="https://img.daisyui.com/images/stock/photo-1534528741775-53994a69daeb.webp" alt="Avatar" />
                                    </div>
                                    </div>
                                    <div>
                                    <div class="font-bold">María González</div>
                                    <div class="text-sm opacity-50">maria@ejemplo.com</div>
                                    </div>
                                </div>
                            </td>
                            <td>maria@ejemplo.com</td>
                            <td><span class="badge badge-primary">Administrador</span></td>
                            <td><span class="badge badge-success">Activo</span></td>
                            <td>
                                <div class="flex gap-2">
                                    <button class="btn btn-sm btn-outline btn-info" onclick="document.getElementById('modal-editar').showModal()">
                                        <i class="fi fi-rr-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline btn-warning" onclick="document.getElementById('modal-desactivar').showModal()">
                                        <i class="fi fi-rr-ban"></i>
                                    </button>
                                    <!-- <button class="btn btn-sm btn-outline btn-error" onclick="document.getElementById('modal-eliminar').showModal()">
                                        <i class="fi fi-rr-trash"></i>
                                    </button> -->
                                </div>
                            </td>
                        </tr> 
                        
                        <tr>
                            <td>1</td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="avatar">
                                    <div class="w-10 rounded-full">
                                        <img src="https://img.daisyui.com/images/stock/photo-1534528741775-53994a69daeb.webp" alt="Avatar" />
                                    </div>
                                    </div>
                                    <div>
                                    <div class="font-bold">María González</div>
                                    <div class="text-sm opacity-50">maria@ejemplo.com</div>
                                    </div>
                                </div>
                            </td>
                            <td>maria@ejemplo.com</td>
                            <td><span class="badge badge-primary">Administrador</span></td>
                            <td><span class="badge badge-success">Activo</span></td>
                            <td>
                                <div class="flex gap-2">
                                    <button class="btn btn-sm btn-outline btn-info" onclick="document.getElementById('modal-editar').showModal()">
                                        <i class="fi fi-rr-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline btn-warning" onclick="document.getElementById('modal-desactivar').showModal()">
                                        <i class="fi fi-rr-ban"></i>
                                    </button>
                                    <!-- <button class="btn btn-sm btn-outline btn-error" onclick="document.getElementById('modal-eliminar').showModal()">
                                        <i class="fi fi-rr-trash"></i>
                                    </button> -->
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>1</td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="avatar">
                                    <div class="w-10 rounded-full">
                                        <img src="https://img.daisyui.com/images/stock/photo-1534528741775-53994a69daeb.webp" alt="Avatar" />
                                    </div>
                                    </div>
                                    <div>
                                    <div class="font-bold">María González</div>
                                    <div class="text-sm opacity-50">maria@ejemplo.com</div>
                                    </div>
                                </div>
                            </td>
                            <td>maria@ejemplo.com</td>
                            <td><span class="badge badge-primary">Administrador</span></td>
                            <td><span class="badge badge-success">Activo</span></td>
                            <td>
                                <div class="flex gap-2">
                                    <button class="btn btn-sm btn-outline btn-info" onclick="document.getElementById('modal-editar').showModal()">
                                        <i class="fi fi-rr-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline btn-warning" onclick="document.getElementById('modal-desactivar').showModal()">
                                        <i class="fi fi-rr-ban"></i>
                                    </button>
                                    <!-- <button class="btn btn-sm btn-outline btn-error" onclick="document.getElementById('modal-eliminar').showModal()">
                                        <i class="fi fi-rr-trash"></i>
                                    </button> -->
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        
        <!-- Paginación -->
        <div class="flex justify-center">
            <div class="join">
                <button class="join-item btn">«</button>
                <button class="join-item btn btn-active">1</button>
                <button class="join-item btn">2</button>
                <button class="join-item btn">3</button>
                <button class="join-item btn">»</button>
            </div>
        </div>
    </main>
</div>

<!-- SIDEBAR -->
<?php include ("sidebar_profesional.php") ?>

<!-- Modal para crear usuario -->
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
                        <input type="number" placeholder="Numero de Documento" name="numero de documento" class="input input-bordered w-full" required />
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
                        <option>Administrador</option>
                        <option>Profesional</option>
                        <option>Estudiante</option>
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

<!-- Modal para editar usuario -->
<dialog id="modal-editar" class="modal">
<div class="modal-box max-w-2xl">
    <h3 class="font-bold text-lg">Editar Usuario</h3>
    <div class="py-4">
    <form class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="form-control">
            <label class="label">
            <span class="label-text">Nombre</span>
            </label>
            <input type="text" value="María" class="input input-bordered w-full" required />
        </div>
        <div class="form-control">
            <label class="label">
            <span class="label-text">Apellido</span>
            </label>
            <input type="text" value="González" class="input input-bordered w-full" required />
        </div>
        </div>
        
        <div class="form-control">
            <label class="label">
            <span class="label-text">Email</span>
            </label>
            <input type="email" value="maria@ejemplo.com" class="input input-bordered w-full" required />
        </div>
        
        <div class="form-control">
            <label class="label">
            <span class="label-text">Rol</span>
            </label>
            <select class="select select-bordered w-full" required>
            <option>Administrador</option>
            <option selected>Profesor</option>
            <option>Estudiante</option>
            </select>
        </div>
        
        <div class="form-control">
            <label class="label cursor-pointer justify-start gap-2">
            <input type="checkbox" checked class="checkbox checkbox-primary" />
            <span class="label-text">Usuario activo</span>
            </label>
        </div>
        </form>
    </div>
    <div class="modal-action">
        <form method="dialog">
        <button class="btn">Cancelar</button>
        </form>
        <button class="btn btn-primary">Guardar Cambios</button>
    </div>
    </div>
</dialog>

<!-- Modal para desactivar usuario -->
<dialog id="modal-desactivar" class="modal">
    <div class="modal-box">
    <h3 class="font-bold text-lg">Desactivar Usuario</h3>
    <div class="py-4">
        <p>¿Estás seguro que deseas desactivar a <span class="font-semibold">María González</span>?</p>
        <p class="text-sm text-warning mt-2">El usuario no podrá acceder al sistema pero sus datos se mantendrán.</p>
    </div>
    <div class="modal-action">
        <form method="dialog">
        <button class="btn">Cancelar</button>
        </form>
        <button class="btn btn-warning">Desactivar</button>
    </div>
    </div>
</dialog>

<!-- Modal para eliminar usuario -->
<dialog id="modal-eliminar" class="modal">
    <div class="modal-box">
    <h3 class="font-bold text-lg">Eliminar Usuario</h3>
    <div class="py-4">
        <p>¿Estás seguro que deseas eliminar permanentemente a <span class="font-semibold">María González</span>?</p>
        <p class="text-sm text-error mt-2">Esta acción no se puede deshacer y todos los datos del usuario serán eliminados.</p>
    </div>
    <div class="modal-action">
        <form method="dialog">
        <button class="btn">Cancelar</button>
        </form>
        <button class="btn btn-error">Eliminar</button>
    </div>
    </div>
</dialog>

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<script>
// Aquí puedes agregar cualquier lógica JavaScript necesaria
// Por ejemplo, para manejar los formularios y las acciones
</script>
</body>
</html>