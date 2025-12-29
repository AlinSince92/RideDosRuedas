document.addEventListener("DOMContentLoaded", () => {
    const images = document.querySelectorAll(".fotos img");

    const lightbox = document.getElementById("lightbox");
    const lightboxImg = document.querySelector(".lightbox-img");
    const closeBtn = document.querySelector(".close");

    images.forEach(img => {
        // Crear contenedor individual para imagen y span
        const wrapper = document.createElement("div");
        wrapper.style.position = "relative";
        wrapper.style.width = "100%";
        wrapper.style.height = "100%";

        // Insertar el contenedor antes de la imagen
        img.parentElement.insertBefore(wrapper, img);
        wrapper.appendChild(img); // Mover la imagen dentro del contenedor

        // Crear span con alt-text
        const span = document.createElement("span");
        span.classList.add("alt-text");
        span.textContent = img.alt;
        wrapper.appendChild(span); // Añadir el span dentro del wrapper

        // Hover
        img.addEventListener("mouseenter", () => {
            span.style.opacity = "1";
        });
        img.addEventListener("mouseleave", () => {
            span.style.opacity = "0";
        });

        // Click para abrir en grande
        img.addEventListener("click", () => {
            lightbox.style.display = "flex";
            lightboxImg.src = img.src;
            lightboxImg.alt = img.alt;
        });
    });

    // Cerrar lightbox
    closeBtn.addEventListener("click", () => {
        lightbox.style.display = "none";
        lightboxImg.src = "";
    });

    lightbox.addEventListener("click", e => {
        if (e.target === lightbox) {
            lightbox.style.display = "none";
            lightboxImg.src = "";
        }
    });
});
