// REGISTRO DE SESION

document.addEventListener('DOMContentLoaded', function() {

    // Variables globales
    const registerForm = document.getElementById('register-form');
    const nameInput = document.getElementById('name_User');
    const apellidoInput = document.getElementById('apellido_User');
    const emailInput = document.getElementById('email_User');
    const passwordInput = document.getElementById('password_User');
    const confirmPasswordInput = document.getElementById('password_User_confirm');
    const togglePasswordButtons = document.querySelectorAll('.password-toggle');
    // Validacion de correos electronicos
    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

    // Crear mensajes de error dinámicamente
    const fields = [nameInput, apellidoInput, emailInput, passwordInput, confirmPasswordInput];
    fields.forEach(input => {
        const errorDiv = document.createElement('div');
        errorDiv.classList.add('error-message');
        errorDiv.style.color = 'red';
        errorDiv.style.fontSize = '12px';
        errorDiv.style.marginTop = '4px';
        errorDiv.style.display = 'none';
        input.parentNode.appendChild(errorDiv);
    });

    // Mostrar/ocultar contraseñas
    togglePasswordButtons.forEach(btn => {
        btn.addEventListener('click', () => togglePassword(btn));
    });

    // Validación en tiempo real
    emailInput.addEventListener('input', validateEmail);
    passwordInput.addEventListener('input', validatePassword);
    confirmPasswordInput.addEventListener('input', validateConfirmPassword);

    // Envío del formulario
    registerForm.addEventListener('submit', function(e) {
        let valid = 
            validateText(nameInput, 'El nombre es obligatorio') &
            validateText(apellidoInput, 'El apellido es obligatorio') &
            validateEmail() &
            validatePassword() &
            validateConfirmPassword();

        if (!valid) e.preventDefault();
    });

    function validateText(input, message) {
        const value = input.value.trim();
        const error = input.parentNode.querySelector('.error-message');
        if (!value) {
            showError(error, message);
            return false;
        }
        clearError(error);
        return true;
    }

    function validateEmail() {
        const email = emailInput.value.trim();
        const error = emailInput.parentNode.querySelector('.error-message');
        if (!email) {
            showError(error, 'El correo electrónico es obligatorio');
            return false;
        }
        if (!emailRegex.test(email)) {
            showError(error, 'Ingresa un correo electrónico válido');
            return false;
        }
        clearError(error);
        return true;
    }

    function validatePassword() {
        const password = passwordInput.value;
        const error = passwordInput.parentNode.querySelector('.error-message');

        const minLength = 8;
        const hasUppercase = /[A-Z]/.test(password);
        const hasLowercase = /[a-z]/.test(password);
        const hasDigit = /\d/.test(password);
        const hasSpecialChar = /[!@#$%^&*(),.?":{}|<>]/.test(password);

        if (!password) {
            showError(error, 'La contraseña es obligatoria');
            return false;
        }
        if (password.length < minLength) {
            showError(error, `Debe tener al menos ${minLength} caracteres`);
            return false;
        }
        if (!hasUppercase) {
            showError(error, 'Debe contener al menos una letra mayúscula');
            return false;
        }
        if (!hasLowercase) {
            showError(error, 'Debe contener al menos una letra minúscula');
            return false;
        }
        if (!hasDigit) {
            showError(error, 'Debe contener al menos un número');
            return false;
        }
        if (!hasSpecialChar) {
            showError(error, 'Debe contener al menos un carácter especial');
            return false;
        }

        clearError(error);
        return true;
    }

    function validateConfirmPassword() {
        const password = passwordInput.value;
        const confirm = confirmPasswordInput.value;
        const error = confirmPasswordInput.parentNode.querySelector('.error-message');
        if (!confirm) {
            showError(error, 'Debe confirmar la contraseña');
            return false;
        }
        if (password !== confirm) {
            showError(error, 'Las contraseñas no coinciden');
            return false;
        }
        clearError(error);
        return true;
    }

    function togglePassword(button) {
    // Buscar el input de contraseña relativo al botón
    const input = button.closest('.input-group')?.querySelector('input[type="password"], input[type="text"]');
    
    if (!input) {
        console.error('No se encontró el input de contraseña');
        return;
    }

    // Cambiar el tipo de input
    const type = input.type === 'password' ? 'text' : 'password';
    input.type = type;

    // Cambiar el icono (asegúrate de que estos paths coincidan con tus SVG)
    const icon = button.querySelector('svg');
    if (icon) {
        if (type === 'text') {
            // Icono de ojo tachado (contraseña visible)
            icon.innerHTML = `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>`;
        } else {
            // Icono de ojo (contraseña oculta)
            icon.innerHTML = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>`;
        }
    }
}

    function showError(element, message) {
        element.textContent = message;
        element.style.display = 'block';
    }

    function clearError(element) {
        element.textContent = '';
        element.style.display = 'none';
    }
});




