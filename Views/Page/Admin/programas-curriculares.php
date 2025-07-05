<?php
require_once "../../../Models/Programa_Curricular/models-Programa_curricular.php";
$programaModel = new Programa_curricular();
$programas = $programaModel->consul_General_Programa_Curric();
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

    <!-- Para la tabla dinamica -->
     <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

    <title>Parogramas curriculares</title>
    
</head>
<body>
    

<div class="drawer lg:drawer-open">
    <input id="drawer-toggle" type="checkbox" class="drawer-toggle" />
    
    <!-- CONTENIDO PRINCIPAL -->
    <div class="drawer-content flex flex-col bg-base-200 min-h-screen">

    <!-- HEADER -->
    <?php include ("topbar-adm.php") ?>

    <!-- CONTENIDO -->
    <main class="flex-1 px-12 py-8">
        <div class="flex flex-col gap-4">
            <!-- Encabezado de la sección -->
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold mb-3">Programas curriculares</h1>
                    <p class="text-sm text-gray-500">Crea, edita y gestiona los programas curriculares.</p>
                </div>
                <div class="flex justify-end mb-4">
                    <label for="nuevo-programa" class="btn btn-primary"><i class="fi fi-rr-plus"></i>Nuevo programa</label>
                </div>
            </div>        
            <!-- Filtros y búsqueda -->
            <!-- <div class="flex flex-col md:flex-row gap-4 bg-base-100 p-4 rounded-box shadow-sm">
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
            </div> -->
            <!-- Tabla de programas -->
            <div class="overflow-x-auto bg-base-100 rounded-box shadow-sm mt-6">
                <div class="overflow-x-auto">
  <table class="table table-xs">
    <thead>
      <tr>
        <th>Id</th>
        <th>Nombre del programa</th>
        <th>Sede del programa</th>
        <th>Facultad del programa</th>
        <th>Nombre del coordinador</th>
        <th>Telefono del coordinador</th>
        <th>Correo del coordinador</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
<?php foreach ($programas as $programa): ?>
<tr>
    <td><?= htmlspecialchars($programa['id']) ?></td>
    <td><?= htmlspecialchars($programa['Nombre_Programa_Curricular']) ?></td>
    <td><!-- Sede --></td>
    <td><!-- Facultad --></td>
    <td><?= htmlspecialchars($programa['Nombre_Coordinador_Curricular']) ?></td>
    <td><?= htmlspecialchars($programa['Telefono_Coordinador_Curricular']) ?></td>
    <td><?= htmlspecialchars($programa['Correo_Coordinador_Curricular']) ?></td>
    <td>
        <!-- PASAR ID y datos como atributos al botón -->
        <button class="btn btn-sm btn-outline editar-btn"
            data-id="<?= $programa['id'] ?>"
            data-nombre="<?= $programa['Nombre_Programa_Curricular'] ?>"
            data-coordinador="<?= $programa['Nombre_Coordinador_Curricular'] ?>"
            data-telefono="<?= $programa['Telefono_Coordinador_Curricular'] ?>"
            data-correo="<?= $programa['Correo_Coordinador_Curricular'] ?>"
            onclick="abrirModalEditar(this)">Editar</button>

        <form method="POST" action="../../../Controllers/Admin/Programas-curriculares/contr-progra-curric-Eliminar.php" style="display:inline;">
            <input type="hidden" name="id" value="<?= $programa['id'] ?>">
            <button type="submit" class="btn btn-sm btn-error">Eliminar</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</tbody>


    
  </table>
</div>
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
<?php include ("sidebar-adm.php") ?>

<!-- Modal para crear programa -->
<input type="checkbox" id="nuevo-programa" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box rounded-xl">
        <h3 class="font-bold text-lg mb-4">Nuevo programa</h3>
        <!-- Formulario de registro -->
        <form class="flex flex-col gap-4" method="POST" action="../../../Controllers/Admin/Programas-curriculares/contr-progra-curric-Reg.php">
            <div class="form-control">
                <label class="label"><span class="label-text">Nombre del programa curricular</span></label>
                <input type="text" class="input input-bordered w-full" name="programaCurri" required />
            </div>

            <div class="form-control">
<<<<<<< HEAD
<<<<<<< HEAD
                <label class="label"><span class="label-text">Sede del programa curricular</span></label>
                <select class="select select-bordered w-full" name="sedeCurri" required>
                    <option value="" disabled selected>Selecciona</option>
                    <option value="bogota">Bogotá</option>
                    <option value="medellin">Medellín</option>
                    <option value="manizales">Manizales</option>
                    <option value="palmira">Palmira</option>
                    <option value="lapaz">La Paz</option>
                    <option value="otro">Otro</option>
                </select>
            </div>

            <div class="form-control">
                <label class="label"><span class="label-text">Facultad del programa curricular</span></label>
                <select class="select select-bordered w-full" name="facultadCurri" required>
                    <option value="" disabled selected>Selecciona</option>
                    <option value="ingenieria">Ingeniería</option>
                    <option value="minas">Minas</option>
                    <option value="ingyarqu">Ingeniería y arquitectura</option>
                    <option value="ingyadmin">Ingeniería y administración</option>
                    <option value="ciencias">Ciencias</option>
                    <option value="otro">Otro</option>
                </select>
            </div>

            <div class="form-control">
