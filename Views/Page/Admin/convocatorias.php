<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="../../Img/lOGO-BIGRADO_AZUL.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-regular-rounded/css/uicons-regular-rounded.css" />
    <title>Convocatorias</title>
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
                    <h1 class="text-2xl font-bold mb-3">Convocatorias</h1>
                    <p class="text-sm text-gray-500">Crea, edita y gestiona las convocatorias.</p>
                </div>
                <div class="flex justify-end mb-4">
                    <label for="nueva-convocatoria" class="btn btn-primary"><i class="fi fi-rr-plus"></i>Nueva convocatoria</label>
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
                                <input type="text" class="grow input-xs" placeholder="Buscar convocatoria..." name="nombre">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4 opacity-70">
                                    <path fill-rule="evenodd" d="M9.965 11.026a5 5 0 1 1 1.06-1.06l2.755 2.754a.75.75 0 1 1-1.06 1.06l-2.755-2.754ZM10.5 7a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" clip-rule="evenodd" />
                                </svg>
                            </label>
                        </div>
                        
                        <div class="flex gap-2 w-4/12">
                            <select class="select select-bordered select-xs w-full max-w-xs" name="convenio">
                                <option disabled selected> </option>
                                <option value=""></option>
                                <option value=""></option>
                                <option value=""></option>
                                <option value=""></option>
                                <option value=""></option>
                                <option value="Otro">Otro</option>
                            </select>

                            <select class="select select-bordered select-xs w-full max-w-xs" name="estado">
                                <option disabled selected>Estado</option>
                                <option value="Abierta">Abierta</option>
                                <option value="Cerrada">Cerrada</option>
                            </select>
                        </div>

                        <div class="flex justify-end gap-2 w-5/12">
                            <button type="submit" class="btn btn-xs btn-soft btn-primary"><i class="fi fi-rr-search"></i>Consultar</button> <!-- Botón para consultas específicas -->
                            <button onclick="cerrarFiltro()" class="btn btn-xs btn-soft btn-error"><i class="fi fi-rr-filter-slash"></i></button> <!-- Botón para ocultar y resetear filtros -->
                        </div>
                    </form>
                </div>
            </div>
            <!-- Tabla de convocatorias -->
            <div class="overflow-x-auto bg-base-100 rounded-box shadow-sm">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="w-[30%]">Convocatoria</th>
                            <th class="w-[25%]">Convenio</th>
                            <th class="w-[14%]">Periodo</th>
                            <th class="w-[14%]">Estado</th>
                            <th class="w-[17%]">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="font-bold">Convocatoria 1</td>                            
                            <td>
                                <span class="tooltip" data-tip="Saskatchewan, Canadá">University of Saskatchewan</span>
                            </td>
                            <td>
                                <div>10/04/2025</div>
                                <div>01/01/2030</div>
                            </td>
                            <td>Abierta</td>
                            <td>
                                <div class="flex gap-2">
                                    <label for="consultar-convocatoria" class="btn btn-sm btn-outline btn-success"><i class="fi fi-rr-search"></i></label>
                                    <label for="editar-convocatoria" class="btn btn-sm btn-outline btn-info"><i class="fi fi-rr-pencil"></i></label>
                                    <label for="desactivar-convocatoria" class="btn btn-sm btn-outline btn-warning"><i class="fi fi-rr-ban"></i></label>
                                    <label for="eliminar-convocatoria" class="btn btn-sm btn-outline btn-error"><i class="fi fi-rr-trash"></i></label>
                                </div>
                            </td>
                        </tr>
                        <!-- Más filas de ejemplo -->
                        <tr>
                            <td class="font-bold">Convocatoria 2</td>
                            <td>
                                <span class="tooltip" data-tip="Bochum, Alemanía">Ruhr universität Bochum</span>
                            </td>
                            <td>
                                <div>10/04/2025</div>
                                <div>01/01/2030</div>
                            </td>
                            <td>Cerrada</td>
                            <td>
                                <div class="flex gap-2">
                                    <label for="consultar-convocatoria" class="btn btn-sm btn-outline btn-success"><i class="fi fi-rr-search"></i></label>
                                    <label for="editar-convocatoria" class="btn btn-sm btn-outline btn-info"><i class="fi fi-rr-pencil"></i></label>
                                    <label for="desactivar-convocatoria" class="btn btn-sm btn-outline btn-warning"><i class="fi fi-rr-ban"></i></label>
                                    <label for="eliminar-convocatoria" class="btn btn-sm btn-outline btn-error"><i class="fi fi-rr-trash"></i></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="font-bold">Convocatoria 3</td>
                            <td>
                                <span class="tooltip" data-tip="Multicampus, Francia">INSA</span>
                            </td>
                            <td>
                                <div>10/04/2025</div>
                                <div>01/01/2030</div>
                            </td>
                            <td>Abierta</td>
                            <td>
                                <div class="flex gap-2">
                                    <label for="consultar-convocatoria" class="btn btn-sm btn-outline btn-success"><i class="fi fi-rr-search"></i></label>
                                    <label for="editar-convocatoria" class="btn btn-sm btn-outline btn-info"><i class="fi fi-rr-pencil"></i></label>
                                    <label for="desactivar-convocatoria" class="btn btn-sm btn-outline btn-warning"><i class="fi fi-rr-ban"></i></label>
                                    <label for="eliminar-convocatoria" class="btn btn-sm btn-outline btn-error"><i class="fi fi-rr-trash"></i></label>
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

