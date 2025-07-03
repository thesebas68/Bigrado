
// INICIO DE SESION

document.addEventListener('DOMContentLoaded', function() {
    // Elementos del formulario
    const loginForm = document.getElementById('login-form');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const togglePasswordBtn = document.getElementById('togglePassword');
    //const rememberCheckbox = document.getElementById('remember');
    const loginButton = document.querySelector('.login-button');
    const emailError = document.getElementById('email-error');
    const passwordError = document.getElementById('password-error');
    //const formFeedback = document.getElementById('form-feedback');

    // Expresión regular mejorada para email
    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

    // Validación en tiempo real
    emailInput.addEventListener('input', validateEmail);
    passwordInput.addEventListener('input', validatePassword);
    
    // Validación al perder foco
    emailInput.addEventListener('blur', validateEmail);
    passwordInput.addEventListener('blur', validatePassword);

    // Mostrar/ocultar contraseña
    togglePasswordBtn.addEventListener('click', togglePassword);
    togglePasswordBtn.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
            togglePassword();
        }
    });

    // Envío del formulario
    loginForm.addEventListener('submit', handleSubmit);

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

    function validatePassword() {
        const password = passwordInput.value;
        // const requirements = [];
        
        if (!password) {
            showError(passwordError, 'La contraseña es obligatoria');
            return false;
        }
        clearError(passwordError);
        return true;
    }

    function togglePassword() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        
        // Cambiar ícono
        const icon = togglePasswordBtn.querySelector('svg');
        if (type === 'text') {
            icon.innerHTML = `
                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                <line x1="1" y1="1" x2="23" y2="23"></line>
            `;
            togglePasswordBtn.setAttribute('aria-label', 'Ocultar contraseña');
        } else {
            icon.innerHTML = `
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                <circle cx="12" cy="12" r="3"></circle>
            `;
            togglePasswordBtn.setAttribute('aria-label', 'Mostrar contraseña');
        }
    }

    function showError(element, message) {
        element.textContent = message;
        element.style.display = 'block';
        updateSubmitButton();
    }

    function clearError(element) {
        element.textContent = '';
        element.style.display = 'none';
        updateSubmitButton();
    }

    function updateSubmitButton() {
        const errors = document.querySelectorAll('.error-message[style="display: block;"]');
        loginButton.disabled = errors.length > 0 || !emailInput.value.trim() || !passwordInput.value;
    }

    //  Validación inicial
    updateSubmitButton();
});




