document.addEventListener('DOMContentLoaded', function () {
    console.log('DOMContentLoaded fired.');
    // Lógica para mostrar/ocultar los textos de ubicación (norte, sur, etc.)
    const textoUbicacionDiv = document.getElementById('textoUbicacion');
    const textosOcultosDiv = document.querySelector('.textos-ocultos');

    document.querySelectorAll('.mapabrujula button[class^="tag"]').forEach(button => {
        button.addEventListener('mouseover', function () {
            const ubicacion = this.className.replace('tag', ''); // 'norte', 'sur', etc.
            const textoId = 'txt' + ubicacion;
            const textoElement = document.getElementById(textoId);
            if (textoElement) {
                textoUbicacionDiv.innerHTML = textoElement.innerHTML;
                textoUbicacionDiv.style.display = 'block';
            }
        });

        button.addEventListener('mouseout', function () {
            textoUbicacionDiv.innerHTML = '';
            textoUbicacionDiv.style.display = 'none';
        });
    });

    // Función para renderizar las rutas
    function renderRutas(rutas) {
        console.log('renderRutas called with:', rutas);
        const contenidoDiv = document.getElementById('contenido');
        if (!contenidoDiv) {
            console.error("Elemento #contenido no encontrado.");
            return;
        }

        let html = '';
        if (rutas && rutas.length > 0) {
            html += '<div class="lista-rutas">';
            rutas.forEach(ruta => {
                const tipoClass = htmlspecialchars(ruta.tipo).toLowerCase().trim();
                const ubicacionClass = htmlspecialchars(ruta.ubicacion).toLowerCase().trim();
                const esFavorita = ruta.es_favorita === 1; // 1 de la BD es true
                const botonTexto = esFavorita ? '❤️ Quitar' : '🤍 Marcar';

                html += `<div class="fila-ruta ${tipoClass} ${ubicacionClass}">`;
                html += `  <div class="info-ruta">`;
                html += `    <h2>${htmlspecialchars(ruta.nombre)}</h2>`;
                html += `    <p><strong>Ubicación:</strong> ${htmlspecialchars(ruta.ubicacion)}</p>`;
                html += `    <p><strong>Distancia:</strong> ${htmlspecialchars(ruta.kilometros_max)} km</p>`;
                html += `    <p><strong>Duración estimada:</strong> ${htmlspecialchars(ruta.horas_max)} h</p>`;
                html += `    <p><strong>Comienzo:</strong> ${htmlspecialchars(ruta.comienzo)}</p>`;
                html += `    <p><strong>Final:</strong> ${htmlspecialchars(ruta.final)}</p>`;
                html += `    <p><strong>Características:</strong> ${htmlspecialchars(ruta.caracteristicas)}</p>`;
                html += `    <p><strong>Detalles:</strong> ${htmlspecialchars(ruta.detalles)}</p>`;
                html += `  </div>`;

                if (ruta.id_wikiloc) {
                    html += `  <div class="mapa-ruta">`;
                    html += `    <iframe frameBorder="0" scrolling="no" src="https://es.wikiloc.com/wikiloc/embedv2.do?id=${htmlspecialchars(ruta.id_wikiloc)}&elevation=off&images=off&maptype=M" width="100%" height="300"></iframe>`;
                    html += `    <div style="color:#777;font-size:11px;line-height:16px;">Powered by <a style="color:#4C8C2B;" target="_blank" href="https://es.wikiloc.com">Wikiloc</a></div>`;
                    html += `  </div>`;
                }

                
                html += `  <button data-ruta-id="${ruta.id}" class="btn-toggle-favorita">${botonTexto}</button>`;

                html += `</div>`; // .fila-ruta
            });
            html += '</div>'; // .lista-rutas
        } else {
            html = '<p>No hay rutas que coincidan con los criterios seleccionados.</p>';
        }
        contenidoDiv.innerHTML = html;
        // Re-adjuntar eventos a los nuevos botones de favorita (si hay)
        attachToggleFavoriteEvents();
    }

    // Función para filtrar rutas (ahora hace una petición AJAX)
    window.filtrarRutas = function (criterio, valor) {
        let url = `rutas_ajax.php?${criterio}=${valor}`;

        // Mantener otros filtros si existen
        const currentUrlParams = new URLSearchParams(window.location.search);
        if (criterio === 'tipo' && currentUrlParams.has('ubicacion')) {
            url += `&ubicacion=${currentUrlParams.get('ubicacion')}`;
        } else if (criterio === 'ubicacion' && currentUrlParams.has('tipo')) {
            url += `&tipo=${currentUrlParams.get('tipo')}`;
        }
        console.log('Fetching URL:', url);

        fetch(url)
            .then(response => {
                console.log('Fetch response received.', response);
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                console.log('Data received from AJAX:', data);
                if (data.success) {
                    renderRutas(data.rutas);
                } else {
                    alert('Error al filtrar rutas: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error al cargar rutas filtradas:', error);
                alert('Hubo un problema al cargar las rutas filtradas.');
            });
    };

    // Función para manejar el "toggle" de ruta favorita via AJAX
    function attachToggleFavoriteEvents() {
        document.querySelectorAll('.btn-toggle-favorita').forEach(button => {
            button.onclick = null; // Eliminar listeners antiguos para evitar duplicados
            button.addEventListener('click', function () {
                const rutaId = this.dataset.rutaId;
                const esFavoritaActual = this.textContent.includes('Quitar');
                const action = esFavoritaActual ? 'remove' : 'add';

                fetch('toggle_favorita_ruta_ajax.php', { // Crearemos este archivo
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `id_ruta=${rutaId}&action=${action}`
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.textContent = esFavoritaActual ? '🤍 Marcar' : '❤️ Quitar';
                            if (data.message) {
                                alert(data.message);
                            }
                        } else {
                            alert('Error: ' + (data.message || 'No se pudo actualizar la ruta favorita.'));
                        }
                    })
                    .catch(error => {
                        console.error("Error al cambiar estado de favorita:", error);
                        alert("Hubo un problema al actualizar la ruta favorita.");
                    });
            });
        });
    }

    // Ejecutar al cargar la página para que los botones de favorita funcionen
    // Esto se ejecuta después de la carga inicial de PHP
    attachToggleFavoriteEvents();


    // Helpers
    function htmlspecialchars(str) {
        if (typeof str !== 'string') return ''; // Asegura que es string
        var map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return str.replace(/[&<>"']/g, function (m) { return map[m]; });
    }

    function nl2br(str) {
        if (typeof str !== 'string') return ''; // Asegura que es string
        return str.replace(/(?:\r\n|\r|\n)/g, '<br>');
    }
});