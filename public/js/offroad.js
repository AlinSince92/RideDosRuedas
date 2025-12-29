//CARGAR ALT al hacer HOVER sobre IMG  
document.addEventListener('DOMContentLoaded', () => {
    // Selecciona todos los elementos con la clase 'hexagonal'
    const hexagonoImagen = document.querySelectorAll('.hexagonal');

    // Recorre cada elemento para añadir eventos de hover
    hexagonoImagen.forEach(hexagon => {
        const imagenMoto = hexagon.querySelector('img');
        const nombreMoto = hexagon.querySelector('.alt-text');

        // Mostrar el "alt" al hacer hover sobre la imagenMoto
        imagenMoto.addEventListener('mouseover', () => {
            nombreMoto.textContent = imagenMoto
                .alt; // Toma el contenido del atributo 'alt'
            nombreMoto.style.opacity = 1; // Muestra el texto
        });

        // Ocultar el "alt" al salir del hover
        imagenMoto.addEventListener('mouseout', () => {
            nombreMoto.style.opacity = 0; // Oculta el texto
        });
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = lightbox.querySelector('.lightbox-img');
    const closeBtn = lightbox.querySelector('.close');

    document.querySelectorAll('.fotos img').forEach(img => {
        img.addEventListener('click', () => {
            lightboxImg.src = img.src;
            lightbox.style.display = 'flex';
        });
    });

    closeBtn.addEventListener('click', () => {
        lightbox.style.display = 'none';
    });

    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) {
            lightbox.style.display = 'none';
        }
    });
});
