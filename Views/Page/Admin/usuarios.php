<?php

// INCLUSIÓN DEL MODELO Y OBTENCIÓN DE USUARIOS
// include_once '../../../Models/Admin/models-usuarios.php';
// $usuario = new crear_usuario();
// $listaUsuarios = $usuario->obtenerTodosLosUsuarios();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="../../Img/lOGO-BIGRADO_AZUL.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-regular-rounded/css/uicons-regular-rounded.css" />
    <title>Usuarios</title>
    
</head>
<body>

<div class="drawer lg:drawer-open">
    <input id="drawer-toggle" type="checkbox" class="drawer-toggle" />
    
    <!-- CONTENIDO PRINCIPAL -->
    <div class="drawer-content flex flex-col bg-base-200 min-h-screen">

    <!-- HEADER -->
    <?php include ("topbar_admin.php") ?>

    <!-- CONTENIDO -->
    <main class="flex-1 px-12 py-8">
        <div class="flex flex-col gap-4">
            <!-- Encabezado de la sección -->
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h1 class="text-2xl font-bold mb-3">Usuarios</h1>
                    <p class="text-sm text-gray-500">Crea, edita y gestiona usuarios.</p>
                </div>
                <div class="flex justify-end mb-4">
                    <label for="nuevo-usuario" class="btn btn-primary"><i class="fi fi-rr-plus"></i>Nuevo usuario</label>
                </div>
            </div>        
            <!-- Filtros y búsqueda -->
            <div>
                <div class="flex justify-end">
                    <button id="btn-filtro" onclick="toggleFiltro()" class="btn btn-xs btn-soft btn-primary"><i class="fi fi-rr-filter"></i>Filtro</button> <!-- Botón para mostrar filtros -->
                </div>

                <div id="bloque-filtro" class="hidden transition-all duration-300 ease-in-out">
                    <form class="flex flex-col md:flex-row gap-4 bg-base-100 p-3 rounded-box shadow-sm">
                        <div class="flex flex-1">
                            <label class="input input-bordered input-xs flex items-center gap-2">
                                <input type="text" class="grow input-xs" placeholder="Buscar usuario..." />
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4 opacity-70">
                                    <path fill-rule="evenodd" d="M9.965 11.026a5 5 0 1 1 1.06-1.06l2.755 2.754a.75.75 0 1 1-1.06 1.06l-2.755-2.754ZM10.5 7a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" clip-rule="evenodd" />
                                </svg>
                            </label>
                        </div>
                        <div class="flex flex-1 gap-2">
                            <select class="select select-bordered select-xs w-full max-w-xs">
                                <option disabled selected>Rol</option>
                                <option value="administrador">Administrador</option>
                                <option value="profesor">Profesor</option>
                                <option value="estudiante">Estudiante</option>
                            </select>

                            <select class="select select-bordered select-xs w-full max-w-xs">
                                <option disabled selected>Estado</option>
                                <option value="activos">Activos</option>
                                <option value="inactivos">Inactivos</option>
                                <option value="todos">Todos</option>
                            </select>
                        </div>
                        <div class="flex flex-1 justify-end gap-2">
                            <button type="submit" class="btn btn-xs btn-soft btn-primary"><i class="fi fi-rr-search"></i>Consultar</button> <!-- Botón para consultas específicas -->
                            <button onclick="cerrarFiltro()" class="btn btn-xs btn-soft btn-error"><i class="fi fi-rr-filter-slash"></i></button> <!-- Botón para ocultar y resetear filtros -->
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabla de usuarios -->
            <div class="overflow-x-auto bg-base-100 rounded-box shadow-sm">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>                            
                            <th>Identificación</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Ejemplo de de datos estáticos -->
                        <tr>
                            <td>1</td>
                            <td>
                                <div class="flex items-center gap-3">                                    
                                    <div>
                                        <div class="font-bold">{{ Nombre }} {{ Apellido }}</div> <!-- Intentar manejar nombre y apellido como datos independientes, si no es posible, manejar un solo campo -->
                                        <div class="text-sm opacity-50">maria@ejemplo.com</div>
                                    </div>
                                </div>
                            </td>
                            <td>1022123456</td>
                            <td><span class="badge bg-indigo-100 text-indigo-700 border-0">Administrador</span></td>
                            <td><span class="badge bg-emerald-100 text-emerald-700 border-0">Activo</span></td>
                            <td>
                                <div class="flex gap-2">
                                    <div class="flex justify-end">
                                        <label for="detalle-usuario" class="btn btn-sm btn-outline btn-success"><i class="fi fi-rr-search"></i></label>
                                    </div>
                                    <div class="flex justify-end">
                                        <label for="editar-usuario" class="btn btn-sm btn-outline btn-info"><i class="fi fi-rr-pencil"></i></label>
                                    </div>
                                    <div class="flex justify-end">
                                        <label for="desactivar-usuario" class="btn btn-sm btn-outline btn-warning"><i class="fi fi-rr-circle"></i></label>
                                    </div>  
                                    <div class="flex justify-end">
                                        <label for="eliminar-usuario" class="btn btn-sm btn-outline btn-error"><i class="fi fi-rr-trash"></i></label>
                                    </div>
                                </div>
                            </td>
                        </tr>                
                        <tr>
                            <td>1</td>
                            <td>
                                <div class="flex items-center gap-3">                                    
                                    <div>
                                        <div class="font-bold">{{ Nombre }} {{ Apellido }}</div> <!-- Intentar manejar nombre y apellido como datos independientes, si no es posible, manejar un solo campo -->
                                        <div class="text-sm opacity-50">camilo@ejemplo.com</div>
                                    </div>
                                </div>
                            </td>
                            <td>1065189324</td>
                            <td><span class="badge bg-pink-100 text-pink-700 border-0">Profesor</span></td>
                            <td><span class="badge bg-emerald-100 text-emerald-700 border-0">Activo</span></td>
                            <td>
                                <div class="flex gap-2">
                                    <div class="flex justify-end">
                                        <label for="detalle-usuario" class="btn btn-sm btn-outline btn-success"><i class="fi fi-rr-search"></i></label>
                                    </div>
                                    <div class="flex justify-end">
                                        <label for="editar-usuario" class="btn btn-sm btn-outline btn-info"><i class="fi fi-rr-pencil"></i></label>
                                    </div>
                                    <div class="flex justify-end">
                                        <label for="desactivar-usuario" class="btn btn-sm btn-outline btn-warning"><i class="fi fi-rr-circle"></i></label>
                                    </div>  
                                    <div class="flex justify-end">
                                        <label for="eliminar-usuario" class="btn btn-sm btn-outline btn-error"><i class="fi fi-rr-trash"></i></label>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>
                                <div class="flex items-center gap-3">                                    
                                    <div>
                                        <div class="font-bold">{{ Nombre }} {{ Apellido }}</div> <!-- Intentar manejar nombre y apellido como datos independientes, si no es posible, manejar un solo campo -->
                                        <div class="text-sm opacity-50">pedro@ejemplo.com</div>
                                    </div>
                                </div>
                            </td>
                            <td>1023258417</td>
                            <td><span class="badge bg-cyan-100 text-cyan-700 border-0">Estudiante</span></td>
                            <td><span class="badge bg-rose-100 text-rose-700 border-0">Inactivo</span></td>
                            <td>
                                <div class="flex gap-2">
                                    <div class="flex justify-end">
                                        <label for="detalle-usuario" class="btn btn-sm btn-outline btn-success"><i class="fi fi-rr-search"></i></label>
                                    </div>
                                    <div class="flex justify-end">
                                        <label for="editar-usuario" class="btn btn-sm btn-outline btn-info"><i class="fi fi-rr-pencil"></i></label>
                                    </div>
                                    <div class="flex justify-end">
                                        <label for="desactivar-usuario" class="btn btn-sm btn-outline btn-warning"><i class="fi fi-rr-circle"></i></label>
                                    </div>  
                                    <div class="flex justify-end">
                                        <label for="eliminar-usuario" class="btn btn-sm btn-outline btn-error"><i class="fi fi-rr-trash"></i></label>
                                    </div>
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
<?php include ("sidebar_admin.php") ?>

