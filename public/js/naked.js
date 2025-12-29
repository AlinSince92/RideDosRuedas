//Aqui esta el texto de la historia naked
document.addEventListener('DOMContentLoaded', () => {
    // Selecciona todos los elementos con la clase 'hexagonal'
    const formaImagen = document.querySelectorAll('.rectangulo');

    // Recorre cada elemento para añadir eventos de hover
    formaImagen.forEach(hexagon => {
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


function intercambiar() {
    var tit = document.getElementById("titNaked");
    var text = document.getElementById("textNaked");

    // Alternamos la visibilidad entre ambos
    tit.classList.toggle('visible');
    text.classList.toggle('visible');
}