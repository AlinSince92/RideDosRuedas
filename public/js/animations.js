// js/animations.js
// Para animaciones que se disparan al hacer scroll
document.addEventListener('DOMContentLoaded', function() {
    const animateOnScrollElements = document.querySelectorAll('.feature-item'); // Elementos a animar

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Añade la clase de animación cuando el elemento es visible
                entry.target.classList.add('animate__animated', 'animate__fadeInUp');
                // Deja de observar para que no se anime de nuevo
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.2 // Porcentaje del elemento visible para disparar la animación
    });

    animateOnScrollElements.forEach(element => {
        observer.observe(element);
    });
});