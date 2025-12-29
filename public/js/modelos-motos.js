let paginaActual = 1;
function cargarMotos(pagina) {
    let busqueda = document.getElementById("busqueda").value;
    let url = `api.php?pagina=${pagina}&busqueda=${encodeURIComponent(busqueda)}`;

    fetch(url)
        .then(response => response.text())  // Primero lo convertimos a texto
        .then(data => {
            console.log("Respuesta del servidor:", data); // Ver qué devuelve la API
            return JSON.parse(data); // Convertirlo a JSON manualmente
        })
        .then(data => {
            let lista = document.getElementById("lista-motos");
            let paginacion = document.getElementById("paginacion");

            lista.innerHTML = ""; // Limpiar lista

            //AÑADIDO EL 30-03-25: Funcion para que aparezcan cajas con informacion por cada registro.
            data.motos.forEach(moto => {
                let contenedorMoto = document.createElement("div");
                contenedorMoto.className = "caja-moto";

                //APARTADO DEL TEXTO
                let seccionTexto = document.createElement("div");
                seccionTexto.className = "seccion-texto";
                seccionTexto.innerHTML = `<strong>${moto.Marca} ${moto.Modelo}</strong> (${moto.Año}) - ${moto.CC}cc - ${moto.CV} CV`;

                //APARTADO DE LAS IMAGENES
                let seccionImagenes = document.createElement("div");
                seccionImagenes.className = "seccion-imagenes";

                //VARIABLE CON LA CONCATENACION DEL NOMBRE SIN ESPACIOS
                let baseImgName = `${moto.Marca}${moto.Modelo}`.replace(/\s/g, '');

                //SELECCION DE LA IMAGENES POR LA RUTA Y EL NOMBRE
                for (let i = 1; i <= 6; i++) {
                    let img = document.createElement("img");
                    img.src = `images/bbdd/${baseImgName}${i}.webp`;
                    img.alt = `Imagen ${i} de ${moto.Marca} ${moto.Modelo}`;
                    seccionImagenes.appendChild(img);
                }
                //AGREGAR SECCIONES AL CONTENEDOR PRINCIPAL
                contenedorMoto.appendChild(seccionTexto);
                contenedorMoto.appendChild(seccionImagenes);

                lista.appendChild(contenedorMoto);

                // BOTÓN DE LIKE
                let botonLike = document.createElement("button");
                botonLike.className = "boton-like";
                botonLike.innerText = moto.es_favorita ? "❤️ Quitar" : "🤍 Marcar";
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
                            } else if (data === 'unlike') {
                                botonLike.innerText = "🤍 Marcar";
                            }
                        });
                };

                // AGREGAR EL BOTÓN AL CONTENEDOR
                contenedorMoto.appendChild(botonLike);

            });
            //*******30-03-25***************

            // Crear botones de paginación
            paginacion.innerHTML = "";
            if (pagina > 1) {
                let btnAnterior = document.createElement("button");
                btnAnterior.innerText = "Anterior";
                btnAnterior.onclick = () => cargarMotos(pagina - 1);
                paginacion.appendChild(btnAnterior);
            }

            for (let i = 1; i <= data.total_paginas; i++) {
                let btnPagina = document.createElement("button");
                btnPagina.innerText = i;
                btnPagina.onclick = () => cargarMotos(i);
                if (i === pagina) {
                    btnPagina.style.fontWeight = "bold";
                }
                paginacion.appendChild(btnPagina);
            }

            if (pagina < data.total_paginas) {
                let btnSiguiente = document.createElement("button");
                btnSiguiente.innerText = "Siguiente";
                btnSiguiente.onclick = () => cargarMotos(pagina + 1);
                paginacion.appendChild(btnSiguiente);
            }
        })
        .catch(error => console.error("Error:", error));
}

cargarMotos(paginaActual);


