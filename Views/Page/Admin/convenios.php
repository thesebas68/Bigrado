<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="../../Img/lOGO-BIGRADO_AZUL.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-regular-rounded/css/uicons-regular-rounded.css" />
    <title>Convenios</title>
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
                    <h1 class="text-2xl font-bold mb-3">Convenios</h1>
                    <p class="text-sm text-gray-500">Crea, edita y gestiona los convenios universitarios.</p>
                </div>
                <div class="flex justify-end mb-4">
                    <label for="nuevo-convenio" class="btn btn-primary"><i class="fi fi-rr-plus"></i>Nuevo convenio</label>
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
                                <input type="text" class="grow input-xs" placeholder="Buscar convenio..." name="nombre">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4 opacity-70">
                                    <path fill-rule="evenodd" d="M9.965 11.026a5 5 0 1 1 1.06-1.06l2.755 2.754a.75.75 0 1 1-1.06 1.06l-2.755-2.754ZM10.5 7a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" clip-rule="evenodd" />
                                </svg>
                            </label>
                        </div>
                        <div class="flex gap-2 w-4/12">
                            <select class="select select-bordered select-xs w-full max-w-xs" name="pais">
                                <option disabled selected>País</option>
                                <option value=""></option>
                                <option value=""></option>
                                <option value=""></option>
                                <option value=""></option>
                                <option value=""></option>
                                <option value="Otro">Otro</option>
                            </select>

                            <select class="select select-bordered select-xs w-full max-w-xs" name="ciudad">
                                <option disabled selected>Ciudad</option>
                                <option value=""></option>
                                <option value=""></option>
                                <option value=""></option>
                                <option value=""></option>
                                <option value=""></option>
                                <option value="Otro">Otro</option>
                            </select>

                            <select class="select select-bordered select-xs w-full max-w-xs" name="tipo-convenio">
                                <option disabled selected>Tipo de convenio</option>
                                <option value=""></option>
                                <option value=""></option>
                            </select>
                        </div>
                        
                        <div class="flex justify-end gap-2 w-5/12">
                            <button type="submit" class="btn btn-xs btn-soft btn-primary"><i class="fi fi-rr-search"></i>Consultar</button> <!-- Botón para consultas específicas -->
                            <button onclick="cerrarFiltro()" class="btn btn-xs btn-soft btn-error"><i class="fi fi-rr-filter-slash"></i></button> <!-- Botón para ocultar y resetear filtros -->
                        </div>
                    </form>
                </div>
            </div>
            <div class="overflow-x-auto bg-base-100 rounded-box shadow-sm">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="w-[26%]">Universidad</th>
                            <th class="w-[15%]">País</th>
                            <th class="w-[15%]">Ciudad</th>
                            <th class="w-[27%]">Tipo</th>
                            <th class="w-[17%]">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="font-bold">University of Saskatchewan</td>
                            <td>Canadá</td>
                            <td>Saskatchewan</td>
                            <td>Doble titulación</td>
                            <td>
                                <div class="flex gap-2">
                                    <label for="consultar-convenio" class="btn btn-sm btn-outline btn-success"><i class="fi fi-rr-search"></i></label>
                                    <label for="editar-convenio" class="btn btn-sm btn-outline btn-info"><i class="fi fi-rr-pencil"></i></label>
                                    <label for="desactivar-convenio" class="btn btn-sm btn-outline btn-warning"><i class="fi fi-rr-ban"></i></label>
                                    <label for="eliminar-convenio" class="btn btn-sm btn-outline btn-error"><i class="fi fi-rr-trash"></i></label>
                                </div>
                            </td>
                        </tr>
                        <!-- Más filas de ejemplo -->
                        <tr>
                            <td class="font-bold">INSA</td>
                            <td>Francia</td>
                            <td>Multicampus</td>
                            <td>Intercambio académico</td>
                            <td>
                                <div class="flex gap-2">
                                    <label for="consultar-convenio" class="btn btn-sm btn-outline btn-success"><i class="fi fi-rr-search"></i></label>
                                    <label for="editar-convenio" class="btn btn-sm btn-outline btn-info"><i class="fi fi-rr-pencil"></i></label>
                                    <label for="desactivar-convenio" class="btn btn-sm btn-outline btn-warning"><i class="fi fi-rr-ban"></i></label>
                                    <label for="eliminar-convenio" class="btn btn-sm btn-outline btn-error"><i class="fi fi-rr-trash"></i></label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="font-bold">Ruhr universität Bochum</td>
                            <td>Alemanía</td>
                            <td>Bochum</td>
                            <td>Doble titulación</td>
                            <td>
                                <div class="flex gap-2">
                                    <label for="consultar-convenio" class="btn btn-sm btn-outline btn-success"><i class="fi fi-rr-search"></i></label>
                                    <label for="editar-convenio" class="btn btn-sm btn-outline btn-info"><i class="fi fi-rr-pencil"></i></label>
                                    <label for="desactivar-convenio" class="btn btn-sm btn-outline btn-warning"><i class="fi fi-rr-ban"></i></label>
                                    <label for="eliminar-convenio" class="btn btn-sm btn-outline btn-error"><i class="fi fi-rr-trash"></i></label>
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