<!-- Modal para crear usuario -->
<input type="checkbox" id="nuevo-usuario" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box max-w-xl max-h-[85vh] overflow-y-auto">
        <h3 class="font-bold text-lg mb-4">Crear nuevo usuario</h3>
        <!-- Formulario de registro -->
        <div class="py-4">
            <form class="space-y-4" method="POST" enctype="multipart/form-data" action="../../../Controllers/Admin/Usuarios/registrar_datos.php">
                <div class="form-control">
                    <h2 class="mb-3">Tipo de usuario</h2>
                    <label class="label"><span class="label-text">Rol</span></label>
                    <select class="select select-bordered w-full" name="rol" required>
                        <option value="" disabled selected>Seleccione un rol</option>
                        <option value="Administrador">Administrador</option>
                        <option value="Profesional">Profesional</option>
                        <option value="Estudiante">Estudiante</option>
                    </select>
                </div>
                
                <div>
                    <h2 class="mb-3">Información de personal</h2>
                    <div class="flex justify-center mb-4">
                        <div class="form-control">
                            <div class="flex justify-between items-center mb-2">
                                <label class="label"><span class="label-text">Foto de perfil</span></label>
                                <label id="resetButton" class="cursor-pointer label"><i class="fi fi-rr-replace"></i></label>
                            </div>
                            <label for="fotoInput" class="cursor-pointer relative w-32 h-32 mx-auto">
                                <img id="preview" src="../../Img/character.png" class="w-32 h-32 object-cover rounded-full border hover:opacity-80 transition-opacity duration-200 border-base-300" />
                                <input type="file" id="fotoInput" name="fotoInput" accept="image/*" class="hidden" />
                            </label>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Nombre</span></label>
                            <input type="text" class="input input-bordered w-full" name="nombre" required />
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Apellido</span></label>
                            <input type="text" class="input input-bordered w-full" name="apellido" required />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Tipo de identificación</span></label>
                            <select class="select select-bordered w-full" name="tipo_id" required>
                                <option value="" disabled selected>Selecciona una opción</option>
                                <option value="CC">Cédula</option>
                                <option value="TI">Tarjeta de identidad</option>
                                <option value="CE">Cédula extranjera</option>
                            </select>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Número de identificación</span></label>
                            <input type="text" class="input input-bordered w-full" name="numero_id" required />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Fecha de nacimiento</span></label>
                            <input type="date" class="input input-bordered w-full" name="fecha_nac" required />
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Lugar de nacimiento</span></label>
                            <input type="text" class="input input-bordered w-full" name="lugar_nac" required />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Género</span></label>
                            <select class="select select-bordered w-full" name="genero" required>
                                <option value="" disabled selected>Selecciona</option>
                                <option value="M">Masculino</option>
                                <option value="F">Femenino</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Nacionalidad</span></label>
                            <input type="text" class="input input-bordered w-full" name="nacionalidad" required />
                        </div>
                    </div>
                </div>

                <hr class="border-base-300">

                <!-- Información de contacto -->
                <div>
                    <h2 class="mb-3 mt-3">Información de contacto</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Dirección</span></label>
                        <input type="text" class="input input-bordered w-full" name="direccion" required/>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">                        
                        <div class="form-control">
                            <label class="label"><span class="label-text">Ciudad</span></label>
                            <input type="text" class="input input-bordered w-full" name="ciudad" required/>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Departamento</span></label>
                            <input type="text" class="input input-bordered w-full" name="departamento" required/>
                        </div>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Correo electrónico</span></label>
                        <input type="email" class="input input-bordered w-full" name="correo" required/>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Teléfono</span></label>
                            <input type="text" class="input input-bordered w-full" name="telefono" required/>
                        </div>                        
                    </div>
                </div>   
                
                <hr class="border-base-300">

                <!-- Contacto de emergencia -->
                <div>
                    <h2 class="mb-3 mt-3">Contacto de emergencia</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Nombre</span></label>
                        <input type="text" class="input input-bordered w-full" name="nombre_emergencia" /> <!-- required -->
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">                        
                        <div class="form-control">
                            <label class="label"><span class="label-text">Parentesco</span></label>
                            <input type="text" class="input input-bordered w-full" name="parentesco" /> <!-- required -->
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Teléfono</span></label>
                            <input type="text" class="input input-bordered w-full" name="telefono_emergencia" /> <!-- required -->
                        </div>
                    </div>
                </div>
                
                <hr class="border-base-300">

                <!-- Seguridad -->
                <div>
                    <h2 class="mb-3 mt-3">Seguridad</h2>                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Contraseña</span></label>
                            <input type="password" class="input input-bordered w-full" name="password" required />
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Confirmar contraseña</span></label>
                            <input type="password" class="input input-bordered w-full" name="c_password" required />
                        </div>
                    </div>  
                </div>
                
                <!-- <div class="form-control">
                    <label class="label cursor-pointer justify-start gap-2">
                        <input type="checkbox" checked class="checkbox checkbox-primary" />
                        <span class="label-text">Usuario activo</span>
                    </label>
                </div> -->

                <!-- Botones del modal -->
                <div class="flex justify-end gap-2 mt-6">
                    <label for="nuevo-usuario" class="btn">Cancelar</label>
                    <button type="submit" class="btn btn-primary">Crear Usuario</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para consultar usuario -->
