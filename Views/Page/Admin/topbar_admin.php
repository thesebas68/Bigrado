<header role="banner" aria-label="Encabezado principal" class="w-full sticky top-0 z-50">
        <div class="navbar bg-base-100 border-b border-base-300 px-4">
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
        <div class="flex-1 flex items-center gap-4 px-4">
            <div class="lg:hidden flex items-center gap-4">
                <a href="inicio.php" class="w-fit">
                    <img src="../../Img/lOGO-BIGRADO_AZUL.png" alt="logo" class="w-9 h-9" />
                </a>
                <span class="text-lg font-bold">BIGRADO</span><br />     
            </div>       
        </div>

        <!-- Buscador y avatar -->
        <div class="flex gap-2 items-center">
            <div class="dropdown dropdown-end">
            <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar">
                <div class="w-10 rounded-full">
                <img alt="Avatar del usuario" src="https://img.daisyui.com/images/stock/photo-1534528741775-53994a69daeb.webp" />
                </div>    
            </div>
            <ul tabindex="0" class="menu menu-sm dropdown-content bg-base-100 rounded-box z-10 mt-3 w-40 p-2 shadow">
                <div class="mb-3">
                    <span class="badge bg-indigo-100 text-indigo-700">Administrador</span>
                </div>
                <div>
                    <li><a href="ajustes.php" class="justify-between">Ajustes</a></li>
                    <li><a href="../../../Controllers/cerrar_sesion.php"
                    onclick="return confirm('¿Seguro que desea cerrar sesión?')">Cerrar Sesión</a></li>
                </div>
            </ul>
            </div>
        </div>
        </div>
    </header>