<!-- Modal para crear convenios -->
<input type="checkbox" id="nuevo-convenio" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box rounded-xl max-h-[85vh] overflow-y-auto">
        <h3 class="font-bold text-lg mb-4">Crear nuevo convenio</h3>
        <!-- Formulario de registro -->
        <div class="py-4">
            <form class="space-y-4" method="POST" action="">
                <div>
                    <h2 class="mb-3">Información de la Universidad</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Universidad</span></label>
                        <input type="text" class="input input-bordered w-full" name="universidad" required />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">País</span></label>
                        <input type="text" class="input input-bordered w-full" name="pais" required />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Ciudad</span></label>
                        <input type="text" class="input input-bordered w-full" name="ciudad" required />
                    </div>
                </div>
                <hr class="border-base-300">
                <div>
                    <h2 class="mb-3">Contacto en la universidad de destino</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Nombre</span></label>
                        <input type="text" class="input input-bordered w-full" name="nombre-contacto" required />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Teléfono</span></label>
                        <input type="text" class="input input-bordered w-full" name="telefono" required />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Correo</span></label>
                        <input type="text" class="input input-bordered w-full" name="correo" required />
                    </div>
                </div>
                <hr class="border-base-300">
                <div>
                    <h2 class="mb-3">Detalles del convenio</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Nombre del convenio</span></label>
                        <input type="text" class="input input-bordered w-full" name="nombre-convenio" required />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Tipo de convenio</span></label>
                        <input type="text" class="input input-bordered w-full" name="tipo-convenio" required />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Estado de convenio</span></label>
                        <input type="text" class="input input-bordered w-full" name="estado" required />
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Fecha de inicio</span></label>
                        <input type="date" class="input input-bordered w-full" name="inicio" required />
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Fecha de finalización</span></label>
                            <input type="date" class="input input-bordered w-full" name="fin" required />
                        </div>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Documento firmado</span></label>
                        <input type="file" class="file-input file-input-sm" name="documento" required/>
                    </div>
                </div>
                <hr class="border-base-300">
                <div>
                    <h2 class="mb-3">Coordinadores del Convenio</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Coordinador de origen</span></label>
                        <input type="text" class="input input-bordered w-full" name="coordinador-origen" required />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Coordinador de destino</span></label>
                        <input type="text" class="input input-bordered w-full" name="coordinador-destino" required />
                    </div>
                </div>

                <!-- Botones del modal -->
                <div class="flex justify-end gap-2 mt-6">
                    <label for="nuevo-convenio" class="btn">Cancelar</label>
                    <button type="submit" class="btn btn-primary">Crear convenio</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para consultar convenios -->
<input type="checkbox" id="consultar-convenio" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box rounded-xl max-h-[85vh] overflow-y-auto">
        <h3 class="font-bold text-lg mb-4">Detalle del convenio</h3>
        <!-- Formulario de registro -->
        <div class="py-4">
            <form class="space-y-4" method="POST" action="">
                <div>
                    <h2 class="mb-3">Información de la Universidad</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Universidad</span></label>
                        <input type="text" class="input input-bordered w-full" name="universidad" disabled readonly />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">País</span></label>
                        <input type="text" class="input input-bordered w-full" name="pais" disabled readonly />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Ciudad</span></label>
                        <input type="text" class="input input-bordered w-full" name="ciudad" disabled readonly />
                    </div>
                </div>
                <hr class="border-base-300">
                <div>
                    <h2 class="mb-3">Contacto en la universidad de destino</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Nombre</span></label>
                        <input type="text" class="input input-bordered w-full" name="nombre-contacto" disabled readonly />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Teléfono</span></label>
                        <input type="text" class="input input-bordered w-full" name="telefono" disabled readonly />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Correo</span></label>
                        <input type="text" class="input input-bordered w-full" name="correo" disabled readonly />
                    </div>
                </div>
                <hr class="border-base-300">
                <div>
                    <h2 class="mb-3">Detalles del convenio</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Nombre del convenio</span></label>
                        <input type="text" class="input input-bordered w-full" name="nombre-convenio" disabled readonly />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Tipo de convenio</span></label>
                        <input type="text" class="input input-bordered w-full" name="tipo-convenio" disabled readonly />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Estado de convenio</span></label>
                        <input type="text" class="input input-bordered w-full" name="estado" disabled readonly />
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Fecha de inicio</span></label>
                        <input type="date" class="input input-bordered w-full" name="inicio" disabled readonly />
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Fecha de finalización</span></label>
                            <input type="date" class="input input-bordered w-full" name="fin" disabled readonly />
                        </div>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Documento firmado</span></label>
                        <input type="file" class="file-input file-input-sm" name="documento" disabled readonly/>
                    </div>
                </div>
                <hr class="border-base-300">
                <div>
                    <h2 class="mb-3">Coordinadores del Convenio</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Coordinador de origen</span></label>
                        <input type="text" class="input input-bordered w-full" name="coordinador-origen" disabled readonly />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Coordinador de destino</span></label>
                        <input type="text" class="input input-bordered w-full" name="coordinador-destino" disabled readonly />
                    </div>
                </div>

                <!-- Botones del modal -->
                <div class="flex justify-end gap-2 mt-6">
                    <label for="consultar-convenio" class="btn">Cerrar detalle</label>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para editar convenios -->
