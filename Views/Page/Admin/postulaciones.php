<!DOCTYPE html>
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
                            <th class="w-[11%]">Identificación</th>
                            <th class="w-[20%]">Convocatoria</th>
                            <th class="w-[20%]">Programa curricular</th>
                            <th class="w-[14%]">Estado</th>
                            <th class="w-[13%]">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="font-bold">Ana Torres</td>                            
                            <td>102020202</td>
                            <td>Ruhr universität Bochum</td>
                            <td>Ingeniería Electrónica</td>
                            <td><label class="label"><span class="badge bg-green-100 text-green-700">Aprobado</span></label></td>
                            <td>
                                <div class="flex gap-2">
                                    <label for="consultar-postulacion" class="btn btn-sm btn-outline btn-success"><i class="fi fi-rr-search"></i></label>
                                    <label for="editar-postulacion" class="btn btn-sm btn-outline btn-info"><i class="fi fi-rr-pencil"></i></label>
                                    <label for="aprobar-postulacion" class="btn btn-sm btn-outline btn-warning"><i class="fi fi-rr-stamp"></i></label>
                                    <label for="eliminar-postulacion" class="btn btn-sm btn-outline btn-error"><i class="fi fi-rr-trash"></i></label>
                                </div>
                            </td>
                        </tr>
                        <!-- Más filas de ejemplo -->
                        <tr>
                            <td class="font-bold">Juan Martinez</td>
                            <td>10101010101</td>
                            <td>INSA</td>
                            <td>Ingeniería Química</td>
                            <td><label class="label"><span class="badge bg-red-100 text-red-700">Rechazado</span></label></td>
                            <td>
                                <div class="flex gap-2">
                                    <label for="consultar-postulacion" class="btn btn-sm btn-outline btn-success"><i class="fi fi-rr-search"></i></label>
                                    <label for="editar-postulacion" class="btn btn-sm btn-outline btn-info"><i class="fi fi-rr-pencil"></i></label>
                                    <label for="aprobar-postulacion" class="btn btn-sm btn-outline btn-warning"><i class="fi fi-rr-stamp"></i></label>
                                    <label for="eliminar-postulacion" class="btn btn-sm btn-outline btn-error"><i class="fi fi-rr-trash"></i></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="font-bold">Carlos Acuña</td>
                            <td>103030303</td>
                            <td>University of Saskatchewan</td>
                            <td>Ingeniería civil</td>
                            <td><label class="label"><span class="badge bg-green-100 text-green-700">Aprobado</span></label></td>
                            <td>
                                <div class="flex gap-2">
                                    <label for="consultar-postulacion" class="btn btn-sm btn-outline btn-success"><i class="fi fi-rr-search"></i></label>
                                    <label for="editar-postulacion" class="btn btn-sm btn-outline btn-info"><i class="fi fi-rr-pencil"></i></label>
                                    <label for="aprobar-postulacion" class="btn btn-sm btn-outline btn-warning"><i class="fi fi-rr-stamp"></i></label>
                                    <label for="eliminar-postulacion" class="btn btn-sm btn-outline btn-error"><i class="fi fi-rr-trash"></i></label>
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
            <form class="space-y-4" method="POST" action="">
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
                                <option value="CC">Cédula</option>
                                <option value="TI">Tarjeta de identidad</option>
                                <option value="CE">Cédula extranjera</option>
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
                        <input type="text" class="input input-bordered w-full" name="convocatoria" required />
                    </div>
                    <!-- Al buscar por convocatoria o convenio, debería buscarme coincidencias y traer el programa o los programas curriculares relacionados.
                    Si solo hay un programa relacionado, se debe seleccionar automáticamente y el campo se convierte en disable readonly. 
                    Si el convenio cubre varios programas curriculares, debe mostrar un select para elegir el que corresponda. -->
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Programa curricular</span></label>
                        <input type="text" class="input input-bordered w-full" name="programa" required />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Documentos para la postulación</span></label>
                        <input type="file" class="file-input file-input-sm" name="documentos_postulacion" required/>
                    </div>
                </div>

                <!-- Botones del modal -->
                <div class="flex justify-end gap-2 mt-6">
                    <label for="nueva-postulacion" class="btn">Cancelar</label>
                    <button type="submit" class="btn btn-primary">Postular estudiante</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para consultar postulaciones -->
