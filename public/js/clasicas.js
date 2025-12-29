document.addEventListener("DOMContentLoaded", () => {
	const images = document.querySelectorAll(".img-container img");

	const lightbox = document.getElementById("lightbox");
	const lightboxImg = document.querySelector(".lightbox-img");
	const closeBtn = document.querySelector(".close");

	images.forEach(img => {
		// Crear span y añadirlo dentro del contenedor
		const span = document.createElement("span");
		span.classList.add("alt-text");
		span.textContent = img.alt;
		img.parentElement.appendChild(span);

		// Hover
		img.addEventListener("mouseenter", () => {
			span.style.opacity = "1";
		});
		img.addEventListener("mouseleave", () => {
			span.style.opacity = "0";
		});

		// Click para ampliar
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