<!-- Modal para crear convocatorias -->
<input type="checkbox" id="nueva-convocatoria" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box max-w-xl max-h-[85vh] overflow-y-auto">
        <h3 class="font-bold text-lg mb-4">Crear nueva convocatoria</h3>
        <!-- Formulario de registro -->
        <div class="py-4">
            <form class="space-y-4" method="POST" action="../../../Controllers/Admin/Convocatorias/convocatoria-controller.php?action=registrar" enctype="multipart/form-data">
                <div>
                    <h2 class="mb-3">Información general de la convocatoria</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Nombre de la convocatoria</span></label>
                        <input type="text" class="input input-bordered w-full" name="convocatoria" required />
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Convenio universitario</span></label>
                            <select class="select select-bordered w-full" name="convenio" required>
                                <option value="" disabled selected>Selecciona una opción</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                            </select>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">País</span></label>
                            <input type="text" class="input input-bordered w-full" name="pais"   /> <!-- El país se debe completar automáticamente según el convenio seleccionado -->
                        </div>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Programa Curricular</span></label>
                        <select class="select select-bordered w-full" name="programa-curricular" required>
                            <option value="" disabled selected>Selecciona una opción</option>
                                <?php foreach ($convenios as $convenio): ?>
                            <option value="<?= htmlspecialchars($convenio['id']) ?>">
                                        <?= htmlspecialchars($convenio['nombre']) ?>
                            </option>
                                <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Descripción de la oferta</span></label>
                        <textarea class="textarea w-full" name="descripcion" required></textarea>
                    </div>
                </div>
                <hr class="border-base-300">
                <div>
                    <h2 class="mb-3">Fechas y duración</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Inicio de la convocatoria</span></label>
                        <input type="date" class="input input-bordered w-full" name="inicio" required />
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Cierre de la convocatoria</span></label>
                            <input type="date" class="input input-bordered w-full" name="cierre" required />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Inicio del programa</span></label>
                        <input type="date" class="input input-bordered w-full" name="inicio-programa" required />
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Duración (años)</span></label>
                            <input type="text" class="input input-bordered w-full" name="duracion" required />
                        </div>
                    </div>
                </div>
                <hr class="border-base-300">
                <div>
                    <h2 class="mb-3">Documentación requerida</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Requisitos generales</span></label>
                        <textarea class="textarea w-full" name="requisitos-generales" required></textarea>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Requisitos académicos</span></label>
                        <textarea class="textarea w-full" name="requisitos-academicos" required></textarea>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Documentos de la convocatoria</span></label>
                        <textarea class="textarea w-full" name="documentos" required></textarea>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Carta de aceptación de términos</span></label>
                        <input type="file" class="file-input file-input-sm" name="carta-aceptacion" required/>
                    </div>
                </div>
                <hr class="border-base-300">
                <div>
                    <h2 class="mb-3">Preselección</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Proceso de preselección</span></label>
                        <textarea class="textarea w-full" name="preseleccion" required></textarea>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Cronograma</span></label>
                        <textarea class="textarea w-full" name="cronograma" required></textarea>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Aclaraciones y reclamaciones</span></label>
                        <textarea class="textarea w-full" name="aclaraciones" required></textarea>
                    </div>
                </div>
                <hr class="border-base-300">
                <div>
                    <h2 class="mb-3">Financiación y contacto</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Financiación</span></label>
                        <input type="text" class="input input-bordered w-full" name="financiacion" required />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Mayor información</span></label>
                        <textarea class="textarea w-full" name="informacion" required></textarea>
                    </div>
                </div>

                <!-- Botones del modal -->
                <div class="flex justify-end gap-2 mt-6">
                    <label for="nueva-convocatoria" class="btn">Cancelar</label>
                    <button type="submit" class="btn btn-primary">Crear convocatoria</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para consultar convocatorias -->
