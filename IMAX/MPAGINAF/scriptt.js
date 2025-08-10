document.addEventListener('DOMContentLoaded', function() {
    const navLinks = document.querySelectorAll('.nav-center .nav-linksF .nav-linkmax');
    const sections = document.querySelectorAll('section');

    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('data-target');
            const targetSection = document.querySelector(targetId);
            if (targetSection) {
                targetSection.scrollIntoView({ behavior: 'smooth' });
                // Opcional: Activar la clase 'active' en el botón de navegación
                navLinks.forEach(nl => nl.classList.remove('active'));
                this.classList.add('active');
            }
        });
    });

    // Funcionalidad básica del carrusel (necesitarás extender esto)
    const carouselItems = document.querySelectorAll('.hero-carousel .carousel-item');
    let currentIndex = 0;

    function showSlide(index) {
        carouselItems.forEach(item => item.classList.remove('active'));
        carouselItems[index].classList.add('active');
    }

    function nextSlide() {
        currentIndex = (currentIndex + 1) % carouselItems.length;
        showSlide(currentIndex);
    }

    // Cambiar de slide cada 5 segundos (ejemplo)
    setInterval(nextSlide, 5000);
    showSlide(currentIndex); // Mostrar el primer slide al cargar la página
});
 
document.querySelector('.login-btn').addEventListener('click', function(e) {
    e.preventDefault(); // Previene la navegación si es un enlace
    // Aquí tu código para abrir el modal de login
    console.log('Login clicked');
});

document.querySelector('.home-btn').addEventListener('click', function(e) {
    // Comportamiento normal si es un enlace
    console.log('Inicio clicked');
});
  
// script.js modulos fabrica
document.addEventListener('DOMContentLoaded', function() {
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');

    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function(event) {
            event.preventDefault(); // Evita la navegación por defecto del enlace

            const parentItem = this.closest('.nav-item.has-submenu');
            const submenu = parentItem.querySelector('.submenu');

            // Cierra todos los otros submenús abiertos al mismo nivel
            document.querySelectorAll('.nav-item.has-submenu.active').forEach(openItem => {
                if (openItem !== parentItem && openItem.contains(parentItem)) {
                    // Si el elemento abierto es un ancestro del que se está clicando, lo ignoramos para que no se cierre
                    return;
                }
                if (!parentItem.contains(openItem)) { // Cierra solo si no es un ancestro del actual
                    openItem.classList.remove('active');
                    openItem.querySelector('.submenu')?.style.display = 'none';
                    const arrow = openItem.querySelector('.arrow, .arrow-right');
                    if (arrow) {
                        arrow.classList.remove('rotated');
                    }
                }
            });

            // Alterna la clase 'active' y muestra/oculta el submenú
            if (parentItem.classList.contains('active')) {
                parentItem.classList.remove('active');
                if (submenu) submenu.style.display = 'none';
                const arrow = this.querySelector('.arrow, .arrow-right');
                if (arrow) arrow.classList.remove('rotated');
            } else {
                parentItem.classList.add('active');
                if (submenu) submenu.style.display = 'block';
                const arrow = this.querySelector('.arrow, .arrow-right');
                if (arrow) arrow.classList.add('rotated');
            }
        });
    });

    // Cierra los menús cuando se hace clic fuera de ellos
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.main-nav')) {
            document.querySelectorAll('.nav-item.has-submenu.active').forEach(openItem => {
                openItem.classList.remove('active');
                openItem.querySelector('.submenu')?.style.display = 'none';
                const arrow = openItem.querySelector('.arrow, .arrow-right');
                if (arrow) {
                    arrow.classList.remove('rotated');
                }
            });
        }
    });
});


  const toggleBtn = document.querySelector('.hamburger-menu-toggle');
  const menu = document.querySelector('.main-modules-nav');

  toggleBtn.addEventListener('click', () => {
    menu.classList.toggle('active');
    toggleBtn.classList.toggle('open');
  });

