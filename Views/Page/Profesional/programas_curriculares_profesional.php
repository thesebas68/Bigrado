<!DOCTYPE html>
<?php
// Iniciar sesión para manejar variables globales como alertas o mensajes temporales
session_start();
// Incluir el modelo que contiene las funciones relacionadas con Programa Curricular
require_once "../../../Models/Programa_Curricular/models-Programa_curricular.php";

// Instanciar el modelo
$modelo = new Programa_curricular();
// Obtener los programas curriculares registrados
$programas = $modelo->consul_General_Programa_Curric(); // Trae todos los programas activos

// Mostrar mensajes de éxito/error
if (isset($_SESSION['success'])) {
    $mensajeExito = $_SESSION['success'];
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    $mensajeError = $_SESSION['error'];
    unset($_SESSION['error']);
}

// Depuración: Verificar qué datos se están obteniendo
// echo "<pre>";
// var_dump($programas);
// echo "</pre>";
?>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="../../Img/lOGO-BIGRADO_AZUL.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-regular-rounded/css/uicons-regular-rounded.css" />
    <title>Programas curriculares</title>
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
        <!-- Mostrar mensajes -->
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
            <!-- Encabezado de la sección -->
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h1 class="text-2xl font-bold mb-3">Programas curriculares</h1>
                    <p class="text-sm text-gray-500">Crea, edita y gestiona los programas curriculares.</p>
                </div>
                <div class="flex justify-end mb-4">
                    <label for="nuevo-programa" class="btn btn-primary"><i class="fi fi-rr-plus"></i> Nuevo programa</label>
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
                    <form class="flex flex-col md:flex-row bg-base-100 gap-4 p-3 rounded-box shadow-sm justify-between" method="POST" action="../../../Controllers/Profesional_apoyo/Programas-Curriculares/contr-progra-curric-cons-esp.php">
                        <div class="flex flex-1 gap-2">
                            <label class="input input-bordered input-xs w-full max-w-xs">
                                <input type="text" class="grow input-xs" placeholder="Buscar programa..." name="nombre">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4 opacity-70">
                                    <path fill-rule="evenodd" d="M9.965 11.026a5 5 0 1 1 1.06-1.06l2.755 2.754a.75.75 0 1 1-1.06 1.06l-2.755-2.754ZM10.5 7a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" clip-rule="evenodd" />
                                </svg>
                            </label>
                        </div>
                        <div class="flex flex-1 gap-2">
                            <select class="select select-bordered select-xs w-full max-w-xs" name="sedeCurri">
                                <option disabled selected>Sede</option>
                                <option value="Bogotá">Bogotá</option>
                                <option value="Medellín">Medellín</option>
                                <option value="Manizales">Manizales</option>
                                <option value="Palmira">Palmira</option>
                                <option value="La Paz">La Paz</option>
                                <option value="Otro">Otro</option>
                            </select>

                            <select class="select select-bordered select-xs w-full max-w-xs" name="facultadCurri">
                                <option disabled selected>Facultad</option>
                                <option value="Ingeniería">Ingeniería</option>
                                <option value="Minas">Minas</option>
                                <option value="Ingeniería y arquitectura">Ingeniería y arquitectura</option>
                                <option value="Ingeniería y administración">Ingeniería y administración</option>
                                <option value="Ciencias">Ciencias</option>
                                <option value="Otro">Otro</option>
                            </select>

                            <select class="select select-bordered select-xs w-full max-w-xs" name="nivelFormacion">
                                <option disabled selected>Formación</option>
                                <option value="Pregrado">Pregrado</option>
                                <option value="Posgrado">Posgrado</option>
                            </select>
                        </div>
                        

                        <div class="flex flex-1 justify-end gap-2">
                            <button type="submit" class="btn btn-xs btn-soft btn-primary"><i class="fi fi-rr-search"></i>Consultar</button> <!-- Botón para consultas específicas -->
                            <button onclick="cerrarFiltro()" class="btn btn-xs btn-soft btn-error"><i class="fi fi-rr-filter-slash"></i></button> <!-- Botón para ocultar y resetear filtros -->
                        </div>
                    </form>
                </div>
            </div>
            <!-- Tabla de programas -->
            <div class="overflow-x-auto bg-base-100 rounded-box shadow-sm">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Sede</th>
                            <th>Facultad</th>
                            <th>Nivel de formación</th>
                            <th>Coordinador</th>
                            <th>Teléfono</th>
                            <th>Correo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Mostrar los programas filtrados o todos -->
                        <?php
                            $datosAMostrar = $_SESSION['resultados_filtrados'] ?? $programas;

                            if (is_array($datosAMostrar) && count($datosAMostrar) > 0): // Verifica si $datosAMostrar es un arreglo y contiene al menos un elemento
                                foreach ($datosAMostrar as $programa): // Recorre cada programa curricular dentro del arreglo $datosAMostrar
                            ?>
                                <tr>
                                    <td><?= htmlspecialchars($programa['Nombre_Programa_Curricular'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($programa['Sede_Programa_Curricular'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($programa['Facultad_Programa_Curricular'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($programa['Nivel_formacion'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($programa['Nombre_Coordinador_Curricular'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($programa['Telefono_Coordinador_Curricular'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($programa['Correo_Coordinador_Curricular'] ?? '') ?></td>
                                    <td>
                                        <!-- Botones de acciones (editar / eliminar) -->
                                        <div class="flex gap-2">                                
                                            <div class="flex justify-end">
                                                <label for="editar-programa-<?= $programa['id_Programa_Curricular'] ?>" class="btn btn-sm btn-outline btn-info">
                                                    <i class="fi fi-rr-pencil"></i>
                                                </label>
                                            </div>                                 
                                            <!-- <div class="flex justify-end">
                                                <label for="eliminar-programa-<?php //echo $programa['id_Programa_Curricular'] ?? ''; ?>" 
                                                       class="btn btn-sm btn-outline btn-error">
                                                    <i class="fi fi-rr-trash"></i>
                                                </label>
                                            </div> -->
                                        </div>
                                    </td>
                                </tr>
                            <?php
                                endforeach;
                                unset($_SESSION['resultados_filtrados']); // Limpiar resultados filtrados para no reutilizarlos
                            else:
                            ?>
                            <tr>
                                <td colspan="8" class="text-center py-4">No hay programas curriculares registrados</td>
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
<?php include ("sidebar_profesional.php") ?>

<!-- Modal para crear programa -->
<input type="checkbox" id="nuevo-programa" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box rounded-xl max-h-[85vh] overflow-y-auto">
        <h3 class="font-bold text-lg mb-4">Nuevo programa</h3>
        <!-- Formulario de registro -->
        <form class="flex flex-col gap-4" method="POST" action="../../../Controllers/Profesional_apoyo/Programas-Curriculares/contr-progra-curric-Reg.php">
            <div class="form-control">
                <label class="label"><span class="label-text">Nombre del programa curricular</span></label>
                <input type="text" class="input input-bordered w-full" name="programaCurri" required />
            </div>

            <div class="form-control">
                <label class="label"><span class="label-text">Sede del programa curricular</span></label>
                <select class="select select-bordered w-full" name="sedeCurri" required>
                    <option value="" disabled selected>Selecciona</option>
                    <option value="Bogotá">Bogotá</option>
                    <option value="Medellín">Medellín</option>
                    <option value="Manizales">Manizales</option>
                    <option value="Palmira">Palmira</option>
                    <option value="La Paz">La Paz</option>
                    <option value="Otro">Otro</option>
                </select>
            </div>

            <div class="form-control">
                <label class="label"><span class="label-text">Facultad del programa curricular</span></label>
                <select class="select select-bordered w-full" name="facultadCurri" required>
                    <option value="" disabled selected>Selecciona</option>
                    <option value="Ingeniería">Ingeniería</option>
                    <option value="Minas">Minas</option>
                    <option value="Ingeniería y arquitectura">Ingeniería y arquitectura</option>
                    <option value="Ingeniería y administración">Ingeniería y administración</option>
                    <option value="Ciencias">Ciencias</option>
                    <option value="Otro">Otro</option>
                </select>
            </div>

            <div class="form-control">
                <label class="label"><span class="label-text">Nivel de formación</span></label>
                <select class="select select-bordered w-full" name="nivelformacion" required>
                    <option value="" disabled selected>Selecciona</option>
                    <option value="Pregrado">Pregrado</option>
                    <option value="Posgrado">Posgrado</option>
                </select>
            </div>

            <div class="form-control">
                <label class="label"><span class="label-text">Nombre del coordinador curricular</span></label>
                <input type="text" class="input input-bordered w-full" name="coordinadorCurri" required />
            </div>

            <div class="form-control">
                <label class="label"><span class="label-text">Teléfono del coordinador curricular</span></label>
                <input type="text" class="input input-bordered w-full" name="telefonoCurri" required />
            </div>

            <div class="form-control">
                <label class="label"><span class="label-text">Correo del coordinador curricular</span></label>
                <input type="email" class="input input-bordered w-full" name="correoCurri" required />
            </div>

            <!-- Botones del modal -->
            <div class="flex justify-end gap-2 mt-4">
                <label for="nuevo-programa" class="btn">Cancelar</label>
                <button type="submit" class="btn btn-primary">Crear programa</button>
            </div>
        </form>
    </div>
</div>

<!-- Modales para editar programas (uno por cada programa) -->
<?php if (is_array($programas) && count($programas) > 0): ?>
    <?php foreach ($programas as $programa): ?>
        <!-- Modal para editar programa -->
        <input type="checkbox" id="editar-programa-<?php echo $programa['id_Programa_Curricular'] ?? ''; ?>" class="modal-toggle"/>
        <div class="modal">
            <div class="modal-box rounded-xl">
                <h3 class="font-bold text-lg mb-4">Editar programa</h3>
                <!-- Formulario de edición -->
                <form class="flex flex-col gap-4" method="POST" action="../../../Controllers/Profesional_apoyo/Programas-Curriculares/contr-progra-curric-editar.php">
                    <input type="hidden" name="id" value="<?php echo $programa['id_Programa_Curricular'] ?? ''; ?>">
                    
                    <div class="form-control">
                        <label class="label"><span class="label-text">Nombre del programa curricular</span></label>
                        <input type="text" class="input input-bordered w-full" name="programa" 
                               value="<?php echo htmlspecialchars($programa['Nombre_Programa_Curricular'] ?? ''); ?>" required />
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text">Sede del programa curricular</span></label>
                        <select class="select select-bordered w-full" name="sede" required>
                            <option value="Bogotá" <?php echo ($programa['Sede_Programa_Curricular'] ?? '') == 'bogota' ? 'selected' : ''; ?>>Bogotá</option>
                            <option value="Medellín" <?php echo ($programa['Sede_Programa_Curricular'] ?? '') == 'medellin' ? 'selected' : ''; ?>>Medellín</option>
                            <option value="Manizales" <?php echo ($programa['Sede_Programa_Curricular'] ?? '') == 'manizales' ? 'selected' : ''; ?>>Manizales</option>
                            <option value="Palmira" <?php echo ($programa['Sede_Programa_Curricular'] ?? '') == 'palmira' ? 'selected' : ''; ?>>Palmira</option>
                            <option value="La Paz" <?php echo ($programa['Sede_Programa_Curricular'] ?? '') == 'lapaz' ? 'selected' : ''; ?>>La Paz</option>
                            <option value="Otro" <?php echo ($programa['Sede_Programa_Curricular'] ?? '') == 'otro' ? 'selected' : ''; ?>>Otro</option>
                        </select>
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text">Facultad del programa curricular</span></label>
                        <select class="select select-bordered w-full" name="facultad" required>
                            <option value="Ingeniería" <?php echo ($programa['Facultad_Programa_Curricular'] ?? '') == 'ingenieria' ? 'selected' : ''; ?>>Ingeniería</option>
                            <option value="Minas" <?php echo ($programa['Facultad_Programa_Curricular'] ?? '') == 'minas' ? 'selected' : ''; ?>>Minas</option>
                            <option value="Ingeniería y arquitectura" <?php echo ($programa['Facultad_Programa_Curricular'] ?? '') == 'ingyarqu' ? 'selected' : ''; ?>>Ingeniería y arquitectura</option>
                            <option value="Ingeniería y administración" <?php echo ($programa['Facultad_Programa_Curricular'] ?? '') == 'ingyadmin' ? 'selected' : ''; ?>>Ingeniería y administración</option>
                            <option value="Ciencias" <?php echo ($programa['Facultad_Programa_Curricular'] ?? '') == 'ciencias' ? 'selected' : ''; ?>>Ciencias</option>
                            <option value="Otro" <?php echo ($programa['Facultad_Programa_Curricular'] ?? '') == 'otro' ? 'selected' : ''; ?>>Otro</option>
                        </select>
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text">Nivel de formación</span></label>
                        <select class="select select-bordered w-full" name="nivelformacion" required>
                            <option value="Pregrado" <?php echo ($programa['Nivel_formacion'] ?? '') == 'pregrado' ? 'selected' : ''; ?>>Pregrado</option>
                            <option value="Posgrado" <?php echo ($programa['Nivel_formacion'] ?? '') == 'posgrado' ? 'selected' : ''; ?>>Posgrado</option>
                        </select>
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text">Nombre del coordinador curricular</span></label>
                        <input type="text" class="input input-bordered w-full" name="coordinador" 
                               value="<?php echo htmlspecialchars($programa['Nombre_Coordinador_Curricular'] ?? ''); ?>" required />
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text">Teléfono del coordinador curricular</span></label>
                        <input type="text" class="input input-bordered w-full" name="telefono" 
                               value="<?php echo htmlspecialchars($programa['Telefono_Coordinador_Curricular'] ?? ''); ?>" required />
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text">Correo del coordinador curricular</span></label>
                        <input type="email" class="input input-bordered w-full" name="correo" 
                               value="<?php echo htmlspecialchars($programa['Correo_Coordinador_Curricular'] ?? ''); ?>" required />
                    </div>

                    <!-- Botones del modal -->
                    <div class="flex justify-end gap-2 mt-4">
                        <label for="editar-programa-<?php echo $programa['id_Programa_Curricular'] ?? ''; ?>" class="btn">Cancelar</label>
                        <button type="submit" class="btn btn-primary">Guardar cambios</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal para eliminar programa -->
        <input type="checkbox" id="eliminar-programa-<?php echo $programa['id_Programa_Curricular'] ?? ''; ?>" class="modal-toggle"/>
        <div class="modal">
            <div class="modal-box rounded-xl">
                <h3 class="font-bold text-lg mb-4">Eliminar programa</h3>
                <div class="py-4">
                    <p>¿Estás seguro que deseas eliminar el programa de <?php echo htmlspecialchars($programa['Nombre_Programa_Curricular'] ?? ''); ?>?</p>
                    <p class="text-sm text-error mt-2">Esta acción no se puede deshacer.</p>
                </div>
                <form method="POST" action="../../../Controllers/Profesional_apoyo/Programas-Curriculares/contr-progra-curric-Elim.php">
                    <input type="hidden" name="id" value="<?php echo $programa['id_Programa_Curricular'] ?? ''; ?>">
                    <div class="flex justify-end gap-2 mt-4">
                        <label for="eliminar-programa-<?php echo $programa['id_Programa_Curricular'] ?? ''; ?>" class="btn">Cancelar</label>
                        <button type="submit" class="btn btn-error">Eliminar programa</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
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
<?php unset($_SESSION['alerta']); endif; ?>
</body>
</html>