<?php

// INCLUSIÓN DEL MODELO Y OBTENCIÓN DE USUARIOS
session_start();
include_once '../../../Models/Admin/models-usuarios.php';
$usuario = new crear_usuario();
$listaUsuarios = $usuario->obtenerTodosLosUsuarios();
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
                            <th>Correo electrónico</th>
                            <th>Identificación</th>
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
                                         <!-- Mostrar la imagen del usuario  -->

                                        <div class="avatar">
                                            <div class="w-10 h-10 rounded-full ring-1 ring-gray-200">
                                                <?php 
                                                // Verificar si existe la imagen y es accesible
                                                $rutaImagen = !empty($u['ruta_foto']) ? 
                                                    str_replace('../../../Assets', '../../Assets', $u['ruta_foto']) : 
                                                    '../../Img/character.png';
                                                
                                                $rutaCompleta = str_replace('../../', '../../../', $rutaImagen);
                                                ?>
                                                
                                                <?php if (!empty($u['ruta_foto']) && file_exists($rutaCompleta)): ?>
                                                    <img src="<?= htmlspecialchars($rutaImagen) ?>" 
                                                        alt="Foto de <?= htmlspecialchars($u['Nombres'] . ' ' . $u['Apellidos']) ?>"
                                                        class="object-cover w-full h-full"
                                                        loading="lazy"
                                                        onerror="this.src='../../Img/character.png'" />
                                                <?php else: ?>
                                                    <!-- Mostrar iniciales como fallback elegante -->
                                                    <div class="bg-neutral text-neutral-content w-full h-full flex items-center justify-center rounded-full">
                                                        <span class="text-xs font-bold">
                                                            <?= strtoupper(substr($u['Nombres'], 0, 1) . substr($u['Apellidos'], 0, 1)) ?>
                                                        </span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <!-- Mostrar el nombre del usuario y el correo electrónico -->
                                        <div>
                                            <div class="font-bold"><?= htmlspecialchars($u['Nombres'] . ' ' . $u['Apellidos']) ?></div>
                                            <div class="text-sm opacity-50"><?= htmlspecialchars($u['Correo_Electronico']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($u['Correo_Electronico']) ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($u['Tipo_Identificacion'] ?? ' ') ?> :</strong> <?= htmlspecialchars($u['Numero_Identificacion'] ?? '') ?>
                                </td>
                                <td><span class="badge <?= 
                                    $u['Nombre_Rol'] == 'Administrador' ? 'bg-indigo-100 text-indigo-700' : 
                                    ($u['Nombre_Rol'] == 'Profesor' ? 'bg-pink-100 text-pink-700' : 'bg-cyan-100 text-cyan-700') 
                                    ?> border-0"><?= htmlspecialchars($u['Nombre_Rol']) ?></span></td>
                                <td><span class="badge <?= $u['Estado_usuario'] == 'Activo' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' ?> border-0">
                                    <?= htmlspecialchars($u['Estado_usuario']) ?>
                                </span></td>
                                <td>
                                    <div class="flex gap-2">
                                        <!-- Botón Consultar -->
                                        <label for="detalle-usuario" class="btn btn-sm btn-outline btn-success btn-consultar"
                                            data-id="<?= $u['id'] ?>"
                                            data-nombre="<?= htmlspecialchars($u['Nombres']) ?>"
                                            data-apellido="<?= htmlspecialchars($u['Apellidos']) ?>"
                                            data-correo="<?= htmlspecialchars($u['Correo_Electronico']) ?>"
                                            data-tipo-identificacion="<?= htmlspecialchars($u['Tipo_Identificacion'] ?? '') ?>"
                                            data-numero-identificacion="<?= htmlspecialchars($u['Numero_Identificacion'] ?? '') ?>"
                                            data-rol="<?= htmlspecialchars($u['Nombre_Rol']) ?>"
                                            data-estado="<?= htmlspecialchars($u['Estado_usuario']) ?>"
                                            data-foto="<?= htmlspecialchars($u['Foto_Perfil'] ?? '') ?>"
                                            data-fecha-nac="<?= htmlspecialchars($u['Fecha_Nacimiento'] ?? '') ?>"
                                            data-lugar-nac="<?= htmlspecialchars($u['Lugar_Nacimiento'] ?? '') ?>"
                                            data-genero="<?= htmlspecialchars($u['Genero'] ?? '') ?>"
                                            data-nacionalidad="<?= htmlspecialchars($u['Nacionalidad'] ?? '') ?>"
                                            data-direccion="<?= htmlspecialchars($u['Direccion'] ?? '') ?>"
                                            data-ciudad="<?= htmlspecialchars($u['Ciudad'] ?? '') ?>"
                                            data-departamento="<?= htmlspecialchars($u['Departamento'] ?? '') ?>"
                                            data-telefono="<?= htmlspecialchars($u['Telefono'] ?? '') ?>"
                                            data-nombre-emergencia="<?= htmlspecialchars($u['Nombre_Emergencia'] ?? '') ?>"
                                            data-parentesco="<?= htmlspecialchars($u['Parentesco_Emergencia'] ?? '') ?>"
                                            data-telefono-emergencia="<?= htmlspecialchars($u['Telefono_Emergencia'] ?? '') ?>">
                                            <i class="fi fi-rr-search"></i>
                                        </label>
                                        
                                        <!-- Botón Editar -->
                                        <label for="editar-usuario" class="btn btn-sm btn-outline btn-info btn-editar"
                                            data-id="<?= $u['id'] ?>"
                                            data-nombre="<?= htmlspecialchars($u['Nombres'] ?? '') ?>"
                                            data-apellido="<?= htmlspecialchars($u['Apellidos'] ?? '') ?>"
                                            data-correo="<?= htmlspecialchars($u['Correo_Electronico'] ?? '') ?>"
                                            data-rol="<?= htmlspecialchars($u['Rol_usuario'] ?? '') ?>"
                                            data-tipo-documento="<?= htmlspecialchars($u['Tipo_Identificacion'] ?? '') ?>"
                                            data-numero-documento="<?= htmlspecialchars($u['Numero_Identificacion'] ?? '') ?>"
                                            data-foto="<?= htmlspecialchars($u['Foto_Perfil'] ?? '') ?>"
                                            data-fecha-nac="<?= htmlspecialchars($u['Fecha_Nacimiento'] ?? '') ?>"
                                            data-lugar-nac="<?= htmlspecialchars($u['Lugar_Nacimiento'] ?? '') ?>"
                                            data-genero="<?= htmlspecialchars($u['Genero'] ?? '') ?>"
                                            data-nacionalidad="<?= htmlspecialchars($u['Nacionalidad'] ?? '') ?>"
                                            data-direccion="<?= htmlspecialchars($u['Direccion'] ?? '') ?>"
                                            data-ciudad="<?= htmlspecialchars($u['Ciudad'] ?? '') ?>"
                                            data-departamento="<?= htmlspecialchars($u['Departamento'] ?? '') ?>"
                                            data-telefono="<?= htmlspecialchars($u['Telefono'] ?? '') ?>"
                                            data-nombre-emergencia="<?= htmlspecialchars($u['Nombre_Emergencia'] ?? '') ?>"
                                            data-parentesco="<?= htmlspecialchars($u['Parentesco_Emergencia'] ?? '') ?>"
                                            data-telefono-emergencia="<?= htmlspecialchars($u['Telefono_Emergencia'] ?? '') ?>">
                                            <i class="fi fi-rr-pencil"></i>
                                        </label>
                                        
                                        <!-- Botón Desactivar/Activar -->
                                        
                                        <button type="button" onclick="confirmarCambioEstado(this)" 
                                            class="btn btn-sm btn-outline <?= $u['Estado_usuario'] === 'A' ? 'btn-warning' : 'btn-success' ?>"
                                            data-id="<?= $u['id'] ?>"
                                            data-nombre="<?= htmlspecialchars($u['Nombres'].' '.$u['Apellidos']) ?>"
                                            data-estado="<?= $u['Estado_usuario'] === 'A' ? 'Desactivar' : 'Activar' ?>"
                                            title="<?= $u['Estado_usuario'] === 'A' ? 'Desactivar usuario' : 'Activar usuario' ?>">
                                            <i class="fi fi-rr-circle"></i>
                                        </button>

                                        <!-- Botón Eliminar -->
                                        <button type="button" onclick="confirmarEliminacion(this)" 
                                        class="btn btn-sm btn-outline btn-error"
                                        data-id="<?= $u['id'] ?>"
                                        data-nombre="<?= htmlspecialchars($u['Nombres'].' '.$u['Apellidos']) ?>">
                                        <i class="fi fi-rr-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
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
            <form class="space-y-4" method="POST" enctype="multipart/form-data" action="../../../Controllers/Admin/Usuarios/contr-usuarios-Reg.php">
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
                            <select class="select select-bordered w-full" name="crear_genero" required>
                                <option value="" disabled selected>Selecciona</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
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
                    <input type="text" id="rol-usuario" class="input input-bordered w-full" disabled readonly>
                </div>
                
                <div>
                    <h2 class="mb-3">Información de personal</h2>
                    <div class="flex justify-center mb-4">
                        <div class="form-control">
                            <div class="flex justify-center items-center mb-2">
                                <label class="label"><span class="label-text">Foto de perfil</span></label>
                            </div>
                            <label class="cursor-pointer relative w-32 h-32 mx-auto">
                                <img id="foto-perfil" src="../../Img/character.png" class="w-32 h-32 object-cover rounded-full border border-base-300" disabled/>
                            </label> 
                        </div>                       
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Nombre</span></label>
                            <input type="text" id="nombre-usuario" class="input input-bordered w-full"  disabled readonly/>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Apellido</span></label>
                            <input type="text" id="apellido-usuario" class="input input-bordered w-full"  disabled readonly/>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Tipo de identificación</span></label>
                            <input type="text" id="tipo-identificacion" class="input input-bordered w-full" disabled readonly>
                            <!-- <select id="tipo-identificacion" class="select select-bordered w-full"  disabled readonly>
                                <option value="" disabled selected>Selecciona una opción</option>
                                <option value="CC">Cédula</option>
                                <option value="TI">Tarjeta de identidad</option>
                                <option value="CE">Cédula extranjera</option>
                            </select> -->
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Número de identificación</span></label>
                            <input type="text" id="numero-identificacion" class="input input-bordered w-full"  disabled readonly/>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Fecha de nacimiento</span></label>
                            <input type="date" id="fecha-nacimiento" class="input input-bordered w-full"  disabled readonly/>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Lugar de nacimiento</span></label>
                            <input type="text" id="lugar-nacimiento" class="input input-bordered w-full" required disabled readonly/>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Género</span></label>
                            <input type="text" id="genero-usuario" class="input input-bordered w-full"  disabled readonly/>                        
                            <!-- <select id="genero-usuario" class="select select-bordered w-full"  disabled readonly>
                                <option value="" disabled selected>Selecciona</option>
                                <option value="M">Masculino</option>
                                <option value="F">Femenino</option>
                                <option value="Otro">Otro</option>
                            </select> -->
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Nacionalidad</span></label>
                            <input type="text" id="nacionalidad-usuario" class="input input-bordered w-full"  disabled readonly/>
                        </div>
                    </div>
                </div>

                <hr class="border-base-300">

                <!-- Información de contacto -->
                <div>
                    <h2 class="mb-3 mt-3">Información de contacto</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Dirección</span></label>
                        <input type="text" id="direccion-usuario" class="input input-bordered w-full"  disabled readonly/>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">                        
                        <div class="form-control">
                            <label class="label"><span class="label-text">Ciudad</span></label>
                            <input type="text" id="ciudad-usuario" class="input input-bordered w-full"  disabled readonly/>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Departamento</span></label>
                            <input type="text" id="departamento-usuario" class="input input-bordered w-full"  disabled readonly/>
                        </div>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Correo electrónico</span></label>
                        <input type="email" id="correo-usuario" class="input input-bordered w-full"  disabled readonly/>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Teléfono</span></label>
                            <input type="text" id="telefono-usuario" class="input input-bordered w-full"  disabled readonly/>
                        </div>                        
                    </div>
                </div>   
                
                <hr class="border-base-300">

                <!-- Contacto de emergencia -->
                <div>
                    <h2 class="mb-3 mt-3">Contacto de emergencia</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Nombre</span></label>
                        <input type="text" id="nombre-emergencia" class="input input-bordered w-full"  disabled readonly/>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">                        
                        <div class="form-control">
                            <label class="label"><span class="label-text">Parentesco</span></label>
                            <input type="text" id="parentesco-emergencia" class="input input-bordered w-full"  disabled readonly/>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Teléfono</span></label>
                            <input type="text" id="telefono-emergencia" class="input input-bordered w-full"  disabled readonly/>
                        </div>
                    </div>
                </div>

                <!-- Estado del usuario -->
                <div class="form-control">
                    <label class="label"><span class="label-text">Estado</span></label>
                    <input type="text" id="estado-usuario" class="input input-bordered w-full"  disabled readonly/>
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
            <form class="space-y-4" method="POST" action="../../../Controllers/Admin/Usuarios/contr-usuarios-Edit.php" enctype="multipart/form-data">
                <input type="hidden" name="id_usuario" id="id_usuario">
                <input type="hidden" name="foto_actual" id="foto_actual">
                
                <div class="form-control">
                    <h2 class="mb-3">Tipo de usuario</h2>
                    <label class="label"><span class="label-text">Rol</span></label>
                    <select class="select select-bordered w-full" name="rol" id="rol" required>
                        <option disabled value="">Seleccione un rol</option>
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
                                <input type="file" id="fotoInput" name="foto" accept="image/*" class="hidden" />
                            </label> 
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Nombre</span></label>
                            <input type="text" name="nombre" id="nombre" class="input input-bordered w-full" required />
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Apellido</span></label>
                            <input type="text" name="apellido" id="apellido" class="input input-bordered w-full" required />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Tipo de identificación</span></label>
                            <select class="select select-bordered w-full" name="tipo_id" id="tipo_id" required>
                                <option value="" disabled selected>Selecciona una opción</option>
                                <option value="CC">Cédula</option>
                                <option value="TI">Tarjeta de identidad</option>
                                <option value="CE">Cédula extranjera</option>
                            </select>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Número de identificación</span></label>
                            <input type="text" name="numero_id" id="numero_id" class="input input-bordered w-full" required />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Fecha de nacimiento</span></label>
                            <input type="date" name="fecha_nac" id="fecha_nac" class="input input-bordered w-full" required />
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Lugar de nacimiento</span></label>
                            <input type="text" name="lugar_nac" id="lugar_nac" class="input input-bordered w-full" required />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Género</span></label>
                            <select class="select select-bordered w-full" name="genero" id="genero" required>
                                <option value="" disabled selected>Selecciona</option>
                                <option value="M">Masculino</option>
                                <option value="F">Femenino</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Nacionalidad</span></label>
                            <input type="text" name="nacionalidad" id="nacionalidad" class="input input-bordered w-full" required />
                        </div>
                    </div>
                </div>

                <hr class="border-base-300">

                <!-- Información de contacto -->
                <div>
                    <h2 class="mb-3 mt-3">Información de contacto</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Dirección</span></label>
                        <input type="text" name="direccion" id="direccion" class="input input-bordered w-full" required/>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">                        
                        <div class="form-control">
                            <label class="label"><span class="label-text">Ciudad</span></label>
                            <input type="text" name="ciudad" id="ciudad" class="input input-bordered w-full" required/>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Departamento</span></label>
                            <input type="text" name="departamento" id="departamento" class="input input-bordered w-full" required/>
                        </div>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Correo electrónico</span></label>
                        <input type="email" name="correo" id="correo" class="input input-bordered w-full" required/>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Teléfono</span></label>
                            <input type="text" name="telefono" id="telefono" class="input input-bordered w-full" required/>
                        </div>                        
                    </div>
                </div>   
                
                <hr class="border-base-300">

                <!-- Contacto de emergencia -->
                <div>
                    <h2 class="mb-3 mt-3">Contacto de emergencia</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Nombre</span></label>
                        <input type="text" name="nombre_emergencia" id="nombre_emergencia" class="input input-bordered w-full" />
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">                        
                        <div class="form-control">
                            <label class="label"><span class="label-text">Parentesco</span></label>
                            <input type="text" name="parentesco" id="parentesco" class="input input-bordered w-full" />
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Teléfono</span></label>
                            <input type="text" name="telefono_emergencia" id="telefono_emergencia" class="input input-bordered w-full" />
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
<script src="../../Js/Admin-Usuarios.js"></script>
<script src="../../Js/filtrobusqueda.js"></script>
<script src="../../Js/fotousuario.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_SESSION['alerta'])): ?>
<script>
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        background: '#ffffff',
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    Toast.fire({
        icon: '<?= $_SESSION['alerta']['tipo'] ?>',
        title: '<?= $_SESSION['alerta']['titulo'] ?>',
        text: '<?= $_SESSION['alerta']['mensaje'] ?>'
    });
</script>
<?php 
unset($_SESSION['alerta']); 
endif; 
?>
</body>
</html>