<input type="checkbox" id="consultar-postulacion" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box max-w-xl max-h-[85vh] overflow-y-auto">
        <h3 class="font-bold text-lg mb-4">Detalle de la postulación</h3>
        <!-- Formulario de registro -->
        <div class="py-4">
            <form class="space-y-4" method="POST" action="">
                <div>
                    <h2>Buscar estudiante</h2>
                    <p class="text-sm text-gray-500 mb-3">Puedes buscar al estudiante por nombre o número de identificación.</p>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Nombre</span></label>
                        <input type="text" class="input input-bordered w-full" name="nombre" disabled readonly /> <!-- Al escribir, ya sea el nombre o el apellido del estudiante, debería buscarme coincidencias y traer la información que el estudiante ingresó al momento del registro -->
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Tipo de identificación</span></label>
                            <select class="select select-bordered w-full" name="tipo_id" disabled readonly>
                                <option value="" disabled selected>Selecciona una opción</option>
                                <option value="CC">Cédula</option>
                                <option value="TI">Tarjeta de identidad</option>
                                <option value="CE">Cédula extranjera</option>
                            </select>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Número de identificación</span></label>
                            <input type="text" class="input input-bordered w-full" name="numero_id" disabled readonly /> <!-- Al escribir el número de identificación, debería buscarme coincidencias y traer la información que el estudiante ingresó al momento del registro -->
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
                            <input type="date" class="input input-bordered w-full" name="fecha_nac" disabled readonly />
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Lugar de nacimiento</span></label>
                            <input type="text" class="input input-bordered w-full" name="lugar_nac" disabled readonly />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Género</span></label>
                            <select class="select select-bordered w-full" name="crear_genero" disabled readonly>
                                <option value="" disabled selected>Selecciona</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Nacionalidad</span></label>
                            <input type="text" class="input input-bordered w-full" name="nacionalidad" disabled readonly />
                        </div>
                    </div>
                </div>

                <hr class="border-base-300">

                <!-- Información de contacto -->
                <div>
                    <h2 class="mb-3 mt-3">Información de contacto</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Dirección</span></label>
                        <input type="text" class="input input-bordered w-full" name="direccion" disabled readonly/>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">                        
                        <div class="form-control">
                            <label class="label"><span class="label-text">Ciudad</span></label>
                            <input type="text" class="input input-bordered w-full" name="ciudad" disabled readonly/>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Departamento</span></label>
                            <input type="text" class="input input-bordered w-full" name="departamento" disabled readonly/>
                        </div>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Correo electrónico</span></label>
                        <input type="email" class="input input-bordered w-full" name="correo" disabled readonly/>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Teléfono</span></label>
                            <input type="text" class="input input-bordered w-full" name="telefono" disabled readonly/>
                        </div>                        
                    </div>
                </div>   
                
                <hr class="border-base-300">

                <!-- Contacto de emergencia -->
                <div>
                    <h2 class="mb-3 mt-3">Contacto de emergencia</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Nombre</span></label>
                        <input type="text" class="input input-bordered w-full" name="nombre_emergencia" disabled readonly/>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">                        
                        <div class="form-control">
                            <label class="label"><span class="label-text">Parentesco</span></label>
                            <input type="text" class="input input-bordered w-full" name="parentesco" disabled readonly/>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Teléfono</span></label>
                            <input type="text" class="input input-bordered w-full" name="telefono_emergencia" disabled readonly/>
                        </div>
                    </div>
                </div>

                <hr class="border-base-300">

                <div>
                    <h2 class="mb-3 mt-3">Convocatoria / convenio</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Nombre de la convocatoria / convenio</span></label>
                        <input type="text" class="input input-bordered w-full" name="convocatoria" disabled readonly />
                    </div>
                    <!-- Al buscar por convocatoria o convenio, debería buscarme coincidencias y traer el programa o los programas curriculares relacionados.
                    Si solo hay un programa relacionado, se debe seleccionar automáticamente y el campo se convierte en disable readonly. 
                    Si el convenio cubre varios programas curriculares, debe mostrar un select para elegir el que corresponda. -->
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Programa curricular</span></label>
                        <input type="text" class="input input-bordered w-full" name="programa" disabled readonly />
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
                    <label for="consultar-postulacion" class="btn">Cerrar detalle</label>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para editar postulació -->