<input type="checkbox" id="detalle-usuario" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box max-w-xl max-h-[85vh] overflow-y-auto">
        <h3 class="font-bold text-lg mb-4">Detalle de usuario</h3>
        <!-- Formulario de registro -->
        <div class="py-4">
            <form class="space-y-4">
                <div class="form-control">
                    <h2 class="mb-3">Tipo de usuario</h2>
                    <label class="label"><span class="label-text">Rol</span></label>
                    <select class="select select-bordered w-full" required disabled readonly>
                        <option disabled selected>Seleccione un rol</option>
                        <option>Administrador</option>
                        <option>Profesional</option>
                        <option>Estudiante</option>
                    </select>
                </div>
                
                <div>
                    <h2 class="mb-3">Información de personal</h2>
                    <div class="flex justify-center mb-4">
                        <div class="form-control">
                            <div class="flex justify-center items-center mb-2">
                                <label class="label"><span class="label-text">Foto de perfil</span></label>
                            </div>
                            <label class="cursor-pointer relative w-32 h-32 mx-auto">
                                <img id="preview" src="../../Img/character.png" class="w-32 h-32 object-cover rounded-full border border-base-300" />
                            </label> 
                        </div>                       
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Nombre</span></label>
                            <input type="text" class="input input-bordered w-full" required disabled readonly/>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Apellido</span></label>
                            <input type="text" class="input input-bordered w-full" required disabled readonly/>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Tipo de identificación</span></label>
                            <select class="select select-bordered w-full" name="tipo_id" required disabled readonly>
                                <option value="" disabled selected>Selecciona una opción</option>
                                <option value="CC">Cédula</option>
                                <option value="TI">Tarjeta de identidad</option>
                                <option value="CE">Cédula extranjera</option>
                            </select>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Número de identificación</span></label>
                            <input type="text" class="input input-bordered w-full" name="numero_id" required disabled readonly/>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Fecha de nacimiento</span></label>
                            <input type="date" class="input input-bordered w-full" name="fecha_nac" required disabled readonly/>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Lugar de nacimiento</span></label>
                            <input type="text" class="input input-bordered w-full" name="lugar_nac" required disabled readonly/>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Género</span></label>
                            <select class="select select-bordered w-full" name="genero" required disabled readonly>
                                <option value="" disabled selected>Selecciona</option>
                                <option value="M">Masculino</option>
                                <option value="F">Femenino</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Nacionalidad</span></label>
                            <input type="text" class="input input-bordered w-full" name="nacionalidad" required disabled readonly/>
                        </div>
                    </div>
                </div>

                <hr class="border-base-300">

                <!-- Información de contacto -->
                <div>
                    <h2 class="mb-3 mt-3">Información de contacto</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Dirección</span></label>
                        <input type="text" class="input input-bordered w-full" name="direccion" required disabled readonly/>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">                        
                        <div class="form-control">
                            <label class="label"><span class="label-text">Ciudad</span></label>
                            <input type="text" class="input input-bordered w-full" name="ciudad" required disabled readonly/>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Departamento</span></label>
                            <input type="text" class="input input-bordered w-full" name="departamento" required disabled readonly/>
                        </div>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Correo electrónico</span></label>
                        <input type="email" class="input input-bordered w-full" name="correo" required disabled readonly/>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Teléfono</span></label>
                            <input type="text" class="input input-bordered w-full" name="telefono" required disabled readonly/>
                        </div>                        
                    </div>
                </div>   
                
                <hr class="border-base-300">

                <!-- Contacto de emergencia -->
                <div>
                    <h2 class="mb-3 mt-3">Contacto de emergencia</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Nombre</span></label>
                        <input type="text" class="input input-bordered w-full" name="nombre_emergencia" required disabled readonly/>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">                        
                        <div class="form-control">
                            <label class="label"><span class="label-text">Parentesco</span></label>
                            <input type="text" class="input input-bordered w-full" name="parentesco" required disabled readonly/>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Teléfono</span></label>
                            <input type="text" class="input input-bordered w-full" name="telefono_emergencia" required disabled readonly/>
                        </div>
                    </div>
                </div>

                <!-- Botones del modal -->
                <div class="flex justify-end gap-2 mt-6">
                    <label for="detalle-usuario" class="btn">Cerrar detalle</label>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para editar usuario -->
