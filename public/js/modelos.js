function cargarMotos(motos, contenedorId = "lista-motos", textoBusqueda = "") {
    const contenedor = document.getElementById(contenedorId);
    const texto = textoBusqueda.toLowerCase();
    contenedor.innerHTML = "";

    if (!Array.isArray(motos)) {
        console.error("Error: 'motos' debe ser un array.");
        return;
    }

    motos.forEach(moto => {
        const nombre = (moto.Marca + " " + moto.Modelo).toLowerCase();
        if (!nombre.includes(texto)) return;

        const div = document.createElement("div");
        div.className = "moto-box";

        const info = document.createElement("div");
        info.className = "info";
        info.innerHTML = `
            <h2>${moto.Marca} ${moto.Modelo}</h2>
            <p>Año: ${moto.Año}</p>
            <p>Cilindrada: ${moto.Cilindrada}cc</p>
            <p>Potencia: ${moto.CV} CV / ${moto.NM} Nm</p>
            <p>Peso: ${moto.Peso} kg</p>
        `;

        const imagenes = document.createElement("div");
        imagenes.className = "imagenes";
        const base = (moto.Marca + moto.Modelo).replace(/\s+/g, '');
        for (let i = 1; i <= 6; i++) {
            const img = document.createElement("img");
            img.src = `images/bbdd/${base}${i}.webp`;
            img.alt = base + i;
            img.loading = "lazy"; // Carga diferida
            img.onerror = () => { // Manejo de error de carga de imagen
                img.src = "images/placeholder.webp"; // Imagen de reemplazo
                console.warn(`No se pudo cargar la imagen: ${img.src}`);
            };
            img.onclick = () => abrirModal(base, i);
            imagenes.appendChild(img);
        }

        // BOTÓN DE LIKE
        let botonLike = document.createElement("button");
        botonLike.className = "boton-like";
        botonLike.innerText = moto.es_favorita ? "❤️ Quitar" : "🤍 Marcar";

        // CONTADOR DE LIKES
        let contadorLikes = document.createElement("span");
        contadorLikes.className = "contador-likes";
        contadorLikes.innerText = ` ${moto.total_likes} likes`;

        // Acción al hacer clic
        botonLike.onclick = function () {
            fetch('toggle_like_moto.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'id_moto=' + moto.id
            })
                .then(res => res.text())
                .then(data => {
                    if (data === 'like') {
                        botonLike.innerText = "❤️ Quitar";
                        moto.total_likes++;
                    } else if (data === 'unlike') {
                        botonLike.innerText = "🤍 Marcar";
                        moto.total_likes--;
                    }
                    contadorLikes.innerText = ` ${moto.total_likes} likes`;
                });
        };

        // AGREGAR BOTÓN Y CONTADOR
        let contenedorLike = document.createElement("div");
        contenedorLike.className = "like-wrapper";
        contenedorLike.appendChild(botonLike);
        contenedorLike.appendChild(contadorLikes);
        contenedorMoto.appendChild(contenedorLike);


        const btnComentario = document.createElement("button");
        btnComentario.textContent = "💬";
        btnComentario.onclick = () => alert("Comentarios pronto disponibles.");

        botones.appendChild(btnLike);
        botones.appendChild(btnComentario);

        div.appendChild(info);
        div.appendChild(imagenes);
        div.appendChild(botones);
        contenedor.appendChild(div);
    });
}


function abrirModal(base, inicio = 1) {
    const modal = document.getElementById("modal");
    const imagenes = document.getElementById("modal-imagenes");
    imagenes.innerHTML = "";
    for (let i = 1; i <= 6; i++) {
        const img = document.createElement("img");
        img.src = `images/bbdd/${base}${i}.webp`;
        img.className = "modal-img";
        img.onerror = () => {
            img.src = "images/placeholder.webp";
            console.warn(`No se pudo cargar la imagen: ${img.src}`);
        };
        imagenes.appendChild(img);
    }
    document.getElementById("modal-descripcion").textContent = "Descripción de la motocicleta.";
    modal.style.display = "flex";
}

function cerrarModal() {
    document.getElementById("modal").style.display = "none";
}

window.onload = () => {

    const motosEjemplo = [
        { id: 1, Marca: "Yamaha", Modelo: "T-Max", Año: 2022, Cilindrada: 560, CV: 48, NM: 55, Peso: 220, es_favorita: true },
        { id: 2, Marca: "Honda", Modelo: "PCX 125", Año: 2023, Cilindrada: 125, CV: 12, NM: 12, Peso: 130, es_favorita: false },
    
    ];
    cargarMotos(motosEjemplo, "lista-motos", document.getElementById("busqueda").value);
};