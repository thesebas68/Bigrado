<!DOCTYPE html>
<?php
// Iniciar sesión para manejar variables globales como alertas o mensajes temporales
session_start();
// Incluir el modelo que contiene las funciones relacionadas con Programa Curricular
require_once "../../../Models/Postulaciones/models-Postulaciones.php";

// Instanciar el modelo
$modelo = new crear_postulaciones();
// Obtener los programas curriculares registrados
$programas = $modelo->mostrar_postulaciones(); // Trae todos los programas activos

?>

<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="../../Img/lOGO-BIGRADO_AZUL.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-regular-rounded/css/uicons-regular-rounded.css" />
    <title>Postulaciones</title>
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
            <!-- Mostrar alertas si hay éxito o error -->
            <?php if (isset($mensajeExito)): ?>
                <div class="alert alert-success mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span><?php echo $mensajeExito; ?></span>
                </div>
            <?php endif; ?>
            
            <?php if (isset($mensajeError)): ?>
                <div class="alert alert-error mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span><?php echo $mensajeError; ?></span>
                </div>
            <?php endif; ?>

            <div class="flex flex-col gap-4">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h1 class="text-2xl font-bold mb-3">Postulaciones</h1>
                        <p class="text-sm text-gray-500">Crea, edita y gestiona las postulaciones.</p>
                    </div>
                    <div class="flex justify-end mb-4">
                        <label for="nueva-postulacion" class="btn btn-primary"><i class="fi fi-rr-plus"></i>Nueva postulación</label>
                    </div>
                </div>        
                <!-- Filtros y búsqueda -->
                <div>
                    <!-- Botón para abrir bloque de filtros -->
                    <div class="flex justify-end">
                        <button id="btn-filtro" onclick="toggleFiltro()" class="btn btn-xs btn-soft btn-primary"><i class="fi fi-rr-filter"></i>Filtro</button> <!-- Botón para mostrar filtros -->
                    </div>

                    <div id="bloque-filtro" class="hidden transition-all duration-300 ease-in-out">
                        <!-- Formulario para el filtro de consulta -->
                        <form class="flex flex-col md:flex-row bg-base-100 gap-4 p-3 rounded-box shadow-sm justify-between" method="POST" action="">
                            <div class="flex w-3/12">
                                <label class="input input-bordered input-xs w-full">
                                    <input type="text" class="grow input-xs" placeholder="Buscar estudiante o identificación..." name="postulacion">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4 opacity-70">
                                        <path fill-rule="evenodd" d="M9.965 11.026a5 5 0 1 1 1.06-1.06l2.755 2.754a.75.75 0 1 1-1.06 1.06l-2.755-2.754ZM10.5 7a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" clip-rule="evenodd" />
                                    </svg>
                                </label>
                            </div>
                            
                            <div class="flex gap-2 w-4/12">
                                <select class="select select-bordered select-xs w-full max-w-xs" name="convocatoria">
                                    <option disabled selected>Convocatoria</option>
                                    <option value=""></option>
                                    <option value=""></option>
                                    <option value=""></option>
                                    <option value=""></option>
                                    <option value=""></option>
                                    <option value="Otro">Otro</option>
                                </select>

                                <select class="select select-bordered select-xs w-full max-w-xs" name="programa">
                                    <option disabled selected>Programa curricular</option>
                                    <option value=""></option>
                                    <option value=""></option>
                                    <option value=""></option>
                                    <option value=""></option>
                                    <option value=""></option>
                                    <option value="Otro">Otro</option>
                                </select>

                                <select class="select select-bordered select-xs w-full max-w-xs" name="estado">
                                    <option disabled selected>Estado</option>
                                    <option value="Aprobado">Aprobado</option>
                                    <option value="Reprobado">Reprobado</option>
                                </select>
                            </div>

                            <div class="flex justify-end gap-2 w-5/12">
                                <button type="submit" class="btn btn-xs btn-soft btn-primary"><i class="fi fi-rr-search"></i>Consultar</button> <!-- Botón para consultas específicas -->
                                <button onclick="cerrarFiltro()" class="btn btn-xs btn-soft btn-error"><i class="fi fi-rr-filter-slash"></i></button> <!-- Botón para ocultar y resetear filtros -->
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Tabla de postulaciones -->
                <div class="overflow-x-auto bg-base-100 rounded-box shadow-sm">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="w-[22%]">Estudiante</th>
                                <th class="w-[22%]">Tipo de documento</th>
                                <th class="w-[11%]">Identificación</th>
                                <th class="w-[20%]">Convocatoria</th>
                                <th class="w-[20%]">Programa curricular</th>
                                <th class="w-[14%]">Estado</th>
                                <th class="w-[13%]">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Mostrar las postulaciones -->
                            <?php if (!empty($programas)): ?>
                                <?php foreach ($programas as $postulacion): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($postulacion['Estudiante']) ?></td>
                                        <td><?= htmlspecialchars($postulacion['tipo_id']) ?></td>
                                        <td><?= htmlspecialchars($postulacion['Identificacion']) ?></td>
                                        <td><?= htmlspecialchars($postulacion['Convocatoria']) ?></td>
                                        <td><?= htmlspecialchars($postulacion['Programa_Curricular']) ?></td>
                                        <td>
                                            <span class="badge <?= $postulacion['Estado_Inscripcion'] == 'Aprobado' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' ?> border-0">
                                                <?= htmlspecialchars($postulacion['Estado_Inscripcion']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="flex gap-2">
                                                <!-- Botón Detalles -->
                                                <div class="tooltip" data-tip="Detalles de Postulación">
                                                    <label for="detalle-usuario-<?= $postulacion['id_Usuario'] ?>"  class="btn btn-sm btn-outline btn-success">
                                                        <i class="fi fi-rr-search"></i>
                                                    </label>
                                                </div>

                                                <!-- Botón Editar -->
                                                <div class="tooltip" data-tip="Editar Postulación">
                                                    <label for="editar-postulacion-<?= $postulacion['id_Usuario'] ?>" class="btn btn-sm btn-outline btn-info">
                                                        <i class="fi fi-rr-pencil"></i> 
                                                    </label>
                                                </div>

                                                <!-- Botón Desactivar
                                                <div class="tooltip" data-tip="Desactivar Postulación">
                                                    <label for="desactivar-postulacion-<?= $postulacion['id_Usuario'] ?>" class="btn btn-sm btn-outline btn-warning">
                                                        <i class="fi fi-rr-ban"></i>
                                                    </label>
                                                </div> -->

                                                <!-- Botón Confirmar -->
                                                <div class="tooltip" data-tip="Validar Postulación">
                                                    <label for="confirmar-postulacion-<?= $postulacion['id_Usuario'] ?>" class="btn btn-sm btn-outline btn-warning">
                                                        <i class="fi fi-rr-edit"></i>
                                                    </label>
                                                </div>

                                                <!-- Botón Eliminar -->
                                                <div class="tooltip" data-tip="Eliminar Postulación">
                                                    <label for="eliminar-postulacion-<?= $postulacion['id_Usuario'] ?>" class="btn btn-sm btn-outline btn-error">
                                                        <i class="fi fi-rr-trash"></i>
                                                    </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">No hay postulaciones registradas</td>
                                </tr>
                            <?php endif; ?>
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
            </div>
        </main>
    </div>

    <!-- SIDEBAR -->
    <?php include ("sidebar_admin.php") ?>

    <!-- Modal para crear postulaciones -->
    <input type="checkbox" id="nueva-postulacion" class="modal-toggle"/>
    <div class="modal">
        <div class="modal-box max-w-xl max-h-[85vh] overflow-y-auto">
            <h3 class="font-bold text-lg mb-4">Crear nueva postulación</h3>
            <!-- Formulario de registro -->
            <div class="py-4">
                <form class="space-y-4" method="POST" action="../../../Controllers/Admin/Postulaciones/contr-postulaciones-Reg.php">
                    <div>
                        <h2>Buscar estudiante</h2>
                        <p class="text-sm text-gray-500 mb-3">Puedes buscar al estudiante por nombre o número de identificación.</p>
                        <div class="form-control mb-2">
                            <label class="label"><span class="label-text">Nombre</span></label>
                            <input type="text" class="input input-bordered w-full" name="nombre" required /> <!-- Al escribir, ya sea el nombre o el apellido del estudiante, debería buscarme coincidencias y traer la información que el estudiante ingresó al momento del registro -->
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                            <div class="form-control">
                                <label class="label"><span class="label-text">Tipo de identificación</span></label>
                                <select class="select select-bordered w-full" name="tipo_id" required>
                                    <option value="" disabled selected>Selecciona una opción</option>
                                    <option value="Cedula de ciudadania">Cédula de ciudadanía</option>
                                    <option value="Tarjeta de identidad">Tarjeta de identidad</option>
                                    <option value="Cedula extranjera">Cédula extranjera</option>
                                </select>
                            </div>
                            <div class="form-control">
                                <label class="label"><span class="label-text">Número de identificación</span></label>
                                <input type="text" class="input input-bordered w-full" name="numero_id" required /> <!-- Al escribir el número de identificación, debería buscarme coincidencias y traer la información que el estudiante ingresó al momento del registro -->
                            </div>
                        </div>
                    </div>

                    <hr class="border-base-300">
                    <!-- Cuando buscamos y seleccionamos al estudiante, ya sea por su nombre, apellido o número de identificación, todos los demás campos del formulario deberían completarse 
                    con la información del estudiante, si el campo está vacío porque el estudiante lo omitió al momento del registro, entonces debe permitir completar la información -->
                    <div>
                        <h2 class="mb-3">Información del estudiante</h2>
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
                            <input type="text" class="input input-bordered w-full" name="nombre_emergencia" />
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">                        
                            <div class="form-control">
                                <label class="label"><span class="label-text">Parentesco</span></label>
                                <input type="text" class="input input-bordered w-full" name="parentesco" />
                            </div>
                            <div class="form-control">
                                <label class="label"><span class="label-text">Teléfono</span></label>
                                <input type="text" class="input input-bordered w-full" name="telefono_emergencia" />
                            </div>
                        </div>
                    </div>

                    <hr class="border-base-300">

                    <div>
                        <h2 class="mb-3 mt-3">Convocatoria / convenio</h2>
                        <div class="form-control mb-2">
                            <label class="label"><span class="label-text">Nombre de la convocatoria / convenio</span></label>
                            <input type="text" class="input input-bordered w-full" name="id_Universidad_Convenio" required />
                        </div>
                        <!-- Al buscar por convocatoria o convenio, debería buscarme coincidencias y traer el programa o los programas curriculares relacionados.
                        Si solo hay un programa relacionado, se debe seleccionar automáticamente y el campo se convierte en disable readonly. 
                        Si el convenio cubre varios programas curriculares, debe mostrar un select para elegir el que corresponda. -->
                        <div class="form-control mb-2">
                            <label class="label"><span class="label-text">Programa curricular</span></label>
                            <input type="text" class="input input-bordered w-full" name="id_Programa_Curricular" required />
                        </div>
                        <!-- <div class="form-control mb-2">
                            <label class="label"><span class="label-text">Documentos para la postulación</span></label>
                            <input type="file" class="file-input file-input-sm" name="documentos_postulacion" required/>
                        </div>
                    </div> -->

                    <!-- Botones del modal -->
                    <div class="flex justify-end gap-2 mt-6">
                        <label for="nueva-postulacion" class="btn">Cancelar</label>
                        <button type="submit" class="btn btn-primary">Postular estudiante</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para mostrar los detalles de una postulacion -->
    <?php if (is_array($programas) && count($programas) > 0): ?>
        <?php foreach ($programas as $postulacion): ?>
            <input type="checkbox" id="detalle-usuario-<?php echo $postulacion['id_Usuario'] ?? ''; ?>" class="modal-toggle"/>
            <div class="modal">
                <div class="modal-box max-w-xl max-h-[85vh] overflow-y-auto">
                    <h3 class="font-bold text-lg mb-4">Detalle de la postulación</h3>
                    <!-- Formulario de registro -->
                    <div class="py-4">
                        <form class="space-y-4" method="POST" action="../../Controllers/Admin/Postulaciones/contr-Postulaciones-Consul.php">
                            <input type="hidden" name="id" value="<?php echo $postulacion['id_Usuario'] ?? ''; ?>" />
                            <!-- Mostrar los detalles de la postulación -->
                            <div>
                                <h2>Buscar estudiante</h2>
                                <p class="text-sm text-gray-500 mb-3">Puedes buscar al estudiante por nombre o número de identificación.</p>
                                <div class="form-control mb-2">
                                    <label class="label"><span class="label-text">Nombre</span></label>
                                    <input type="text" class="input input-bordered w-full" name="nombre" value="<?php echo htmlspecialchars($postulacion['Estudiante']?? ''); ?>" disabled readonly /> <!-- Al escribir, ya sea el nombre o el apellido del estudiante, debería buscarme coincidencias y traer la información que el estudiante ingresó al momento del registro -->
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                                    <div class="form-control">
                                        <label class="label"><span class="label-text">Tipo de identificación</span></label>
                                        <select class="select select-bordered w-full" name="tipo_id" disabled readonly>
                                            <option value="" disabled selected>Selecciona una opción</option>
                                            <option value="Cedula de ciudadania" <?php echo ($postulacion['tipo_id']?? '') == 'Cedula de ciudadania' ? 'selected' : '';?>>Cédula de ciudadania</option>
                                            <option value="Tarjeta de identidad"<?php echo ($postulacion['tipo_id']?? '') == 'Tarjeta de identidad' ? 'selected' : '';?>>Tarjeta de identidad</option>
                                            <option value="Cedula extranjera" <?php echo ($postulacion['tipo_id']?? '') == 'Cedula extranjera' ? 'selected' : ''; ?>>Cédula extranjera</option>
                                        </select>
                                    </div>
                                    <div class="form-control">
                                        <label class="label"><span class="label-text">Número de identificación</span></label>
                                        <input type="text" class="input input-bordered w-full" name="numero_id" value="<?php echo htmlspecialchars($postulacion['Identificacion'] ?? ''); ?>" disabled readonly /> <!-- Al escribir el número de identificación, debería buscarme coincidencias y traer la información que el estudiante ingresó al momento del registro -->
                                    </div>
                                </div>
                            </div>

                            <hr class="border-base-300">
                            <!-- Cuando buscamos y seleccionamos al estudiante, ya sea por su nombre, apellido o número de identificación, todos los demás campos del formulario deberían completarse 
                            con la información del estudiante, si el campo está vacío porque el estudiante lo omitió al momento del registro, entonces debe permitir completar la información -->
                            <div>
                                <h2 class="mb-3">Información del estudiante</h2>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                                    <div class="form-control">
                                        <label class="label"><span class="label-text">Fecha de nacimiento</span></label>
                                        <input type="date" class="input input-bordered w-full" name="fecha_nac" value="<?php echo htmlspecialchars($postulacion['fecha_nac'] ?? ''); ?>" disabled readonly />
                                    </div>
                                    <div class="form-control">
                                        <label class="label"><span class="label-text">Lugar de nacimiento</span></label>
                                        <input type="text" class="input input-bordered w-full" name="lugar_nac" value="<?php echo htmlspecialchars($postulacion['lugar_nac'] ?? ''); ?>" disabled readonly />
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                                    <div class="form-control">
                                        <label class="label"><span class="label-text">Género</span></label>
                                        <select class="select select-bordered w-full" name="crear_genero" disabled readonly>
                                            <option value="" disabled selected>Selecciona</option>
                                            <option value="Masculino" <?php echo ($postulacion['genero'] ?? '') == 'Masculino' ? 'selected' : ''; ?>>Masculino</option>
                                            <option value="Femenino" <?php echo ($postulacion['genero'] ?? '') == 'Femenino' ? 'selected' : ''; ?>>Femenino</option>
                                            <option value="Otro" <?php echo ($postulacion['genero'] ?? '') == 'Otro' ? 'selected' : ''; ?>>Otro</option>
                                        </select>
                                    </div>
                                    <div class="form-control">
                                        <label class="label"><span class="label-text">Nacionalidad</span></label>
                                        <input type="text" class="input input-bordered w-full" name="nacionalidad" value="<?php echo htmlspecialchars($postulacion['nacionalidad'] ?? ''); ?>" disabled readonly />
                                    </div>
                                </div>
                            </div>

                            <hr class="border-base-300">

                            <!-- Información de contacto -->
                            <div>
                                <h2 class="mb-3 mt-3">Información de contacto</h2>
                                <div class="form-control mb-2">
                                    <label class="label"><span class="label-text">Dirección</span></label>
                                    <input type="text" class="input input-bordered w-full" name="direccion" value="<?php echo htmlspecialchars($postulacion['direccion'] ?? ''); ?>" disabled readonly/>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">                        
                                    <div class="form-control">
                                        <label class="label"><span class="label-text">Ciudad</span></label>
                                        <input type="text" class="input input-bordered w-full" name="ciudad" value="<?php echo htmlspecialchars($postulacion['ciudad'] ?? ''); ?>" disabled readonly/>
                                    </div>
                                    <div class="form-control">
                                        <label class="label"><span class="label-text">Departamento</span></label>
                                        <input type="text" class="input input-bordered w-full" name="departamento" value="<?php echo htmlspecialchars($postulacion['departamento'] ?? ''); ?>" disabled readonly/>
                                    </div>
                                </div>
                                <div class="form-control mb-2">
                                    <label class="label"><span class="label-text">Correo electrónico</span></label>
                                    <input type="email" class="input input-bordered w-full" name="correo" value="<?php echo htmlspecialchars($postulacion['correo'] ?? ''); ?>" disabled readonly/>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                                    <div class="form-control">
                                        <label class="label"><span class="label-text">Teléfono</span></label>
                                        <input type="text" class="input input-bordered w-full" name="telefono" value="<?php echo htmlspecialchars($postulacion['telefono'] ?? ''); ?>" disabled readonly/>
                                    </div>                        
                                </div>
                            </div>   
                            
                            <hr class="border-base-300">

                            <!-- Contacto de emergencia -->
                            <div>
                                <h2 class="mb-3 mt-3">Contacto de emergencia</h2>
                                <div class="form-control mb-2">
                                    <label class="label"><span class="label-text">Nombre</span></label>
                                    <input type="text" class="input input-bordered w-full" name="nombre_emergencia" value="<?php echo htmlspecialchars($postulacion['nombre_emergencia'] ?? ''); ?>" disabled readonly/>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">                        
                                    <div class="form-control">
                                        <label class="label"><span class="label-text">Parentesco</span></label>
                                        <input type="text" class="input input-bordered w-full" name="parentesco" value="<?php echo htmlspecialchars($postulacion['parentesco'] ?? ''); ?>" disabled readonly/>
                                    </div>
                                    <div class="form-control">
                                        <label class="label"><span class="label-text">Teléfono</span></label>
                                        <input type="text" class="input input-bordered w-full" name="telefono_emergencia" value="<?php echo htmlspecialchars($postulacion['telefono_emergencia'] ?? ''); ?>" disabled readonly/>
                                    </div>
                                </div>
                            </div>

                            <hr class="border-base-300">

                            <div>
                                <h2 class="mb-3 mt-3">Convocatoria / convenio</h2>
                                <div class="form-control mb-2">
                                    <label class="label"><span class="label-text">Nombre de la convocatoria / convenio</span></label>
                                    <input type="text" class="input input-bordered w-full" name="id_Universidad_Convenio" value="<?php echo htmlspecialchars($postulacion['Convocatoria'] ?? ''); ?>" disabled readonly />
                                </div>
                                <!-- Al buscar por convocatoria o convenio, debería buscarme coincidencias y traer el programa o los programas curriculares relacionados.
                                Si solo hay un programa relacionado, se debe seleccionar automáticamente y el campo se convierte en disable readonly. 
                                Si el convenio cubre varios programas curriculares, debe mostrar un select para elegir el que corresponda. -->
                                <div class="form-control mb-2">
                                    <label class="label"><span class="label-text">Programa curricular</span></label>
                                    <input type="text" class="input input-bordered w-full" name="id_Programa_Curricular" value="<?php echo htmlspecialchars($postulacion['Programa_Curricular'] ?? ''); ?>" disabled readonly />
                                </div>
                                <div class="form-control mb-2">
                                    <label class="label"><span class="label-text">Documentos para la postulación</span></label>
                                    <input type="file" class="file-input file-input-sm" name="documentos_postulacion" disabled readonly/>
                                </div>
                            </div>

                            <!-- mostrar la fila 455 a 467 únicamente cuando ya se haya aprobado o rechazado la postulación -->
                            <hr class="border-base-300">

                            <div>
                                <h2 class="mb-3 mt-3">Estado de la postulación</h2>
                                <div class="form-control mb-2">
                                    <label class="label"><span class="badge bg-green-100 text-green-700">Aprobado</span></label>
                                    <!-- <label class="label"><span class="badge bg-red-100 text-red-700">Rechazado</span></label> -->
                                </div>
                                <div class="form-control mb-2">
                                    <label class="label"><span class="label-text">Observaciones y comentarios</span></label>
                                    <textarea class="textarea w-full" name="observaciones" disabled readonly></textarea>
                                </div>
                            </div>

                            <!-- Botones del modal -->
                            <div class="flex justify-end gap-2 mt-6">
                                <label for="detalle-usuario-<?php echo $postulacion['id_Usuario'] ?? ''; ?>" class="btn">Cerrar detalle</label>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal para editar postulación -->
            <input type="checkbox" id="editar-postulacion-<?php echo $postulacion['id_Usuario'] ?? ''; ?>" class="modal-toggle" />
            <div class="modal">
                <div class="modal-box max-w-xl max-h-[85vh] overflow-y-auto">
                    <h3 class="font-bold text-lg mb-4">Editar postulación</h3>
                    <div class="py-4">
                        <form class="space-y-4" method="POST" action="../../../Controllers/Admin/Postulaciones/contr-Postulaciones-Edit.php">
                            <input type="hidden" name="id_Usuario" value="<?php echo $postulacion['id_Usuario'] ?? ''; ?>" />

                            <!-- Buscar estudiante -->
                            <div>
                                <h2>Buscar estudiante</h2>
                                <p class="text-sm text-gray-500 mb-3">Puedes buscar al estudiante por nombre o número de identificación.</p>
                                <div class="form-control mb-2">
                                    <label class="label"><span class="label-text">Nombre</span></label>
                                    <input type="text" class="input input-bordered w-full" name="nombre" value="<?php echo htmlspecialchars($postulacion['Estudiante'] ?? ''); ?>" required />
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                                    <div class="form-control">
                                        <label class="label"><span class="label-text">Tipo de identificación</span></label>
                                        <select class="select select-bordered w-full" name="tipo_id" required>
                                            <option value="" disabled>Selecciona una opción</option>
                                            <option value="Cedula de ciudadania" <?php echo ($postulacion['tipo_id'] ?? '') == 'Cedula de ciudadania' ? 'selected' : ''; ?>>Cédula de ciudadanía</option>
                                            <option value="Tarjeta de identidad" <?php echo ($postulacion['tipo_id'] ?? '') == 'Tarjeta de identidad' ? 'selected' : ''; ?>>Tarjeta de identidad</option>
                                            <option value="Cedula extranjera" <?php echo ($postulacion['tipo_id'] ?? '') == 'Cedula extranjera' ? 'selected' : ''; ?>>Cédula extranjera</option>
                                        </select>
                                    </div>
                                    <div class="form-control">
                                        <label class="label"><span class="label-text">Número de identificación</span></label>
                                        <input type="text" class="input input-bordered w-full" name="numero_id" value="<?php echo htmlspecialchars($postulacion['Identificacion'] ?? ''); ?>" required />
                                    </div>
                                </div>
                            </div>

                            <hr class="border-base-300" />

                            <!-- Información del estudiante -->
                            <div>
                                <h2 class="mb-3">Información del estudiante</h2>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                                    <div class="form-control">
                                        <label class="label"><span class="label-text">Fecha de nacimiento</span></label>
                                        <input type="date" class="input input-bordered w-full" name="fecha_nac" value="<?php echo htmlspecialchars($postulacion['fecha_nac'] ?? ''); ?>" />
                                    </div>
                                    <div class="form-control">
                                        <label class="label"><span class="label-text">Lugar de nacimiento</span></label>
                                        <input type="text" class="input input-bordered w-full" name="lugar_nac" value="<?php echo htmlspecialchars($postulacion['lugar_nac'] ?? ''); ?>" />
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                                    <div class="form-control">
                                        <label class="label"><span class="label-text">Género</span></label>
                                        <select class="select select-bordered w-full" name="genero">
                                            <option value="" disabled>Selecciona</option>
                                            <option value="Masculino" <?php echo ($postulacion['genero'] ?? '') == 'Masculino' ? 'selected' : ''; ?>>Masculino</option>
                                            <option value="Femenino" <?php echo ($postulacion['genero'] ?? '') == 'Femenino' ? 'selected' : ''; ?>>Femenino</option>
                                            <option value="Otro" <?php echo ($postulacion['genero'] ?? '') == 'Otro' ? 'selected' : ''; ?>>Otro</option>
                                        </select>
                                    </div>
                                    <div class="form-control">
                                        <label class="label"><span class="label-text">Nacionalidad</span></label>
                                        <input type="text" class="input input-bordered w-full" name="nacionalidad" value="<?php echo htmlspecialchars($postulacion['nacionalidad'] ?? ''); ?>"/>
                                    </div>
                                </div>
                            </div>

                            <hr class="border-base-300" />

                            <!-- Información de contacto -->
                            <div>
                                <h2 class="mb-3 mt-3">Información de contacto</h2>
                                <div class="form-control mb-2">
                                    <label class="label"><span class="label-text">Dirección</span></label>
                                    <input type="text" class="input input-bordered w-full" name="direccion" value="<?php echo htmlspecialchars($postulacion['direccion'] ?? ''); ?>" />
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                                    <div class="form-control">
                                        <label class="label"><span class="label-text">Ciudad</span></label>
                                        <input type="text" class="input input-bordered w-full" name="ciudad" value="<?php echo htmlspecialchars($postulacion['ciudad'] ?? ''); ?>" />
                                    </div>
                                    <div class="form-control">
                                        <label class="label"><span class="label-text">Departamento</span></label>
                                        <input type="text" class="input input-bordered w-full" name="departamento" value="<?php echo htmlspecialchars($postulacion['departamento'] ?? ''); ?>" />
                                    </div>
                                </div>
                                <div class="form-control mb-2">
                                    <label class="label"><span class="label-text">Correo electrónico</span></label>
                                    <input type="email" class="input input-bordered w-full" name="correo" value="<?php echo htmlspecialchars($postulacion['correo'] ?? ''); ?>" />
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                                    <div class="form-control">
                                        <label class="label"><span class="label-text">Teléfono</span></label>
                                        <input type="text" class="input input-bordered w-full" name="telefono" value="<?php echo htmlspecialchars($postulacion['telefono'] ?? ''); ?>" />
                                    </div>
                                </div>
                            </div>

                            <hr class="border-base-300" />

                            <!-- Contacto de emergencia -->
                            <div>
                                <h2 class="mb-3 mt-3">Contacto de emergencia</h2>
                                <div class="form-control mb-2">
                                    <label class="label"><span class="label-text">Nombre</span></label>
                                    <input type="text" class="input input-bordered w-full" name="nombre_emergencia" value="<?php echo htmlspecialchars($postulacion['nombre_emergencia'] ?? ''); ?>" />
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                                    <div class="form-control">
                                        <label class="label"><span class="label-text">Parentesco</span></label>
                                        <input type="text" class="input input-bordered w-full" name="parentesco" value="<?php echo htmlspecialchars($postulacion['parentesco'] ?? ''); ?>" />
                                    </div>
                                    <div class="form-control">
                                        <label class="label"><span class="label-text">Teléfono</span></label>
                                        <input type="text" class="input input-bordered w-full" name="telefono_emergencia" value="<?php echo htmlspecialchars($postulacion['telefono_emergencia'] ?? ''); ?>" />
                                    </div>
                                </div>
                            </div>

                            <hr class="border-base-300" />

                            <!-- Convocatoria -->
                            <div>
                                <h2 class="mb-3 mt-3">Convocatoria / convenio</h2>
                                <div class="form-control mb-2">
                                    <label class="label"><span class="label-text">Nombre de la convocatoria / convenio</span></label>
                                    <input type="text" class="input input-bordered w-full" name="id_Universidad_Convenio" value="<?php echo htmlspecialchars($postulacion['Convocatoria'] ?? ''); ?>" required />
                                </div>
                                <div class="form-control mb-2">
                                    <label class="label"><span class="label-text">Programa curricular</span></label>
                                    <input type="text" class="input input-bordered w-full" name="id_Programa_Curricular" value="<?php echo htmlspecialchars($postulacion['Programa_Curricular'] ?? ''); ?>" required />
                                </div>
                                <!-- <div class="form-control mb-2">
                                    <label class="label"><span class="label-text">Documentos para la postulación</span></label>
                                    <input type="file" class="file-input file-input-sm" name="documentos_postulacion" />
                                </div> -->
                            </div>

                            <!-- Botones -->
                            <div class="flex justify-end gap-2 mt-6">
                                <label for="editar-postulacion-<?php echo $postulacion['id_Usuario'] ?? ''; ?>" class="btn">Cancelar</label>
                                <button type="submit" class="btn btn-primary">Guardar cambios</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

           <!-- Modal para aprobar/rechazar postulación -->
                    <input type="checkbox" id="confirmar-postulacion-<?php echo $postulacion['id_Usuario'] ?? ''; ?>" class="modal-toggle"/>
                    <div class="modal">
                        <div class="modal-box rounded-xl">
                            <h3 class="font-bold text-lg mb-4">Aprobar o rechazar postulación</h3>
                            <form method="POST" action="../../../Controllers/Admin/Postulaciones/contr-Postulaciones-Estado.php">
                                
                                <!-- ID oculto de la postulación -->
                                <input type="hidden" name="id_Usuario" value="<?php echo $postulacion['id_Usuario'] ?? ''; ?>">

                                <!-- Texto explicativo -->
                                <div class="py-4">
                                    <p>¿Confirmas aprobar o rechazar esta postulación?</p>
                                    <p class="text-sm text-warning mt-2">
                                        Añade tus comentarios para notificar al estudiante junto con la decisión.
                                    </p>
                                </div>

                                <!-- Campo de observaciones -->
                                <div class="form-control mb-2">
                                    <label class="label"><span class="label-text">Observaciones y comentarios</span></label>
                                    <textarea class="textarea w-full" name="observaciones" required></textarea>
                                </div>

                                <!-- Botones de acción -->
                                <div class="flex justify-end gap-2 mt-4">
                                    <button type="submit" name="accion" value="rechazar" class="btn btn-warning">Rechazar</button>
                                    <button type="submit" name="accion" value="aprobar" class="btn btn-success">Aprobar</button>
                                </div>
                            </form>
                        </div>
                        <!-- Botón de cerrar modal -->
                        <label class="modal-backdrop" for="aprobar-postulacion-<?php echo $postulacion['id_Usuario'] ?? ''; ?>">Cerrar</label>
                    </div>

            <!-- Modal para eliminar postulación -->
            <input type="checkbox" id="eliminar-postulacion-<?php echo $postulacion['id_Usuario'] ?? ''; ?>" class="modal-toggle"/>
            <div class="modal">
                <div class="modal-box rounded-xl">
                    <h3 class="font-bold text-lg mb-4">Eliminar postulación</h3>
                    <div class="py-4">
                        <p>¿Deseas eliminar permanentemente esta postulación?</p>
                        <p class="text-sm text-error mt-2">Esta acción no se puede deshacer y todos los datos de la postulación serán eliminados.</p>
                    </div>
                    <form method="POST" action="../../../Controllers/Admin/Postulaciones/contr-Postulaciones-Elim.php">
                        <input type="hidden" name="id_Usuario" value="<?php echo $postulacion['id_Usuario'] ?? ''; ?>">
                        <div class="flex justify-end gap-2 mt-4">
                            <label for="eliminar-postulacion-<?php echo $postulacion['id_Usuario'] ?? ''; ?>" class="btn">Cancelar</label>
                            <button type="submit" class="btn btn-error">Eliminar postulación</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!-- <script src="../../Js/Admin-Postulaciones.js"></script> -->
    <script src="../../Js/filtrobusqueda.js"></script>
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Mostrar alertas flotantes con SweetAlert si hay mensajes en sesión -->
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
    <?php unset($_SESSION['alerta']);
    endif; ?>
</body>
</html>