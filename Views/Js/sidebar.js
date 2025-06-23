// src/js/sidebar.js
document.addEventListener('DOMContentLoaded', function() {
    // Elementos del DOM
    const sidebar = document.getElementById('sidebar');
    const sidebarBtn = document.getElementById('sidebar-btn');
    const menuBtn = document.getElementById('menu-btn');
    const darkModeBtn = document.getElementById('dark-mode-btn');
    const dropdownItems = document.querySelectorAll('.menu-item-dropdown');
    const body = document.body;

    // Toggle sidebar en móviles
    sidebarBtn?.addEventListener('click', () => {
        body.classList.toggle('sidebar-hidden');
        const icons = sidebarBtn.querySelectorAll('i');
        icons[0].classList.toggle('hidden');
        icons[1].classList.toggle('hidden');
    });

    // Minimizar sidebar en desktop
    menuBtn?.addEventListener('click', () => {
        sidebar.classList.toggle('minimize');
    });

    // Dark mode toggle
    darkModeBtn?.addEventListener('click', () => {
        body.classList.toggle('dark-mode');
        localStorage.setItem('darkMode', body.classList.contains('dark-mode'));
    });

    // Inicializar dark mode según preferencia guardada
    if (localStorage.getItem('darkMode') === 'true') {
        body.classList.add('dark-mode');
    }

    // Manejar dropdowns del menú
    dropdownItems.forEach(item => {
        const link = item.querySelector('.menu-link');
        link.addEventListener('click', (e) => {
            if (window.innerWidth > 700) { // Solo en desktop
                e.preventDefault();
                item.classList.toggle('sub-menu-toggle');
                
                const subMenu = item.querySelector('.sub-menu');
                if (item.classList.contains('sub-menu-toggle')) {
                    subMenu.style.height = subMenu.scrollHeight + 'px';
                } else {
                    subMenu.style.height = '0';
                }
            }
        });
    });

    // Cerrar menús al hacer clic fuera en móvil
    document.addEventListener('click', (e) => {
        if (window.innerWidth <= 700 && !sidebar.contains(e.target) && !sidebarBtn.contains(e.target)) {
            body.classList.remove('sidebar-hidden');
            sidebarBtn.querySelectorAll('i')[0].classList.remove('hidden');
            sidebarBtn.querySelectorAll('i')[1].classList.add('hidden');
        }
    });

    // Ajustar altura de submenús al redimensionar
    window.addEventListener('resize', () => {
        if (window.innerWidth > 700) {
            dropdownItems.forEach(item => {
                if (item.classList.contains('sub-menu-toggle')) {
                    const subMenu = item.querySelector('.sub-menu');
                    subMenu.style.height = subMenu.scrollHeight + 'px';
                }
            });
        } else {
            dropdownItems.forEach(item => {
                const subMenu = item.querySelector('.sub-menu');
                subMenu.style.height = '';
            });
        }
    });
});