<input type="checkbox" id="consultar-convocatoria" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box max-w-xl max-h-[85vh] overflow-y-auto">
        <h3 class="font-bold text-lg mb-4">Detalle de la convocatoria</h3>
        <!-- Formulario de registro -->
        <div class="py-4">
            <form class="space-y-4" method="POST" action="">
                <div>
                    <h2 class="mb-3">Información general de la convocatoria</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Nombre de la convocatoria</span></label>
                        <input type="text" class="input input-bordered w-full" name="convocatoria" disabled readonly />
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Convenio universitario</span></label>
                            <select class="select select-bordered w-full" name="convenio" disabled readonly>
                                <option value="" disabled selected>Selecciona una opción</option>
                                <option value=""></option>
                                <option value=""></option>
                                <option value=""></option>
                            </select>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">País</span></label>
                            <input type="text" class="input input-bordered w-full" name="pais" disabled readonly />
                        </div>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Programa Curricular</span></label>
                        <select class="select select-bordered w-full" name="programa-curricular" disabled readonly>
                            <option value="" disabled selected>Seleccione un programa</option>
                            <option value=""></option>
                            <option value=""></option>
                            <option value=""></option>
                        </select>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Descripción de la oferta</span></label>
                        <textarea class="textarea w-full" name="descripcion" disabled readonly></textarea>
                    </div>
                </div>
                <hr class="border-base-300">
                <div>
                    <h2 class="mb-3">Fechas y duración</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Inicio de la convocatoria</span></label>
                        <input type="date" class="input input-bordered w-full" name="inicio" disabled readonly />
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Cierre de la convocatoria</span></label>
                            <input type="date" class="input input-bordered w-full" name="cierre" disabled readonly />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Inicio del programa</span></label>
                        <input type="date" class="input input-bordered w-full" name="inicio-programa" disabled readonly />
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Duración (años)</span></label>
                            <input type="text" class="input input-bordered w-full" name="duracion" disabled readonly />
                        </div>
                    </div>
                </div>
                <hr class="border-base-300">
                <div>
                    <h2 class="mb-3">Documentación requerida</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Requisitos generales</span></label>
                        <textarea class="textarea w-full" name="requisitos-generales" disabled readonly></textarea>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Requisitos académicos</span></label>
                        <textarea class="textarea w-full" name="requisitos-academicos" disabled readonly></textarea>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Documentos de la convocatoria</span></label>
                        <textarea class="textarea w-full" name="documentos" disabled readonly></textarea>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Carta de aceptación de términos</span></label>
                        <input type="file" class="file-input file-input-sm" name="carta-aceptacion" disabled readonly/>
                    </div>
                </div>
                <hr class="border-base-300">
                <div>
                    <h2 class="mb-3">Preselección</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Proceso de preselección</span></label>
                        <textarea class="textarea w-full" name="preseleccion" disabled readonly></textarea>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Cronograma</span></label>
                        <textarea class="textarea w-full" name="cronograma" disabled readonly></textarea>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Aclaraciones y reclamaciones</span></label>
                        <textarea class="textarea w-full" name="aclaraciones" disabled readonly></textarea>
                    </div>
                </div>
                <hr class="border-base-300">
                <div>
                    <h2 class="mb-3">Financiación y contacto</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Financiación</span></label>
                        <input type="text" class="input input-bordered w-full" name="financiacion" disabled readonly />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Mayor información</span></label>
                        <textarea class="textarea w-full" name="informacion" disabled readonly></textarea>
                    </div>
                </div>

                <!-- Botones del modal -->
                <div class="flex justify-end gap-2 mt-6">
                    <label for="consultar-convocatoria" class="btn">Cerrar detalle</label>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para editar convocatorias -->
