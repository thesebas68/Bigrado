document.addEventListener("DOMContentLoaded", function () {
    
    // Función mejorada para establecer valores en selects
    function setSelectValue(id, value) {
        const select = document.getElementById(id);
        if (!select || !value) return;
        
        // Buscar la opción que coincida con el valor
        const option = Array.from(select.options).find(opt => opt.value === value);
        if (option) {
            option.selected = true;
        } else {
            console.warn(`Valor '${value}' no encontrado en el select '${id}'`);
        }
    }

    // Manejo del modal de edición
    const botonesEditar = document.querySelectorAll('.btn-editar');
    botonesEditar.forEach(boton => {
        boton.addEventListener('click', function() {
            // Mostrar datos en consola para depuración
            console.log("Datos del usuario:", this.dataset);
            
            // Llenar formulario de edición
            // Campos básicos
            document.getElementById('id_usuario').value = this.dataset.id || '';
            document.getElementById('nombre').value = this.dataset.nombre || '';
            document.getElementById('apellido').value = this.dataset.apellido || '';
            document.getElementById('correo').value = this.dataset.correo || '';
            document.getElementById('numero_id').value = this.dataset.numeroDocumento || '';
            document.getElementById('fecha_nac').value = this.dataset.fechaNac || '';
            document.getElementById('lugar_nac').value = this.dataset.lugarNac || '';
            document.getElementById('nacionalidad').value = this.dataset.nacionalidad || '';
            document.getElementById('direccion').value = this.dataset.direccion || '';
            document.getElementById('ciudad').value = this.dataset.ciudad || '';
            document.getElementById('departamento').value = this.dataset.departamento || '';
            document.getElementById('telefono').value = this.dataset.telefono || '';
            document.getElementById('nombre_emergencia').value = this.dataset.nombreEmergencia || '';
            document.getElementById('parentesco').value = this.dataset.parentesco || '';
            document.getElementById('telefono_emergencia').value = this.dataset.telefonoEmergencia || '';
            
            // Campos de selección
            setSelectValue('rol', this.dataset.rol);
            setSelectValue('tipo_id', this.dataset.tipoDocumento);
            setSelectValue('genero', this.dataset.genero);
            
            // Foto de perfil
            if (this.dataset.foto) {
                document.getElementById('preview').src = this.dataset.foto;
                document.getElementById('foto_actual').value = this.dataset.foto;
            } else {
                document.getElementById('preview').src = '../../Img/character.png';
                document.getElementById('foto_actual').value = '';
            }
        });
    });

    // Previsualización de la imagen
    const fotoInput = document.getElementById('fotoInput');
    const preview = document.getElementById('preview');
    const resetButton = document.getElementById('resetButton');

    if (fotoInput && preview) {
        fotoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    if (resetButton && preview) {
        resetButton.addEventListener('click', function(e) {
            e.preventDefault();
            if (fotoInput) fotoInput.value = '';
            const fotoActual = document.getElementById('foto_actual');
            if (fotoActual && fotoActual.value) {
                preview.src = fotoActual.value;
            } else {
                preview.src = '../../Img/character.png';
            }
        });
    } // <-- Este cierre faltaba para el if (resetButton && preview)

    // Botones de consultar
    const botonesConsultar = document.querySelectorAll('.btn-consultar');
    botonesConsultar.forEach(boton => {
        boton.addEventListener('click', function() {
            // Obtener todos los datos del botón
            const datos = {
                rol: this.getAttribute('data-rol'),
                foto: this.getAttribute('data-foto'),
                nombre: this.getAttribute('data-nombre'),
                apellido: this.getAttribute('data-apellido'),
                tipoIdentificacion: this.getAttribute('data-tipo-identificacion'),
                numeroIdentificacion: this.getAttribute('data-numero-identificacion'),
                fechaNacimiento: this.getAttribute('data-fecha-nacimiento'),
                lugarNacimiento: this.getAttribute('data-lugar-nacimiento'),
                genero: this.getAttribute('data-genero'),
                nacionalidad: this.getAttribute('data-nacionalidad'),
                direccion: this.getAttribute('data-direccion'),
                ciudad: this.getAttribute('data-ciudad'),
                departamento: this.getAttribute('data-departamento'),
                correo: this.getAttribute('data-correo'),
                nombreContacto: this.getAttribute('data-nombre-contacto'),
                parentescoContacto: this.getAttribute('data-parentesco-contacto'),
                telefonoContacto: this.getAttribute('data-telefono-contacto'),
                estado: this.getAttribute('data-estado')
            };

            // Llenar el modal con los datos
            // Foto de perfil
            const fotoPerfil = document.getElementById('foto-perfil');
            if (datos.foto) {
                fotoPerfil.src = datos.foto;
                fotoPerfil.onerror = function() {
                    this.src = '../../Img/character.png';
                };
            }

            // Información básica
            document.getElementById('rol-usuario').value = datos.rol || 'N/A';
            document.getElementById('nombre-usuario').value = datos.nombre || 'N/A';
            document.getElementById('apellido-usuario').value = datos.apellido || 'N/A';
            
            // Documentos
            document.getElementById('tipo-identificacion').value = datos.tipoIdentificacion || 'N/A';
            document.getElementById('numero-identificacion').value = datos.numeroIdentificacion || 'N/A';
            
            // Datos personales
            document.getElementById('fecha-nacimiento').value = datos.fechaNacimiento || '';
            document.getElementById('lugar-nacimiento').value = datos.lugarNacimiento || 'N/A';
            document.getElementById('genero-usuario').value = datos.genero || '';
            document.getElementById('nacionalidad-usuario').value = datos.nacionalidad || 'N/A';
            
            // Contacto
            document.getElementById('direccion-usuario').value = datos.direccion || 'N/A';
            document.getElementById('ciudad-usuario').value = datos.ciudad || 'N/A';
            document.getElementById('departamento-usuario').value = datos.departamento || 'N/A';
            document.getElementById('correo-usuario').value = datos.correo || 'N/A';
            document.getElementById('telefono-usuario').value = datos.telefono || 'N/A';
            
            // Contacto emergencia
            document.getElementById('nombre-emergencia').value = datos.nombreContacto || 'N/A';
            document.getElementById('parentesco-emergencia').value = datos.parentescoContacto || 'N/A';
            document.getElementById('telefono-emergencia').value = datos.telefonoContacto || 'N/A';
            
            // Estado
            const estadoTexto = datos.estado === 'A' ? 'Activo' : 
                              (datos.estado === 'I' ? 'Inactivo' : 'N/A');
            document.getElementById('estado-usuario').value = estadoTexto;
            
            // Opcional: agregar clases CSS según el estado
            const estadoInput = document.getElementById('estado-usuario');
            if (datos.estado === 'A') {
                estadoInput.classList.add('text-success'); // Clase para texto verde
                estadoInput.classList.remove('text-error');
            } else if (datos.estado === 'I') {
                estadoInput.classList.add('text-error'); // Clase para texto rojo
                estadoInput.classList.remove('text-success');
            }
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
// Confirmación para activar/desactivar usuarios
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
                form.action = `../../../Controllers/Admin/Usuarios/contr-usuarios-Desac.php`;
                
                const inputId = document.createElement('input');
                inputId.type = 'hidden';
                inputId.name = 'id';
                inputId.value = id;
                
                const inputAccion = document.createElement('input');
                inputAccion.type = 'hidden';
                inputAccion.name = 'accion';
                inputAccion.value = accion.toLowerCase();
                
                form.appendChild(inputId);
                form.appendChild(inputAccion);
                document.body.appendChild(form);
                form.submit();
            }
        });
    }

    // Confirmación para eliminar usuario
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
                form.action = `../../../Controllers/Admin/Usuarios/contr-usuarios-Elim.php`;
                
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