<input type="checkbox" id="editar-usuario" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box max-w-xl max-h-[85vh] overflow-y-auto">
        <h3 class="font-bold text-lg mb-4">Editar usuario</h3>
        <!-- Formulario de registro -->
        <div class="py-4">
            <form class="space-y-4" method="POST" action="">
                <div class="form-control">
                    <h2 class="mb-3">Tipo de usuario</h2>
                    <label class="label"><span class="label-text">Rol</span></label>
                    <select class="select select-bordered w-full" required>
                        <option disabled selected>Seleccione un rol</option>
                        <option>Administrador</option>
                        <option>Profesional</option>
                        <option>Estudiante</option>
                    </select>
                </div>
                
                <div>
                    <h2 class="mb-3">Información de personal</h2>
                    <div class="flex justify-center mb-4">
                        <div class="form-control">
                            <div class="flex justify-between items-center mb-2">
                                <label class="label"><span class="label-text">Foto de perfil</span></label>
                                <label id="resetButton" class="cursor-pointer label"><i class="fi fi-rr-replace"></i></label>
                            </div>
                            <label for="fotoInput" class="cursor-pointer relative w-32 h-32 mx-auto">
                                <img id="preview" src="../../Img/character.png" class="w-32 h-32 object-cover rounded-full border hover:opacity-80 transition-opacity duration-200 border-base-300" />
                                <input type="file" id="fotoInput" accept="image/*" class="hidden" />
                            </label> 
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Nombre</span></label>
                            <input type="text" class="input input-bordered w-full" required />
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Apellido</span></label>
                            <input type="text" class="input input-bordered w-full" required />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Tipo de identificación</span></label>
                            <select class="select select-bordered w-full" name="tipo_id" required>
                                <option value="" disabled selected>Selecciona una opción</option>
                                <option value="CC">Cédula</option>
                                <option value="TI">Tarjeta de identidad</option>
                                <option value="CE">Cédula extranjera</option>
                            </select>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Número de identificación</span></label>
                            <input type="text" class="input input-bordered w-full" name="numero_id" required />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Fecha de nacimiento</span></label>
                            <input type="date" class="input input-bordered w-full" name="fecha_nac" required />
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Lugar de nacimiento</span></label>
                            <input type="text" class="input input-bordered w-full" name="lugar_nac" required />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Género</span></label>
                            <select class="select select-bordered w-full" name="genero" required>
                                <option value="" disabled selected>Selecciona</option>
                                <option value="M">Masculino</option>
                                <option value="F">Femenino</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Nacionalidad</span></label>
                            <input type="text" class="input input-bordered w-full" name="nacionalidad" required />
                        </div>
                    </div>
                </div>

                <hr class="border-base-300">

                <!-- Información de contacto -->
                <div>
                    <h2 class="mb-3 mt-3">Información de contacto</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Dirección</span></label>
                        <input type="text" class="input input-bordered w-full" name="direccion" required/>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">                        
                        <div class="form-control">
                            <label class="label"><span class="label-text">Ciudad</span></label>
                            <input type="text" class="input input-bordered w-full" name="ciudad" required/>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Departamento</span></label>
                            <input type="text" class="input input-bordered w-full" name="departamento" required/>
                        </div>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Correo electrónico</span></label>
                        <input type="email" class="input input-bordered w-full" name="correo" required/>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Teléfono</span></label>
                            <input type="text" class="input input-bordered w-full" name="telefono" required/>
                        </div>                        
                    </div>
                </div>   
                
                <hr class="border-base-300">

                <!-- Contacto de emergencia -->
                <div>
                    <h2 class="mb-3 mt-3">Contacto de emergencia</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Nombre</span></label>
                        <input type="text" class="input input-bordered w-full" name="nombre_emergencia" required/>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">                        
                        <div class="form-control">
                            <label class="label"><span class="label-text">Parentesco</span></label>
                            <input type="text" class="input input-bordered w-full" name="parentesco" required/>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Teléfono</span></label>
                            <input type="text" class="input input-bordered w-full" name="telefono_emergencia" required/>
                        </div>
                    </div>
                </div>

                <!-- Botones del modal -->
                <div class="flex justify-end gap-2 mt-6">
                    <label for="editar-usuario" class="btn">Cancelar</label>
                    <button type="submit" class="btn btn-primary">Editar Usuario</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para desactivar usuario -->
