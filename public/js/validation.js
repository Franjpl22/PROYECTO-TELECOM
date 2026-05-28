/**
 * Validación de formularios del lado del cliente
 */

document.addEventListener('DOMContentLoaded', function() {
    initFormValidation();
    initLoginForm();
    initRegisterForm();
    initPasswordReset();
});

/**
 * Inicializar validación general de formularios
 */
function initFormValidation() {
    const forms = document.querySelectorAll('form[data-validate]');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
    });
}

/**
 * Validar formulario genérico
 */
function validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('[required]');
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            showError(input, 'Este campo es obligatorio');
            isValid = false;
        } else {
            clearError(input);
        }
        
        // Validaciones específicas por tipo
        if (input.type === 'email' && input.value) {
            if (!isValidEmail(input.value)) {
                showError(input, 'Ingrese un email válido');
                isValid = false;
            }
        }
        
        if (input.type === 'number' && input.value) {
            if (input.min && parseFloat(input.value) < parseFloat(input.min)) {
                showError(input, `El valor mínimo es ${input.min}`);
                isValid = false;
            }
            if (input.max && parseFloat(input.value) > parseFloat(input.max)) {
                showError(input, `El valor máximo es ${input.max}`);
                isValid = false;
            }
        }
        
        if (input.dataset.pattern && input.value) {
            const regex = new RegExp(input.dataset.pattern);
            if (!regex.test(input.value)) {
                showError(input, input.dataset.patternMessage || 'Formato inválido');
                isValid = false;
            }
        }
    });
    
    return isValid;
}

/**
 * Validar email
 */
function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

/**
 * Mostrar error en input
 */
function showError(input, message) {
    clearError(input);
    
    input.classList.add('error');
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.style.color = 'red';
    errorDiv.style.fontSize = '0.85rem';
    errorDiv.style.marginTop = '4px';
    errorDiv.textContent = message;
    
    input.parentNode.insertBefore(errorDiv, input.nextSibling);
}

/**
 * Limpiar error de input
 */
function clearError(input) {
    input.classList.remove('error');
    const existingError = input.parentNode.querySelector('.error-message');
    if (existingError) {
        existingError.remove();
    }
}

/**
 * Inicializar formulario de login
 */
function initLoginForm() {
    const loginForm = document.getElementById('loginForm');
    if (!loginForm) return;
    
    const usuarioInput = loginForm.querySelector('[name="Usuario"]');
    const passwordInput = loginForm.querySelector('[name="Contraseña"]');
    
    // Validación en tiempo real
    if (usuarioInput) {
        usuarioInput.addEventListener('blur', function() {
            if (this.value.trim() && this.value.length < 3) {
                showError(this, 'El usuario debe tener al menos 3 caracteres');
            } else {
                clearError(this);
            }
        });
    }
    
    if (passwordInput) {
        passwordInput.addEventListener('blur', function() {
            if (this.value && this.value.length < 6) {
                showError(this, 'La contraseña debe tener al menos 6 caracteres');
            } else {
                clearError(this);
            }
        });
    }
}

/**
 * Inicializar formulario de registro
 */
function initRegisterForm() {
    const registerForm = document.getElementById('registerForm');
    if (!registerForm) return;
    
    const usernameInput = registerForm.querySelector('[name="new_username"]');
    const passwordInput = registerForm.querySelector('[name="new_password"]');
    const confirmInput = registerForm.querySelector('[name="confirm_password"]');
    const respuestaInput = registerForm.querySelector('[name="respuesta_seguridad"]');
    
    // Validar nombre de usuario
    if (usernameInput) {
        usernameInput.addEventListener('blur', function() {
            const value = this.value.trim();
            if (value && value.length < 3) {
                showError(this, 'El usuario debe tener al menos 3 caracteres');
            } else if (value && !/^[a-zA-Z0-9_]+$/.test(value)) {
                showError(this, 'Solo se permiten letras, números y guiones bajos');
            } else {
                clearError(this);
            }
        });
    }
    
    // Validar contraseña
    if (passwordInput) {
        passwordInput.addEventListener('blur', function() {
            const value = this.value;
            if (value && value.length < 6) {
                showError(this, 'La contraseña debe tener al menos 6 caracteres');
            } else {
                clearError(this);
            }
        });
    }
    
    // Confirmar contraseña
    if (confirmInput && passwordInput) {
        confirmInput.addEventListener('blur', function() {
            if (this.value && this.value !== passwordInput.value) {
                showError(this, 'Las contraseñas no coinciden');
            } else {
                clearError(this);
            }
        });
    }
    
    // Validar respuesta de seguridad
    if (respuestaInput) {
        respuestaInput.addEventListener('blur', function() {
            if (this.value.trim().length < 3) {
                showError(this, 'La respuesta debe tener al menos 3 caracteres');
            } else {
                clearError(this);
            }
        });
    }
}

/**
 * Inicializar recuperación de contraseña
 */
function initPasswordReset() {
    const resetForms = document.querySelectorAll('#respuestaForm, #resetForm');
    
    resetForms.forEach(form => {
        const newPasswordInput = form.querySelector('[name="nueva_contraseña"], [name="new_password"]');
        const confirmInput = form.querySelector('[name="confirm_password"]');
        
        if (newPasswordInput) {
            newPasswordInput.addEventListener('blur', function() {
                const value = this.value;
                if (value && value.length < 6) {
                    showError(this, 'La contraseña debe tener al menos 6 caracteres');
                } else {
                    clearError(this);
                }
            });
        }
        
        if (confirmInput && newPasswordInput) {
            confirmInput.addEventListener('blur', function() {
                if (this.value && this.value !== newPasswordInput.value) {
                    showError(this, 'Las contraseñas no coinciden');
                } else {
                    clearError(this);
                }
            });
        }
    });
}

/**
 * Toggle visibilidad de contraseña
 */
function togglePasswordVisibility(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    
    if (!input || !icon) return;
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

/**
 * Formatear número con separadores de miles
 */
function formatNumber(input) {
    let value = input.value.replace(/[^0-9.]/g, '');
    if (value) {
        const parts = value.split('.');
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        input.value = parts.join('.');
    }
}

/**
 * Validar archivo antes de subir
 */
function validateFileInput(input, maxSizeMB = 5, allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp']) {
    if (!input.files || !input.files[0]) return true;
    
    const file = input.files[0];
    const maxSizeBytes = maxSizeMB * 1024 * 1024;
    
    // Validar tamaño
    if (file.size > maxSizeBytes) {
        showError(input, `El archivo no debe superar los ${maxSizeMB}MB`);
        return false;
    }
    
    // Validar tipo MIME
    if (!allowedTypes.includes(file.type)) {
        showError(input, 'Tipo de archivo no permitido. Solo imágenes JPG, PNG, GIF o WebP');
        return false;
    }
    
    clearError(input);
    return true;
}

/**
 * Mostrar confirmación antes de eliminar
 */
function confirmDelete(message = '¿Está seguro de que desea eliminar este elemento?') {
    return confirm(message);
}
