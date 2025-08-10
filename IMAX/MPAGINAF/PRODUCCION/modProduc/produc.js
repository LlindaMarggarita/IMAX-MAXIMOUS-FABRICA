document.addEventListener('DOMContentLoaded', () => {
    const hamburgerToggle = document.querySelector('.hamburger-menu-toggle');
    const mainNav = document.querySelector('.main-modules-nav');

    if (hamburgerToggle && mainNav) {
        hamburgerToggle.addEventListener('click', () => {
            mainNav.classList.toggle('active'); // Muestra/oculta la navegación
            hamburgerToggle.classList.toggle('open'); // Cambia el icono de hamburguesa
        });

        // Opcional: Cerrar el menú si se hace clic fuera de él
        document.addEventListener('click', (event) => {
            if (!mainNav.contains(event.target) && !hamburgerToggle.contains(event.target) && mainNav.classList.contains('active')) {
                mainNav.classList.remove('active');
                hamburgerToggle.classList.remove('open');
            }
        });
    }
});

 // JS específico para este módulo si es necesario
    document.addEventListener('DOMContentLoaded', () => {
        // console.log('Módulo de Producción cargado.');
    });