document.addEventListener('DOMContentLoaded', function () {
    const btnMisMotos = document.getElementById('btn-mis-motos');
    const btnMisRutas = document.getElementById('btn-mis-rutas');
    const contenidoFavoritosDiv = document.getElementById('contenido-favoritos');

    // Función para cargar contenido vía AJAX
    function cargarContenidoFavoritos(url) {
        contenidoFavoritosDiv.innerHTML = '<p>Cargando...</p>';

        fetch(url)
            .then(response => response.json()) // Ambas respuestas (motos y rutas) deben ser JSON
            .then(data => {
                if (data.success) {
                    let html = '';
                    // Lógica para mostrar MOTOS
                    if (data.motos && data.motos.length > 0) {
                        data.motos.forEach(moto => {
                            html += `
                            <div class="moto-item">
                                <h3>${moto.marca} ${moto.modelo} (${moto.año})</h3>
                                <p><strong>Categoría:</strong> ${moto.categoria}</p>
                                <p><strong>Cilindrada:</strong> ${moto.cilindrada} cc</p>
                                <p><strong>Potencia:</strong> ${moto.cv} CV / ${moto.nm} Nm</p>
                                <p><strong>Peso:</strong> ${moto.peso} kg</p>
                                <button class="toggle-favorita-moto"
                                    data-moto-id="${moto.id_moto}"
                                    data-es-favorita="true"> ❤️ Quitar
                                </button>
                            </div>
                        `;
                        });
                        contenidoFavoritosDiv.innerHTML = html;
                        attachToggleFavoriteEvents(); // Re-adjuntar eventos para motos
                    }
                    // Lógica para mostrar RUTAS
                    else if (data.rutas && data.rutas.length > 0) {
                        data.rutas.forEach(ruta => {
                            const esFavorita = ruta.es_favorita;
                            html += `
                            <div class="ruta-item">
                                <h3>${ruta.nombre}</h3>
                                <p><strong>Tipo:</strong> ${ruta.tipo}</p>
                                <p><strong>Ubicación:</strong> ${ruta.ubicacion}</p>
                                <p><strong>Longitud:</strong> ${ruta.longitud} km</p>
                                <button class="toggle-favorita-ruta"
                                    data-ruta-id="${ruta.id}"
                                    data-es-favorita="${esFavorita}">
                                    ${esFavorita ? '❤️ Quitar' : '🤍 Marcar'}
                                </button>
                            </div>
                        `;
                        });
                        contenidoFavoritosDiv.innerHTML = html;
                        attachToggleFavoriteEvents(); 
                    } else {
                        contenidoFavoritosDiv.innerHTML = '<p>No tienes elementos favoritos de este tipo.</p>';
                    }
                } else {
                    contenidoFavoritosDiv.innerHTML = '<p>Error: ' + data.message + '</p>';
                }
            })
            .catch(error => {
                console.error('Error al cargar el contenido:', error);
                contenidoFavoritosDiv.innerHTML = '<p>Error al cargar el contenido.</p>';
            });
    }

    // Event listeners para los botones
    btnMisMotos.addEventListener('click', function () {
        cargarContenidoFavoritos('motos_favoritas_ajax.php');
    });

    btnMisRutas.addEventListener('click', function () {
        cargarContenidoFavoritos('rutas_ajax.php?only_favorites=true');
    });

    // Función para adjuntar eventos a los botones de "Marcar/Quitar favorita"
    function attachToggleFavoriteEvents() {
        // Eventos para motos
        document.querySelectorAll('.toggle-favorita-moto').forEach(button => {
            button.onclick = function () {
                const motoId = this.dataset.motoId;
                const esFavoritaActual = this.dataset.esFavorita === 'true';
                const action = esFavoritaActual ? 'remove' : 'add';

                fetch('toggle_favorita_moto_ajax.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `id_moto=${motoId}&action=${action}`
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            if (action === 'remove') {
                                cargarContenidoFavoritos('motos_favoritas_ajax.php');
                            } else {
                                this.dataset.esFavorita = !esFavoritaActual;
                                this.textContent = esFavoritaActual ? '❤️ Quitar' : '🤍 Marcar';
                            }
                        } else {
                            alert('Error: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error al cambiar estado de favorita de moto:', error);
                        alert('Hubo un problema al cambiar el estado de favorita de la moto.');
                    });
            };
        });

        // Eventos para rutas
        document.querySelectorAll('.toggle-favorita-ruta').forEach(button => {
            button.onclick = function () {
                const rutaId = this.dataset.rutaId;
                const esFavoritaActual = this.dataset.esFavorita === 'true';
                const action = esFavoritaActual ? 'remove' : 'add';

                fetch('toggle_favorita_ruta_ajax.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `id_ruta=${rutaId}&action=${action}`
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            if (action === 'remove') {
                                cargarContenidoFavoritos('rutas_ajax.php?only_favorites=true');
                            } else {
                                this.dataset.esFavorita = !esFavoritaActual;
                                this.textContent = esFavoritaActual ? '🤍 Marcar' : '❤️ Quitar';
                            }
                        } else {
                            alert('Error: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error al cambiar estado de favorita de ruta:', error);
                        alert('Hubo un problema al cambiar el estado de favorita de la ruta.');
                    });
            };
        });
    }
});