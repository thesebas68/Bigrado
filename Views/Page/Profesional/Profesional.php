<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
  <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-regular-rounded/css/uicons-regular-rounded.css" />
  <link rel="stylesheet" href="estudiante.css" />
  <title>Document</title>
</head>
<body>

<div class="drawer lg:drawer-open">
  <input id="drawer-toggle" type="checkbox" class="drawer-toggle" />
  
  <!-- CONTENIDO PRINCIPAL -->
  <div class="drawer-content flex flex-col bg-base-200 min-h-screen">

    <!-- HEADER -->
    <header role="banner" aria-label="Encabezado principal" class="w-full">
      <div class="navbar bg-base-100 shadow-sm">
        <!-- Botón hamburguesa solo en móviles -->
        <div class="lg:hidden">
          <label for="drawer-toggle" class="btn btn-square btn-ghost">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
              viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </label>
        </div>

        <!-- Logo y título -->
        <div class="flex-1 flex items-center gap-4">
          <a href="estudiante.html" class="w-fit">
            <img src="../../Img/lOGO-BIGRADO_AZUL.png" alt="logo" class="w-12 h-12 rounded-full" />
          </a>
          <p>
            <span class="text-lg font-bold">Sistema de Gestión Académica</span><br />
            <span class="text-sm">BIGRADO</span>
          </p>
        </div>

        <!-- Buscador y avatar -->
        <div class="flex gap-2 items-center">
          <div class="dropdown dropdown-end">
            <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar">
              <div class="w-10 rounded-full">
                <img alt="Avatar del usuario" src="https://img.daisyui.com/images/stock/photo-1534528741775-53994a69daeb.webp" />
              </div>
            </div>
            <ul tabindex="0" class="menu menu-sm dropdown-content bg-base-100 rounded-box z-10 mt-3 w-52 p-2 shadow">
              <li><a class="justify-between">Perfil <span class="badge">Nuevo</span></a></li>
              <li><a>Configuración</a></li>
              <li><a>Cerrar Sesión</a></li>
            </ul>
          </div>
        </div>
      </div>
    </header>

    <!-- CONTENIDO -->
    <main class="flex-1 flex justify-center items-start p-4">
      <div class="card w-full max-w-5xl bg-base-100 shadow-sm">
        <div class="card-body">
          <h2 class="card-title mb-4">Mi información</h2>
          <p>Aquí puedes mostrar la información del usuario o cualquier otro contenido principal.</p>
          <div class="justify-end card-actions">
            <button class="btn btn-primary">Guardar</button>
          </div>
        </div>
      </div>
    </main>
  </div>

  <!-- SIDEBAR -->
   <?php include ("../Components/sidebar.php") ?>
  <!-- <div class="drawer-side z-40">
      <label for="drawer-toggle" class="drawer-overlay"></label>
      <aside class="w-64 min-h-full bg-base-100 text-base-content border-r border-base-300">
        <div class="h-16 flex items-center justify-center border-b border-base-300">
          <h2 class="text-xl font-bold">Menú de Navegación</h2>
        </div>
        
        <ul class="menu p-4 space-y-2">
          <li>
            <a href="Profesional.html" class="active">
              <i class="fi fi-rr-home text-lg"></i>
              Inicio
              <span class="badge badge-sm badge-primary">Actual</span>
            </a>
          </li>
          <li>
            <a href="Profesional2.html">
              <i class="fi fi-rr-calendar text-lg"></i>
              Programas curriculares
            </a>
          </li>
          <li>
            <a href="estudiante3.html">
              <i class="fi fi-rr-edit text-lg"></i>
              Convenios
            </a>
          </li>
          <li>
            <a href="estudiante4.html">
              <i class="fi fi-rr-calendar-clock text-lg"></i>
              Convocatorias
            </a>
          </li>
          <li>
            <a href="estudiante5.html">
              <i class="fi fi-rr-badge-check text-lg"></i>
              Inscripciones
            </a>
          </li>
          <li>
            <a href="estudiante5.html">
              <i class="fi fi-rr-badge-check text-lg"></i>
              Seguimiento
            </a>
          </li>
          <li>
            <a href="estudiante5.html">
              <i class="fi fi-rr-badge-check text-lg"></i>
              Reportes
            </a>
          </li>
          <li>
            <a href="estudiante5.html">
              <i class="fi fi-rr-badge-check text-lg"></i>
              Ajustes
            </a>
          </li>
        </ul>
        
        <div class="absolute bottom-0 w-full p-4 border-t border-base-300">
          <div class="flex items-center gap-3">
            <div class="avatar">
              <div class="w-10 rounded-full">
                <img src="https://img.daisyui.com/images/stock/photo-1534528741775-53994a69daeb.webp" alt="Usuario" />
              </div>
            </div>
            <div>
              <p class="font-medium">Juan Pérez</p>
              <p class="text-xs opacity-70">Estudiante</p>
            </div>
          </div>
        </div>
      </aside>
  </div> -->

  
</div>

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</body>
</html>
