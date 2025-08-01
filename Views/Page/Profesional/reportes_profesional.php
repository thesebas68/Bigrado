<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="../../Img/lOGO-BIGRADO_AZUL.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-regular-rounded/css/uicons-regular-rounded.css" />
    <title>Reportes</title>
</head>
<body>

<div class="drawer lg:drawer-open">
    <input id="drawer-toggle" type="checkbox" class="drawer-toggle" />
    
    <!-- CONTENIDO PRINCIPAL -->
    <div class="drawer-content flex flex-col bg-base-200 min-h-screen">

    <!-- HEADER -->
    <?php include ("topbar_profesional.php") ?>

    <!-- CONTENIDO -->
    <main class="flex-1 px-12 py-8">
        <div class="flex flex-col gap-4">
            <!-- Encabezado de la sección -->
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold mb-3">Reportes</h1>
                    <p class="text-sm text-gray-500">Obtén una visión completa de la información.</p>
                </div>
            </div>

            <!-- Cards de reportes -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
                <!-- Card: Usuarios -->
                <label for="modal-usuarios"
                        class="bg-white px-6 py-7 flex items-center gap-4 rounded-box shadow-sm hover:bg-gray-100 transition cursor-pointer">
                    <i class="fi fi-rr-users"></i>
                    <span class="label-text">Usuarios</span>
                </label>

                <!-- Card: Programas curriculares -->
                <label for="modal-prog-curri" class="bg-white px-6 py-7 flex items-center gap-3 rounded-box shadow-sm hover:bg-gray-100 transition cursor-pointer">
                    <i class="fi fi-rr-table-list"></i>
                    <span class="label-text">Programas curriculares</span>
                </label>
                
                <!-- Card: Convenios -->
                <label for="modal-convenios" class="bg-white px-6 py-7 flex items-center gap-3 rounded-box shadow-sm hover:bg-gray-100 transition cursor-pointer">
                    <i class="fi fi-rr-school"></i>
                    <span class="label-text">Convenios</span>
                </label>

                <!-- Card: Convocatorias -->
                <label for="modal-convocatorias" class="bg-white px-6 py-7 flex items-center gap-3 rounded-box shadow-sm hover:bg-gray-100 transition cursor-pointer">
                    <i class="fi fi-rr-calendar"></i>
                    <span class="label-text">Convocatorias</span>
                </label>

                <!-- Card: Postulaciones -->
                <label for="modal-postulaciones" class="bg-white px-6 py-7 flex items-center gap-3 rounded-box shadow-sm hover:bg-gray-100 transition cursor-pointer">
                    <i class="fi fi-rr-blog-pencil"></i>
                    <span class="label-text">Postulaciones</span>
                </label>

                <!-- Card: Seguimientos -->
                <label for="modal-seguimientos" class="bg-white px-6 py-7 flex items-center gap-3 rounded-box shadow-sm hover:bg-gray-100 transition cursor-pointer">
                    <i class="fi fi-rr-list-timeline"></i>
                    <span class="label-text">Seguimientos</span>
                </label>
            </div>
        </div>
    </main>
</div>

<!-- SIDEBAR -->
<?php include ("sidebar_profesional.php") ?>