<input type="checkbox" id="editar-convenio" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box rounded-xl max-h-[85vh] overflow-y-auto">
        <h3 class="font-bold text-lg mb-4">Editar convenio</h3>
        <!-- Formulario de registro -->
        <div class="py-4">
            <form class="space-y-4" method="POST" action="">
                <div>
                    <h2 class="mb-3">Información de la Universidad</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Universidad</span></label>
                        <input type="text" class="input input-bordered w-full" name="universidad" required />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">País</span></label>
                        <input type="text" class="input input-bordered w-full" name="pais" required />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Ciudad</span></label>
                        <input type="text" class="input input-bordered w-full" name="ciudad" required />
                    </div>
                </div>
                <hr class="border-base-300">
                <div>
                    <h2 class="mb-3">Contacto en la universidad de destino</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Nombre</span></label>
                        <input type="text" class="input input-bordered w-full" name="nombre-contacto" required />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Teléfono</span></label>
                        <input type="text" class="input input-bordered w-full" name="telefono" required />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Correo</span></label>
                        <input type="text" class="input input-bordered w-full" name="correo" required />
                    </div>
                </div>
                <hr class="border-base-300">
                <div>
                    <h2 class="mb-3">Detalles del convenio</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Nombre del convenio</span></label>
                        <input type="text" class="input input-bordered w-full" name="nombre-convenio" required />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Tipo de convenio</span></label>
                        <input type="text" class="input input-bordered w-full" name="tipo-convenio" required />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Estado de convenio</span></label>
                        <input type="text" class="input input-bordered w-full" name="estado" required />
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                        <div class="form-control">
                            <label class="label"><span class="label-text">Fecha de inicio</span></label>
                        <input type="date" class="input input-bordered w-full" name="inicio" required />
                        </div>
                        <div class="form-control">
                            <label class="label"><span class="label-text">Fecha de finalización</span></label>
                            <input type="date" class="input input-bordered w-full" name="fin" required />
                        </div>
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Documento firmado</span></label>
                        <input type="file" class="file-input file-input-sm" name="documento" required/>
                    </div>
                </div>
                <hr class="border-base-300">
                <div>
                    <h2 class="mb-3">Coordinadores del Convenio</h2>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Coordinador de origen</span></label>
                        <input type="text" class="input input-bordered w-full" name="coordinador-origen" required />
                    </div>
                    <div class="form-control mb-2">
                        <label class="label"><span class="label-text">Coordinador de destino</span></label>
                        <input type="text" class="input input-bordered w-full" name="coordinador-destino" required />
                    </div>
                </div>

                <!-- Botones del modal -->
                <div class="flex justify-end gap-2 mt-6">
                    <label for="editar-convenio" class="btn">Cancelar</label>
                    <button type="submit" class="btn btn-primary">Editar convenio</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para desactivar convenio -->
<input type="checkbox" id="desactivar-convenio" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box rounded-xl">
        <h3 class="font-bold text-lg mb-4">Desactivar convenio</h3>
        <div class="py-4">
            <p>¿Estás seguro que deseas desactivar este convenio?</p>
            <p class="text-sm text-warning mt-2">Puedes reactivarlo si lo deseas.</p>
        </div>
        <div class="flex justify-end gap-2 mt-4">
            <label for="desactivar-convenio" class="btn">Cancelar</label>
            <button type="submit" class="btn btn-warning">Desactivar convenio</button>
        </div>
    </div>
</div>

<!-- Modal para eliminar convenio -->
<input type="checkbox" id="eliminar-convenio" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box rounded-xl">
        <h3 class="font-bold text-lg mb-4">Eliminar convenio</h3>
        <div class="py-4">
            <p>¿Estás seguro que deseas eliminar permanentemente este convenio?</p>
            <p class="text-sm text-error mt-2">Esta acción no se puede deshacer y todos los datos del convenio serán eliminados.</p>
        </div>
        <div class="flex justify-end gap-2 mt-4">
            <label for="eliminar-convenio" class="btn">Cancelar</label>
            <button type="submit" class="btn btn-error">Eliminar convenio</button>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<script src="../../Js/filtrobusqueda.js"></script>
</body>
</html>