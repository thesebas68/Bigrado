document.addEventListener("DOMContentLoaded", function () {
    // Botones de editar
    const botonesEditar = document.querySelectorAll('.btn-editar');
    botonesEditar.forEach(boton => {
        boton.addEventListener('click', function() {
            const id = this.dataset.id;
            const nombre = this.dataset.nombre;
            const apellido = this.dataset.apellido;
            const correo = this.dataset.correo;
            const rol = this.dataset.rol;

            // Llenar formulario de edición
            document.querySelector('#editar-usuario + .modal input[name="id"]').value = id;
            document.querySelector('#editar-usuario + .modal input[name="nombre"]').value = nombre;
            document.querySelector('#editar-usuario + .modal input[name="apellido"]').value = apellido;
            document.querySelector('#editar-usuario + .modal input[name="correo"]').value = correo;
            document.querySelector('#editar-usuario + .modal select[name="rol"]').value = rol;
        });
    });

    // Botones de consultar
    const botonesConsultar = document.querySelectorAll('.btn-consultar');
    botonesConsultar.forEach(boton => {
        boton.addEventListener('click', function() {
            const nombre = this.dataset.nombre;
            const apellido = this.dataset.apellido;
            const correo = this.dataset.correo;
            const rol = this.dataset.rol;
            const estado = this.dataset.estado;

            // Llenar modal de consulta
            document.querySelector('#detalle-usuario + .modal input[name="nombre"]').value = nombre + ' ' + apellido;
            document.querySelector('#detalle-usuario + .modal input[name="correo"]').value = correo;
            document.querySelector('#detalle-usuario + .modal select[name="rol"]').value = rol;
            // Puedes agregar más campos según necesites
        });
    });

    // Confirmación para eliminar
    const formsEliminar = document.querySelectorAll('.form-eliminar');
    formsEliminar.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: '¿Estás seguro?',
                text: "Esta acción no se puede deshacer",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});

function confirmarCambioEstado(button) {
    const id = button.getAttribute('data-id');
    const nombre = button.getAttribute('data-nombre');
    const accion = button.getAttribute('data-estado');
    
    Swal.fire({
        title: `${accion} usuario`,
        text: `¿Estás seguro que deseas ${accion.toLowerCase()} a ${nombre}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: `Sí, ${accion.toLowerCase()}`,
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Enviar formulario
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `../../../Controllers/Admin/Usuarios/desactivar_usuario.php`;
            
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'id';
            input.value = id;
            
            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
        }
    });
}

function confirmarEliminacion(button) {
    const id = button.getAttribute('data-id');
    const nombre = button.getAttribute('data-nombre');
    
    Swal.fire({
        title: 'Eliminar usuario',
        text: `¿Estás seguro que deseas eliminar permanentemente a ${nombre}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        dangerMode: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Enviar formulario
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `../../../Controllers/Admin/Usuarios/eliminar_usuario.php`;
            
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'id';
            input.value = id;
            
            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
        }
    });
}