<!-- Modal para exportar el reporte de usuarios, pdte definir si el profesional tiene este permiso -->
<input type="checkbox" id="modal-usuarios" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box rounded-xl max-w-sm max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-2">
            <h3 class="font-bold text-lg">Reporte bloqueado</h3>
            <label for="modal-usuarios" class="cursor-pointer text-xl">✕</label>
        </div>
        <p class="text-sm text-gray-500">Solicita al administrador de tu cuenta los <span class="font-bold">permisos</span> necesarios para generar este reporte.</p>

        <!-- Formulario de fechas -->
        <!-- <form class="flex flex-col mt-4 gap-4" method="POST" action="">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                <div class="form-control">
                    <label class="label"><span class="label-text">Desde</span></label>
                <input type="date" class="input input-bordered w-full" name="desde" required />
                </div>
                <div class="form-control">
                    <label class="label"><span class="label-text">Hasta</span></label>
                    <input type="date" class="input input-bordered w-full" name="hasta" required />
                </div>
            </div>

            <hr class="border-base-300">

            <div>
                <div class="form-control mb-2">
                    <label class="label"><span class="label-text">Rol</span></label>
                    <select class="select select-bordered w-full" name="rol">
                        <option value="" disabled selected>Seleccione un rol</option>
                        <option value="1">Administrador</option>
                        <option value="2">Profesional</option>
                        <option value="3">Estudiante</option>
                    </select>
                </div>

                <div class="form-control mb-2">
                    <label class="label"><span class="label-text">Género</span></label>
                    <select class="select select-bordered w-full" name="genero">
                        <option value="" disabled selected>Selecciona</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                                <option value="Otro">Otro</option>
                    </select>
                </div>

                <div class="form-control mb-2">
                    <label class="label"><span class="label-text">Ciudad</span></label>
                    <input type="text" class="input input-bordered w-full" name="ciudad"/>
                </div>

                <div class="form-control mb-2">
                    <label class="label"><span class="label-text">Estado</span></label>
                    <select class="select select-bordered w-full" name="estado">
                        <option value="" selected>Selecciona (opcional)</option>
                        <option value="A">Activo</option>
                        <option value="I">Inactivo</option>
                    </select>
                </div>
            </div>
            
            <div class="flex justify-end gap-2 mt-4">
                <button type="submit" name="pdf" class="btn btn-primary">PDF</button>
                <button type="submit" name="excel" class="btn btn-primary">Excel</button>
            </div>
        </form> -->
    </div>
</div>

<!-- Modal para exportar el reporte de programas curriculares -->
<input type="checkbox" id="modal-prog-curri" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box rounded-xl max-w-sm max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-2">
            <h3 class="font-bold text-lg">Generar reporte</h3>
            <label for="modal-prog-curri" class="cursor-pointer text-xl">✕</label>
        </div>
        <p class="text-sm text-gray-500">Personaliza el reporte con filtros o consulta la versión completa dejando los campos vacíos.</p>

        <!-- Formulario de fechas -->
        <form class="flex flex-col mt-4 gap-4" method="POST" action="../../../Controllers/Profesional_apoyo/Reportes/programas-curriculares/descargar-reporte.php">
            <!-- <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                <div class="form-control">
                    <label class="label"><span class="label-text">Desde</span></label>
                <input type="date" class="input input-bordered w-full" name="desde" required />
                </div>
                <div class="form-control">
                    <label class="label"><span class="label-text">Hasta</span></label>
                    <input type="date" class="input input-bordered w-full" name="hasta" required />
                </div>
            </div>

            <hr class="border-base-300"> -->

            <div>
                <div class="form-control mb-2">
                    <label class="label"><span class="label-text">Sede del programa curricular</span></label>
                    <select class="select select-bordered w-full" name="sedeCurri">
                        <option value="" selected>Selecciona (opcional)</option>
                        <option value="Bogotá">Bogotá</option>
                        <option value="Medellín">Medellín</option>
                        <option value="Manizales">Manizales</option>
                        <option value="Palmira">Palmira</option>
                        <option value="La Paz">La Paz</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>

                <div class="form-control mb-2">
                    <label class="label"><span class="label-text">Facultad del programa curricular</span></label>
                    <select class="select select-bordered w-full" name="facultadCurri">
                        <option value="" selected>Selecciona (opcional)</option>
                        <option value="Ingeniería">Ingeniería</option>
                        <option value="Minas">Minas</option>
                        <option value="Ingeniería y arquitectura">Ingeniería y arquitectura</option>
                        <option value="Ingeniería y administración">Ingeniería y administración</option>
                        <option value="Ciencias">Ciencias</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>

                <div class="form-control mb-2">
                    <label class="label"><span class="label-text">Nivel de formación</span></label>
                    <select class="select select-bordered w-full" name="nivelFormacion">
                        <option value="" selected>Selecciona (opcional)</option>
                        <option value="Pregrado">Pregrado</option>
                        <option value="Posgrado">Posgrado</option>
                    </select>
                </div>
            </div>
            
            <div class="flex justify-end gap-2 mt-4">
                <button type="submit" name="pdf" class="btn btn-primary">PDF</button>
                <button type="submit" name="excel" class="btn btn-primary">Excel</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</body>
</html>