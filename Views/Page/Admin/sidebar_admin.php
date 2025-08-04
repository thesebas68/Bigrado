<?php $pagina = basename($_SERVER['PHP_SELF']); ?>

<div class="drawer-side z-40">
    <label for="drawer-toggle" class="drawer-overlay"></label>
    <aside class="w-64 min-h-full bg-base-100 text-base-content">
        <div class="h-16 flex items-center justify-center border-b border-base-300 sticky top-0 z-50">
            <div class="flex-1 flex items-center gap-4 px-4">
                <a href="inicio.php" class="w-fit">
                    <img src="../../Img/lOGO-BIGRADO_AZUL.png" alt="logo" class="w-9 h-9" />
                </a>
                <a href="inicio.php"><span class="text-lg font-bold">BIGRADO</span></a>
            </div>
        </div>
        
        <div class="h-full border-r border-base-300">
            <ul class="w-full menu p-4 space-y-2">
                <li>
                    <a href="inicio.php" class="<?= $pagina == 'inicio.php' ? 'bg-base-300' : '' ?>">
                        <i class="fi fi-rr-house-blank"></i>
                        Inicio
                    </a>
                </li>
                <li>
                    <a href="usuarios.php" class="<?= $pagina == 'usuarios.php' ? 'bg-base-300' : '' ?>">
                        <i class="fi fi-rr-users"></i>
                        Usuarios
                    </a>
                </li>
                <li>
                    <a href="programas-curriculares.php" class="<?= $pagina == 'programas-curriculares.php' ? 'bg-base-300' : '' ?>">
                        <i class="fi fi-rr-table-list"></i>
                        Programas curriculares
                    </a>
                </li>
                <li>
                    <a href="convenios.php" class="<?= $pagina == 'convenios.php' ? 'bg-base-300' : '' ?>">
                        <i class="fi fi-rr-school"></i>
                        Convenios
                    </a>
                </li>
                <li>
                    <a href="convocatorias.php" class="<?= $pagina == 'convocatorias.php' ? 'bg-base-300' : '' ?>">
                        <i class="fi fi-rr-calendar"></i>
                        Convocatorias
                    </a>
                </li>
                <li>
                    <a href="postulaciones.php" class="<?= $pagina == 'postulaciones.php' ? 'bg-base-300' : '' ?>">
                        <i class="fi fi-rr-blog-pencil"></i>                 
                        Postulaciones
                    </a>
                </li>
                <li>
                    <a href="seguimientos.php" class="<?= $pagina == 'seguimientos.php' ? 'bg-base-300' : '' ?>">
                        <i class="fi fi-rr-list-timeline"></i>
                        Seguimientos
                    </a>
                </li>
                <li>
                    <a href="reportes.php" class="<?= $pagina == 'reportes.php' ? 'bg-base-300' : '' ?>">
                        <i class="fi fi-rr-document"></i>
                        Reportes
                    </a>
                </li>
            </ul>

            <div>
                <a href="ajustes.php" class="flex items-center gap-3 absolute bottom-0 w-full p-4 border-t border-base-300 hover:bg-base-300 transition-all <?= $pagina == 'ajustes.php' ? 'bg-base-300' : '' ?>">
                    <div class="avatar">
                        <div class="w-10 rounded-full">
                            <img src="https://img.daisyui.com/images/stock/photo-1534528741775-53994a69daeb.webp" alt="Usuario" />
                        </div>
                    </div>
                    <div>
                        <p class="font-medium">Usuario</p>
                        <p class="text-xs opacity-70">Administrador</p>
                    </div>
                </a>
            </div>
        </div>
    </aside>
</div>