=======
>>>>>>> cfe33d9a6ee1dea1078f34e42d72d7b5708a9eef
=======
>>>>>>> parent of 2fff4f4 (Ajustes generales, se mejora el formulario de)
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
                <label for="nuevo-programa" class="btn btn-outline">Cancelar</label>
                <button type="submit" class="btn btn-primary">Crear programa</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal para editar programa -->
<input type="checkbox" id="editar-programa" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box rounded-xl">
        <h3 class="font-bold text-lg mb-4">Editar programa</h3>
        <!-- Formulario de registro -->
<<<<<<< HEAD
        <form class="flex flex-col gap-4" method="POST" action="">
            <div class="form-control">
                <label class="label"><span class="label-text">Nombre del programa curricular</span></label>
                <input type="text" class="input input-bordered w-full" name="programaCurri" required />
            </div>

            <div class="form-control">
                <label class="label"><span class="label-text">Sede del programa curricular</span></label>
                <select class="select select-bordered w-full" name="sedeCurri" required>
                    <option value="" disabled selected>Selecciona</option>
                    <option value="bogota">Bogotá</option>
                    <option value="medellin">Medellín</option>
                    <option value="manizales">Manizales</option>
                    <option value="palmira">Palmira</option>
                    <option value="lapaz">La Paz</option>
                    <option value="otro">Otro</option>
                </select>
            </div>

            <div class="form-control">
                <label class="label"><span class="label-text">Facultad del programa curricular</span></label>
                <select class="select select-bordered w-full" name="facultadCurri" required>
                    <option value="" disabled selected>Selecciona</option>
                    <option value="ingenieria">Ingeniería</option>
                    <option value="minas">Minas</option>
                    <option value="ingyarqu">Ingeniería y arquitectura</option>
                    <option value="ingyadmin">Ingeniería y administración</option>
                    <option value="ciencias">Ciencias</option>
                    <option value="otro">Otro</option>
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
=======
        <form class="flex flex-col gap-4" method="POST" action="../../../Controllers/Admin/Programas-curriculares/contr-progra-curric-Editar.php">
    <input type="hidden" name="id" id="editar-id" />

    <div class="form-control">
        <label class="label"><span class="label-text">Nombre del programa curricular</span></label>
        <input type="text" class="input input-bordered w-full" name="programa" id="editar-nombre" required />
    </div>

    <div class="form-control">
        <label class="label"><span class="label-text">Nombre del coordinador curricular</span></label>
        <input type="text" class="input input-bordered w-full" name="coordinador" id="editar-coordinador" required />
    </div>

    <div class="form-control">
        <label class="label"><span class="label-text">Teléfono</span></label>
        <input type="text" class="input input-bordered w-full" name="telefono" id="editar-telefono" required />
    </div>

    <div class="form-control">
        <label class="label"><span class="label-text">Correo</span></label>
        <input type="email" class="input input-bordered w-full" name="correo" id="editar-correo" required />
    </div>

    <div class="flex justify-end gap-2 mt-4">
        <label for="editar-programa" class="btn btn-outline">Cancelar</label>
        <button type="submit" class="btn btn-primary">Guardar cambios</button>
    </div>
</form>
>>>>>>> dd6b952a1023cf2168dd6b9eb12b06a2a1db9988

    </div>
</div>

<!-- Modal para eliminar programa -->
<input type="checkbox" id="eliminar-programa" class="modal-toggle"/>
<div class="modal">
    <div class="modal-box rounded-xl">
        <h3 class="font-bold text-lg mb-4">Eliminar programa</h3>
        <div class="py-4">
            <p>¿Estás seguro que deseas eliminar este programa?</p>
            <p class="text-sm text-error mt-2">Esta acción no se puede deshacer y todos los datos del programa serán eliminados.</p>
        </div>
        <div class="flex justify-end gap-2 mt-4">
            <label for="eliminar-programa" class="btn btn-outline">Cancelar</label>
            <button type="submit" class="btn btn-error">Eliminar programa</button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<!-- En el script al final -->
<script>
    $(document).ready(function () {
        $('.table').DataTable({
            "language": {
                "search": "Buscar:",
                "lengthMenu": "Mostrar _MENU_ registros por página",
                "zeroRecords": "No se encontraron registros",
                "info": "Mostrando página _PAGE_ de _PAGES_",
                "infoEmpty": "No hay registros disponibles",
                "infoFiltered": "(filtrado de _MAX_ registros totales)"
            }
        });
    });
</script>
<script>
function abrirModalEditar(btn) {
    // Rellenar valores en el modal
    document.getElementById('editar-id').value = btn.dataset.id;
    document.getElementById('editar-nombre').value = btn.dataset.nombre;
    document.getElementById('editar-coordinador').value = btn.dataset.coordinador;
    document.getElementById('editar-telefono').value = btn.dataset.telefono;
    document.getElementById('editar-correo').value = btn.dataset.correo;

    // Abrir modal
    document.getElementById('editar-programa').checked = true;
}
</script>



</body>
</html>