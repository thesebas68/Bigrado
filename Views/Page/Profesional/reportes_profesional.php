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
                <label for="modal-fechas" 
                        class="bg-white px-6 py-7 flex items-center gap-4 rounded-box shadow-sm hover:bg-gray-100 transition cursor-pointer"
                        data-reporte="Usuarios" onclick="seleccionarReporte(this)">
                    <i class="fi fi-rr-users"></i>
                    <span class="label-text">Usuarios</span>
                </label>

                <!-- Card: Programas curriculares -->
                <label for="modal-fechas" 
                        class="bg-white px-6 py-7 flex items-center gap-3 rounded-box shadow-sm hover:bg-gray-100 transition cursor-pointer"
                        data-reporte="Programas curriculares" onclick="seleccionarReporte(this)">
                    <i class="fi fi-rr-table-list"></i>
                    <span class="label-text">Programas curriculares</span>
                </label>
                
                <!-- Card: Convenios -->
                <label for="modal-fechas" 
                        class="bg-white px-6 py-7 flex items-center gap-3 rounded-box shadow-sm hover:bg-gray-100 transition cursor-pointer"
                        data-reporte="Convenios" onclick="seleccionarReporte(this)">
                    <i class="fi fi-rr-school"></i>
                    <span class="label-text">Convenios</span>
                </label>

                <!-- Card: Convocatorias -->
                <label for="modal-fechas" 
                        class="bg-white px-6 py-7 flex items-center gap-3 rounded-box shadow-sm hover:bg-gray-100 transition cursor-pointer"
                        data-reporte="Convocatorias" onclick="seleccionarReporte(this)">
                    <i class="fi fi-rr-calendar"></i>
                    <span class="label-text">Convocatorias</span>
                </label>

                <!-- Card: Inscripciones -->
                <label for="modal-fechas" 
                        class="bg-white px-6 py-7 flex items-center gap-3 rounded-box shadow-sm hover:bg-gray-100 transition cursor-pointer"
                        data-reporte="Inscripciones" onclick="seleccionarReporte(this)">
                    <i class="fi fi-rr-blog-pencil"></i>
                    <span class="label-text">Inscripciones</span>
                </label>

                <!-- Card: Seguimientos -->
                <label for="modal-fechas" 
                        class="bg-white px-6 py-7 flex items-center gap-3 rounded-box shadow-sm hover:bg-gray-100 transition cursor-pointer"
                        data-reporte="Seguimientos" onclick="seleccionarReporte(this)">
                    <i class="fi fi-rr-list-timeline"></i>
                    <span class="label-text">Seguimientos</span>
                </label>
            </div>
    </main>
</div>

<!-- SIDEBAR -->
<?php include ("sidebar_profesional.php") ?>

<!-- Modal para exportar el reporte -->
<input type="checkbox" id="modal-fechas" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box rounded-xl max-w-sm">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-lg">Generar reporte</h3>
            <label for="modal-fechas" class="cursor-pointer text-xl">✕</label>
        </div>

        <!-- Formulario de fechas -->
        <form class="flex flex-col gap-4" method="POST" action="">
            <input type="hidden" name="reporte" id="reporteSeleccionado" />

            <div class="form-control">
                <label class="label"><span class="label-text">Desde</span></label>
                <input type="date" class="input input-bordered w-full" name="desde" required />
            </div>

            <div class="form-control">
                <label class="label"><span class="label-text">Hasta</span></label>
                <input type="date" class="input input-bordered w-full" name="hasta" required />
            </div>

            <div class="flex justify-end gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Generar reporte</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<script>
function seleccionarReporte(elemento) {
    const reporte = elemento.getAttribute('data-reporte');
    document.getElementById('reporteSeleccionado').value = reporte;
}
</script>
</body>
</html>