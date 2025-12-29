document.addEventListener('DOMContentLoaded', function () {
    const btnConsejos = document.getElementById('btn-consejos');
    const btnDeporte = document.getElementById('btn-deporte');
    const consejosSection = document.getElementById('consejos-section');
    const deporteSection = document.getElementById('deporte-section');

    btnConsejos.addEventListener('click', function () {
        consejosSection.style.display = 'block';
        deporteSection.style.display = 'none';
    });

    btnDeporte.addEventListener('click', function () {
        consejosSection.style.display = 'none';
        deporteSection.style.display = 'block';
    });

    // Botones de ver/ocultar comentarios
    const comentarioButtons = document.querySelectorAll('.btn-comentario');

    comentarioButtons.forEach(button => {
        button.addEventListener('click', function () {
            const carreraId = this.getAttribute('data-carrera');
            const comentarioRow = document.getElementById(`comentario-row-${carreraId}`);
            const comentariosCaja = comentarioRow.querySelector('.comentarios-caja');

            if (comentarioRow.style.display === 'none' || comentarioRow.style.display === '') {
                comentarioRow.style.display = 'table-row';

                if (!comentariosCaja.hasAttribute('data-cargado')) {
                    fetch(`comentarios_ajax.php?id_carrera=${carreraId}`)
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Error al obtener los comentarios');
                            }
                            return response.json();
                        })
                        .then(data => {
                            comentariosCaja.innerHTML = '';

                            if (data.comentarios && data.comentarios.length > 0) {
                                const lista = document.createElement('div');
                                lista.classList.add('lista-de-comentarios-carrera');

                                data.comentarios.forEach(comentario => {
                                    const div = document.createElement('div');
                                    div.classList.add('comentario');
                                    div.innerHTML = `
                                        <p><strong>${htmlspecialchars(comentario.nombre_usuario)}</strong> <small>${comentario.fecha}</small></p>
                                        <p>${nl2br(htmlspecialchars(comentario.comentario))}</p>
                                    `;
                                    lista.appendChild(div);
                                });

                                comentariosCaja.appendChild(lista);
                            } else {
                                comentariosCaja.innerHTML = '<p>Aún no hay comentarios.</p>';
                            }

                            if (data.usuario_logueado) {
                                const form = document.createElement('form');
                                form.classList.add('form-comentario-carrera');

                                form.innerHTML = `
                                    <textarea id="comentario-carrera-texto-${carreraId}" required placeholder="Escribe tu comentario..."></textarea>
                                    <button type="button" class="enviar-comentario-carrera-btn" data-carrera-id="${carreraId}">Enviar</button>
                                `;
                                comentariosCaja.appendChild(form);
                            } else {
                                comentariosCaja.innerHTML += '<p><em>Inicia sesión para comentar.</em></p>';
                            }

                            comentariosCaja.setAttribute('data-cargado', 'true');
                        })
                        .catch(error => {
                            console.error('Error en la petición:', error);
                            comentariosCaja.innerHTML = '<p>Error al cargar los comentarios.</p>';
                        });
                }
            } else {
                comentarioRow.style.display = 'none';
            }
        });
    });

    // Enviar comentario de carrera (AJAX)
    document.addEventListener('click', function(event) {
        if (event.target.classList.contains('enviar-comentario-carrera-btn')) {
            const button = event.target;
            const carreraId = button.getAttribute('data-carrera-id');
            const textarea = document.getElementById(`comentario-carrera-texto-${carreraId}`);
            const comentarioTexto = textarea.value.trim();

            if (comentarioTexto) {
                const formData = new FormData();
                formData.append('id_carrera', carreraId);
                formData.append('comentario', comentarioTexto);

                fetch('comentarios_ajax.php', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error al enviar el comentario de carrera');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        const comentarioRow = document.getElementById(`comentario-row-${carreraId}`);
                        if (!comentarioRow) {
                            console.warn(`No se encontró comentario-row-${carreraId}. ¿Se hizo clic en "Ver / Añadir" antes de comentar?`);
                            alert("Debes abrir primero la sección de comentarios antes de comentar.");
                            return;
                        }

                        let comentariosCaja = comentarioRow.querySelector('.comentarios-caja');
                        if (!comentariosCaja) {
                            console.warn(`No se encontró .comentarios-caja dentro de comentario-row-${carreraId}.`);
                            alert("Error interno al procesar tu comentario.");
                            return;
                        }

                        let listaComentarios = comentariosCaja.querySelector('.lista-de-comentarios-carrera');
                        if (!listaComentarios) {
                            listaComentarios = document.createElement('div');
                            listaComentarios.classList.add('lista-de-comentarios-carrera');
                            comentariosCaja.prepend(listaComentarios);
                        }

                        const nuevoComentarioDiv = document.createElement('div');
                        nuevoComentarioDiv.classList.add('comentario');
                        nuevoComentarioDiv.innerHTML = `
                            <p><strong>${htmlspecialchars(data.nombre_usuario)}</strong> (Ahora mismo)</p>
                            <p>${nl2br(htmlspecialchars(comentarioTexto))}</p>
                        `;

                        const noCommentsParagraph = listaComentarios.querySelector('p');
                        if (noCommentsParagraph && noCommentsParagraph.textContent.includes('Aún no hay comentarios')) {
                            noCommentsParagraph.remove();
                        }

                        listaComentarios.prepend(nuevoComentarioDiv);
                        textarea.value = '';
                    } else {
                        alert('Error al guardar el comentario: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error en la petición:', error);
                    alert('Hubo un problema al enviar el comentario de carrera.');
                });
            } else {
                alert('Por favor, escribe un comentario.');
            }
        }
    });

    // Helpers
    function htmlspecialchars(str) {
        if (!str) return '';
        var map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return str.replace(/[&<>"']/g, function(m) { return map[m]; });
    }

    function nl2br(str) {
    return str.replace(/(?:\r\n|\r|\n)/g, '<br>');
}
});