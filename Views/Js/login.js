document.addEventListener('DOMContentLoaded', function() {
    // Elementos del formulario
    const loginForm = document.getElementById('login-form');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const togglePasswordBtn = document.getElementById('togglePassword');
    const loginButton = document.querySelector('.login-button');
    const emailError = document.getElementById('email-error');
    const passwordError = document.getElementById('password-error');

    // Expresión regular para email
    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

    // Event listeners
    emailInput.addEventListener('input', validateEmail);
    passwordInput.addEventListener('input', validatePassword);
    emailInput.addEventListener('blur', validateEmail);
    passwordInput.addEventListener('blur', validatePassword);
    togglePasswordBtn.addEventListener('click', togglePassword);
    togglePasswordBtn.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') togglePassword();
    });
    loginForm.addEventListener('submit', handleSubmit);

    // Función principal de envío
    async function handleSubmit(e) {
        e.preventDefault();
        
        if (!validateForm()) return;
        
        // Verificar reCAPTCHA
        if (!grecaptcha.getResponse()) {
            showAlert('error', 'Por favor completa el reCAPTCHA');
            return;
        }
        
        showLoading(true);
        
        try {
            const response = await fetch(loginForm.action, {
                method: 'POST',
                body: new FormData(loginForm),
                headers: {
                    'Accept': 'application/json'
                }
            });
            
            if (!response.ok) throw new Error('Error en la respuesta del servidor');
            
            const data = await response.json();
            
            if (data.redirect) {
                window.location.href = data.redirect;
            } else if (data.error) {
                handleServerError(data.error);
            } else {
                throw new Error('Respuesta inesperada del servidor');
            }
        } catch (error) {
            console.error('Error:', error);
            showAlert('error', 'Ocurrió un error al procesar la solicitud');
        } finally {
            showLoading(false);
            grecaptcha.reset();
        }
    }

    // Validación completa del formulario
    function validateForm() {
        const isEmailValid = validateEmail();
        const isPasswordValid = validatePassword();
        return isEmailValid && isPasswordValid;
    }

    // Validación de email
    function validateEmail() {
        const email = emailInput.value.trim();
        
        if (!email) {
            showError(emailError, 'El correo electrónico es obligatorio');
            return false;
        }
        
        if (!emailRegex.test(email)) {
            showError(emailError, 'Ingresa un correo electrónico válido');
            return false;
        }
        
        clearError(emailError);
        return true;
    }

    // Validación de contraseña
    function validatePassword() {
        const password = passwordInput.value;
        
        if (!password) {
            showError(passwordError, 'La contraseña es obligatoria');
            return false;
        }
        
        clearError(passwordError);
        return true;
    }

    // Mostrar/ocultar contraseña
    function togglePassword() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        
        const icon = togglePasswordBtn.querySelector('svg');
        icon.innerHTML = type === 'text' ? 
            `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>` :
            `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>`;
        
        togglePasswordBtn.setAttribute('aria-label', type === 'text' ? 'Ocultar contraseña' : 'Mostrar contraseña');
    }

    // Manejo de errores del servidor
    function handleServerError(error) {
        // Puedes personalizar mensajes según el error recibido
        if (error.toLowerCase().includes('credenciales')) {
            showAlert('error', 'Credenciales incorrectas. Por favor verifica tus datos.');
        } else if (error.toLowerCase().includes('recaptcha')) {
            showAlert('error', 'Error en la verificación reCAPTCHA. Intenta nuevamente.');
        } else {
            showAlert('error', error);
        }
    }

    // Mostrar alerta con SweetAlert2
    function showAlert(icon, title, text = '') {
        Swal.fire({
            icon,
            title,
            text,
            confirmButtonColor: '#3085d6'
        });
    }

    // Mostrar/ocultar estado de carga
    function showLoading(loading) {
        loginButton.disabled = loading;
        loginButton.innerHTML = loading ? 
            '<span class="loading loading-spinner"></span> Procesando...' : 
            'INICIAR SESIÓN';
    }

    // Mostrar mensaje de error
    function showError(element, message) {
        element.textContent = message;
        element.style.display = 'block';
        updateSubmitButton();
    }

    // Limpiar mensaje de error
    function clearError(element) {
        element.textContent = '';
        element.style.display = 'none';
        updateSubmitButton();
    }

    // Actualizar estado del botón de envío
    function updateSubmitButton() {
        const hasErrors = document.querySelectorAll('.error-message[style="display: block;"]').length > 0;
        const hasEmptyFields = !emailInput.value.trim() || !passwordInput.value;
        loginButton.disabled = hasErrors || hasEmptyFields;
    }

    // Validación inicial
    updateSubmitButton();
});
