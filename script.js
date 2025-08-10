document.addEventListener('DOMContentLoaded', function() {
    const navLinks = document.querySelectorAll('.nav-center .nav-link');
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

