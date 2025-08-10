const btnSingIn = document.getElementById("sing-in"); 
const btnSingUp = document.getElementById("sing-up"); 
const formRegister = document.querySelector(".register");
const formLogin = document.querySelector(".login");

btnSingIn.addEventListener("click", e => {
    formRegister.classList.add("hide"); 
    formLogin.classList.remove("hide");
})

btnSingUp.addEventListener("click", e => {
    formLogin.classList.add("hide"); 
    formRegister.classList.remove("hide"); 
});

//registro de cliente notificaciones campos vacios
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    if (!form) return;

    form.addEventListener('submit', function(e) {
        let valido = true;

        // Limpia mensajes anteriores
        document.querySelectorAll('.error-msg').forEach(el => el.remove());

        // Validar nombre
        const nombre = form.nombresCompletos;
        if (!nombre.value.trim()) {
            mostrarError(nombre, 'Campo obligatorio');
            valido = false;
        } else if (!/^[a-zA-ZÁÉÍÓÚáéíóúÑñ\s]+$/.test(nombre.value.trim())) {
            mostrarError(nombre, 'Solo letras y espacios');
            valido = false;
        } else if (nombre.value.trim().length < 5) {
            mostrarError(nombre, 'Mínimo 5 caracteres');
            valido = false;
        }

        // Validar email
        const email = form.email;
        if (!email.value.trim()) {
            mostrarError(email, 'Campo obligatorio');
            valido = false;
        } else if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email.value.trim())) {
            mostrarError(email, 'Correo inválido');
            valido = false;
        }

        // Validar celular
        const celular = form.celular;
        if (!celular.value.trim()) {
            mostrarError(celular, 'Campo obligatorio');
            valido = false;
        }

        // Validar contraseña
        const contrasena = form.contrasena;
        if (!contrasena.value.trim()) {
            mostrarError(contrasena, 'Campo obligatorio');
            valido = false;
        }

        if (!valido) e.preventDefault();
    });

    function mostrarError(input, mensaje) {
        const error = document.createElement('div');
        error.className = 'error-msg';
        error.style.color = 'red';
        error.style.fontSize = '12px';
        error.textContent = mensaje;
        input.parentNode.appendChild(error);
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('contrasena');

    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function () {
            // Cambia el tipo de input
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;
            // Cambia el ícono
            this.classList.toggle('bx-show');
            this.classList.toggle('bx-hide');
        });
    }
});

