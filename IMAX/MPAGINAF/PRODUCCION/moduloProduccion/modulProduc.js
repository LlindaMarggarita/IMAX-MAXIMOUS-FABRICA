 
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
    
    // Script para manejar los submenús
        document.querySelectorAll('.has-submenu').forEach(item => {
            const link = item.querySelector('.dropdown-toggle');
            link.addEventListener('click', function(e) {
                e.preventDefault();
                item.classList.toggle('active');
            });
        });
        
        // Simular datos dinámicos
        setInterval(() => {
            const orders = document.querySelector('.card:nth-child(1) .card-value');
            const current = parseInt(orders.textContent.replace(/,/g, ''));
            orders.textContent = (current + Math.floor(Math.random() * 5)).toLocaleString();
            
            const efficiency = document.querySelector('.card:nth-child(3) .card-value');
            const effValue = parseFloat(efficiency.textContent);
            const change = (Math.random() * 0.5) - 0.25;
            const newEff = Math.min(99.9, Math.max(75, effValue + change));
            efficiency.textContent = newEff.toFixed(1) + '%';
        }, 5000);