<input type="checkbox" id="desactivar-usuario" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box rounded-xl">
        <h3 class="font-bold text-lg mb-4">Desactivar usuario</h3>
        <div class="py-4">
            <p>¿Estás seguro que deseas desactivar a <span class="font-semibold">María González</span>?</p>
            <p class="text-sm text-warning mt-2">Puedes reactivarlo si lo deseas.</p>
        </div>
        <div class="flex justify-end gap-2 mt-4">
            <label for="desactivar-usuario" class="btn">Cancelar</label>
            <button type="submit" class="btn btn-warning">Desactivar usuario</button>
        </div>
    </div>
</div>

<!-- Modal para eliminar usuarios -->
<input type="checkbox" id="eliminar-usuario" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box rounded-xl">
        <h3 class="font-bold text-lg mb-4">Eliminar usuario</h3>
        <div class="py-4">
            <p>¿Estás seguro que deseas eliminar permanentemente a <span class="font-semibold">María González</span>?</p>
            <p class="text-sm text-error mt-2">Esta acción no se puede deshacer y todos los datos del usuario serán eliminados.</p>
        </div>
        <div class="flex justify-end gap-2 mt-4">
            <label for="eliminar-usuario" class="btn">Cancelar</label>
            <button type="submit" class="btn btn-error">Eliminar usuario</button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<script src="../../Js/filtrobusqueda.js"></script>
<script src="../../Js/fotousuario.js"></script>
</body>
</html>