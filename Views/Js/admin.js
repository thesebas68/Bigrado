// Funcionalidad común para todas las páginas de administración
document.addEventListener('DOMContentLoaded', function() {
    // Manejo de modales
    const modals = document.querySelectorAll('.modal');
    
    // Abrir modal
    document.querySelectorAll('[data-modal-target]').forEach(button => {
        button.addEventListener('click', () => {
            const modalId = button.getAttribute('data-modal-target');
            const modal = document.getElementById(modalId);
            openModal(modal);
        });
    });
    
    // Cerrar modal
    document.querySelectorAll('.close-modal').forEach(button => {
        button.addEventListener('click', () => {
            const modal = button.closest('.modal');
            closeModal(modal);
        });
    });
    
    // Cerrar al hacer clic fuera del modal
    modals.forEach(modal => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal(modal);
            }
        });
    });
    
    // Funciones para abrir/cerrar modales
    function openModal(modal) {
        if (modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    }
    
    function closeModal(modal) {
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }
    }
    
    // Manejo de tabs
    const tabButtons = document.querySelectorAll('.tab-btn');
    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            const tabContainer = button.closest('.tabs');
            const tabContentId = button.getAttribute('data-tab');
            
            // Actualizar botones de tab
            tabContainer.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            button.classList.add('active');
            
            // Mostrar contenido correspondiente
            if (tabContentId) {
                const tabContent = document.getElementById(tabContentId);
                const tabContents = tabContent.parentElement.children;
                
                for (let content of tabContents) {
                    content.classList.remove('active');
                }
                
                tabContent.classList.add('active');
            }
        });
    });
    
    // Seleccionar/deseleccionar todos los checkboxes
    const selectAllCheckbox = document.getElementById('selectAll');
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.data-table tbody input[type="checkbox"]');
            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAllCheckbox.checked;
            });
        });
    }
    
    // Confirmación para acciones destructivas
    document.querySelectorAll('.btn-icon[title="Eliminar"]').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('¿Estás seguro de que deseas eliminar este elemento?')) {
                // Lógica para eliminar
                const row = this.closest('tr');
                row.style.opacity = '0.5';
                row.style.pointerEvents = 'none';
                
                // Simular eliminación asíncrona
                setTimeout(() => {
                    row.remove();
                    showToast('Elemento eliminado correctamente', 'success');
                }, 500);
            }
        });
    });
    
    // Mostrar toasts de notificación
    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.textContent = message;
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.classList.add('show');
        }, 100);
        
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => {
                toast.remove();
            }, 300);
        }, 3000);
    }
    
    // Validación de formularios
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validación básica
            let isValid = true;
            const inputs = form.querySelectorAll('[required]');
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    input.style.borderColor = '#ef4444';
                    isValid = false;
                } else {
                    input.style.borderColor = '';
                }
            });
            
            if (isValid) {
                // Simular envío exitoso
                showToast('Cambios guardados correctamente', 'success');
                const modal = form.closest('.modal');
                if (modal) {
                    closeModal(modal);
                }
            } else {
                showToast('Por favor complete todos los campos requeridos', 'error');
            }
        });
    });
    
    // Inicializar tooltips
    document.querySelectorAll('[title]').forEach(element => {
        element.addEventListener('mouseenter', function() {
            const tooltip = document.createElement('div');
            tooltip.className = 'tooltip';
            tooltip.textContent = this.getAttribute('title');
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.left = `${rect.left + rect.width / 2 - tooltip.offsetWidth / 2}px`;
            tooltip.style.top = `${rect.top - tooltip.offsetHeight - 5}px`;
            
            this.addEventListener('mouseleave', () => {
                tooltip.remove();
            }, { once: true });
        });
    });
});