<input type="checkbox" id="editar-postulacion" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box max-w-xl max-h-[85vh] overflow-y-auto">
        <h3 class="font-bold text-lg mb-4">Editar postulación</h3>
        <!-- Formulario de registro -->
        <div class="py-4">
            <form class="space-y-4" method="POST" action="">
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
                                <option value="CC">Cédula</option>
                                <option value="TI">Tarjeta de identidad</option>
                                <option value="CE">Cédula extranjera</option>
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
                        <input type="text" class="input input-bordered w-full" name="convocatoria" required />
                    </div>
                    <!-- Al buscar por convocatoria o convenio, debería buscarme coincidencias y traer el programa o los programas curriculares relacionados.
                    Si solo hay un programa relacionado, se debe seleccionar automáticamente y el campo se convierte en disable readonly. 
                    Si el convenio cubre varios programas curriculares, debe mostrar un select para elegir el que corresponda. -->
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Programa curricular</span></label>
                        <input type="text" class="input input-bordered w-full" name="programa" required />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Documentos para la postulación</span></label>
                        <input type="file" class="file-input file-input-sm" name="documentos_postulacion" required/>
                    </div>
                </div>

                <!-- Botones del modal -->
                <div class="flex justify-end gap-2 mt-6">
                    <label for="editar-postulacion" class="btn">Cancelar</label>
                    <button type="submit" class="btn btn-primary">Editar postulación</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para aprobar/rechazar postulacion -->
<input type="checkbox" id="aprobar-postulacion" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box rounded-xl">
        <h3 class="font-bold text-lg mb-4">Aprobar o rechazar postulación</h3>
        <div class="py-4">
            <p>¿Confirmas aprobar o rechazar esta postulación?</p>
            <p class="text-sm text-warning mt-2">Añade tus comentarios para notificar al estudiante junto con la decisión.</p>
        </div>
        <div class="form-control mb-2">
            <label class="label"><span class="label-text">Observaciones y comentarios</span></label>
            <textarea class="textarea w-full" name="observaciones" required></textarea>
        </div>
        <div class="flex justify-end gap-2 mt-4">
            <button type="submit" class="btn btn-warning">Rechazar</button>
            <button type="submit" class="btn btn-warning">Aprobar</button>
        </div>
    </div>
</div>

<!-- Modal para eliminar postulacion -->
<input type="checkbox" id="eliminar-postulacion" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box rounded-xl">
        <h3 class="font-bold text-lg mb-4">Eliminar postulación</h3>
        <div class="py-4">
            <p>¿Deseas eliminar permanentemente esta postulación?</p>
            <p class="text-sm text-error mt-2">Esta acción no se puede deshacer y todos los datos de la postulación serán eliminados.</p>
        </div>
        <div class="flex justify-end gap-2 mt-4">
            <label for="eliminar-postulacion" class="btn">Cancelar</label>
            <button type="submit" class="btn btn-error">Eliminar postulación</button>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<script src="../../Js/filtrobusqueda.js"></script>
</body>
</html>