<input type="checkbox" id="editar-convocatoria" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box max-w-xl max-h-[85vh] overflow-y-auto">
        <h3 class="font-bold text-lg mb-4">Editar convocatoria</h3>
        <!-- Formulario de registro -->
        <div class="py-4">
            <form class="space-y-4" method="POST" action="">
                <div>
                    <h2 class="mb-3">Información general de la convocatoria</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Nombre de la convocatoria</span></label>
                        <input type="text" class="input input-bordered w-full" name="convocatoria" required />
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Convenio universitario</span></label>
                            <select class="select select-bordered w-full" name="convenio" required>
                                <option value="" disabled selected>Selecciona una opción</option>
                                <option value=""></option>
                                <option value=""></option>
                                <option value=""></option>
                            </select>
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">País</span></label>
                            <input type="text" class="input input-bordered w-full" name="pais" disabled readonly /> <!-- El país se debe completar automáticamente según el convenio seleccionado -->
                        </div>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Programa Curricular</span></label>
                        <select class="select select-bordered w-full" name="programa-curricular" required>
                            <option value="" disabled selected>Seleccione un programa</option>
                            <option value=""></option>
                            <option value=""></option>
                            <option value=""></option>
                        </select>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Descripción de la oferta</span></label>
                        <textarea class="textarea w-full" name="descripcion" required></textarea>
                    </div>
                </div>
                <hr class="border-base-300">
                <div>
                    <h2 class="mb-3">Fechas y duración</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Inicio de la convocatoria</span></label>
                        <input type="date" class="input input-bordered w-full" name="inicio" required />
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Cierre de la convocatoria</span></label>
                            <input type="date" class="input input-bordered w-full" name="cierre" required />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Inicio del programa</span></label>
                        <input type="date" class="input input-bordered w-full" name="inicio-programa" required />
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Duración (años)</span></label>
                            <input type="text" class="input input-bordered w-full" name="duracion" required />
                        </div>
                    </div>
                </div>
                <hr class="border-base-300">
                <div>
                    <h2 class="mb-3">Documentación requerida</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Requisitos generales</span></label>
                        <textarea class="textarea w-full" name="requisitos-generales" required></textarea>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Requisitos académicos</span></label>
                        <textarea class="textarea w-full" name="requisitos-academicos" required></textarea>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Documentos de la convocatoria</span></label>
                        <textarea class="textarea w-full" name="documentos" required></textarea>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Carta de aceptación de términos</span></label>
                        <input type="file" class="file-input file-input-sm" name="carta-aceptacion" required/>
                    </div>
                </div>
                <hr class="border-base-300">
                <div>
                    <h2 class="mb-3">Preselección</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Proceso de preselección</span></label>
                        <textarea class="textarea w-full" name="preseleccion" required></textarea>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Cronograma</span></label>
                        <textarea class="textarea w-full" name="cronograma" required></textarea>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Aclaraciones y reclamaciones</span></label>
                        <textarea class="textarea w-full" name="aclaraciones" required></textarea>
                    </div>
                </div>
                <hr class="border-base-300">
                <div>
                    <h2 class="mb-3">Financiación y contacto</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Financiación</span></label>
                        <input type="text" class="input input-bordered w-full" name="financiacion" required />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Mayor información</span></label>
                        <textarea class="textarea w-full" name="informacion" required></textarea>
                    </div>
                </div>

                <!-- Botones del modal -->
                <div class="flex justify-end gap-2 mt-6">
                    <label for="editar-convocatoria" class="btn">Cancelar</label>
                    <button type="submit" class="btn btn-primary">Editar convocatoria</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para desactivar convocatorias -->
<input type="checkbox" id="desactivar-convocatoria" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box rounded-xl">
        <h3 class="font-bold text-lg mb-4">Desactivar convocatoria</h3>
        <div class="py-4">
            <p>¿Estás seguro que deseas desactivar esta convocatoria?</p>
            <p class="text-sm text-warning mt-2">Puedes reactivarla si lo deseas.</p>
        </div>
        <div class="flex justify-end gap-2 mt-4">
            <label for="desactivar-convocatoria" class="btn">Cancelar</label>
            <button type="submit" class="btn btn-warning">Desactivar convocatoria</button>
        </div>
    </div>
</div>

<!-- Modal para eliminar convocatoria -->
<input type="checkbox" id="eliminar-convocatoria" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box rounded-xl">
        <h3 class="font-bold text-lg mb-4">Eliminar convocatoria</h3>
        <div class="py-4">
            <p>¿Deseas eliminar permanentemente esta convocatoria?</p>
            <p class="text-sm text-error mt-2">Esta acción no se puede deshacer y todos los datos de la convocatoria serán eliminados.</p>
        </div>
        <div class="flex justify-end gap-2 mt-4">
            <label for="eliminar-convocatoria" class="btn">Cancelar</label>
            <button type="submit" class="btn btn-error">Eliminar convocatoria</button>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<script src="../../Js/filtrobusqueda.js"></script>
</body>
</html>