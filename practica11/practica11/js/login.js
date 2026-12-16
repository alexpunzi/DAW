const camposLogin = [
    {
        id: "login_email",
        // Mismas reglas que el email del registro (se ignoran los espacios de los extremos)
        validar: (valor) => validarEmail(valor.trim())
    },
    {
        id: "login_password",
        validar: (valor) => estaVacio(valor)
            ? "Escribe tu contraseña (no puede estar vacía ni ser solo espacios)." : ""
    }
];

document.addEventListener('DOMContentLoaded', () => {
    const passwordInput = document.getElementById('login_password');
    const toggleIcon = document.getElementById('toggle_password');

    // Comprobamos que existan por si este JS se carga en otras páginas sin login
    if (passwordInput && toggleIcon) {
        const alternarVisibilidad = () => {
            const esPassword = passwordInput.type === 'password';
            passwordInput.type = esPassword ? 'text' : 'password';
            toggleIcon.textContent = esPassword ? 'visibility_off' : 'visibility';
            toggleIcon.setAttribute('aria-label', esPassword ? 'Ocultar contraseña' : 'Mostrar contraseña');
        };

        toggleIcon.addEventListener('click', alternarVisibilidad);
        
        toggleIcon.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                alternarVisibilidad();
            }
        });
    }
});

document.addEventListener("DOMContentLoaded", () => {
    activarValidacion("form_login", camposLogin);
});
