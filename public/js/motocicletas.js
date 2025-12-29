document.addEventListener('DOMContentLoaded', function () {
    // Lógica para los botones de Like/Dislike
    const likeButtons = document.querySelectorAll('.boton-like');

    likeButtons.forEach(button => {
        button.addEventListener('click', function () {
            const motoId = this.getAttribute('data-moto-id');
            const isLiked = this.getAttribute('data-liked') === 'true';
            const likesCountSpan = document.querySelector(`.likes-count-${motoId}`);

            if (!likesCountSpan) {
                console.warn(`No se encontró el contador de likes para la moto con ID ${motoId}`);
                return;
            }

            let currentLikes = parseInt(likesCountSpan.textContent) || 0;

            const formData = new FormData();
            formData.append('id_moto', motoId);

            fetch('like.php', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error en la respuesta del servidor');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Respuesta del servidor:', data); // Para depuración

                    if (data.success) {
                        if (data.action === 'liked') {
                            button.setAttribute('data-liked', 'true');
                            button.innerHTML = '&#x2764; Me gusta'; // Corazón lleno
                            likesCountSpan.textContent = currentLikes + 1;
                        } else if (data.action === 'unliked') {
                            button.setAttribute('data-liked', 'false');
                            button.innerHTML = '&#x2665; Me gusta'; // Corazón vacío
                            likesCountSpan.textContent = currentLikes - 1;
                        }
                    } else {
                        alert(data.message); // Mostrar mensaje de error del servidor
                    }
                })
                .catch(error => {
                    console.error('Error en la petición:', error);
                    alert('Hubo un problema al procesar tu solicitud de "Me gusta".');
                });
        });
    });

    // Lógica para mostrar/ocultar comentarios
    const toggleComentarButtons = document.querySelectorAll('.toggle-comentarios-btn');

    toggleComentarButtons.forEach(button => {
        button.addEventListener('click', function () {
            const motoId = this.getAttribute('data-moto-id');
            const contenedorComentarios = document.getElementById(`comentarios-${motoId}`);
            if (contenedorComentarios) {
                if (contenedorComentarios.style.display === 'none' || contenedorComentarios.style.display === '') {
                    contenedorComentarios.style.display = 'block';
                } else {
                    contenedorComentarios.style.display = 'none';
                }
            }
        });
    });

    // Lógica para enviar comentarios
    const enviarComentarioButtons = document.querySelectorAll('.enviar-comentario-btn');


    enviarComentarioButtons.forEach(button => {
        button.addEventListener('click', function () {
            const motoId = this.getAttribute('data-moto-id');
            const textarea = document.getElementById(`comentario-texto-${motoId}`);
            const comentarioTexto = textarea.value.trim();

            if (comentarioTexto) {
                const formData = new FormData();
                formData.append('id_moto', motoId);
                formData.append('comentario', comentarioTexto);
                fetch('comentar_moto.php', { // Usamos un nuevo endpoint para comentarios
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Error al enviar el comentario');
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log(data.message);
                        if (data.success) {
                            const listaComentarios = document.getElementById(`comentarios-${motoId}`).querySelector('.lista-de-comentarios');
                            const nuevoComentarioDiv = document.createElement('div');
                            nuevoComentarioDiv.classList.add('comentario');
                            nuevoComentarioDiv.innerHTML = `<p><strong>${htmlspecialchars(data.nombre_usuario)}</strong> (Ahora mismo)</p><p>${nl2br(htmlspecialchars(comentarioTexto))}</p>`;
                            listaComentarios.prepend(nuevoComentarioDiv);
                            textarea.value = ''; // Limpiar el textarea
                            const mensajeSinComentarios = document.querySelector(`#comentarios-${motoId} .sin-comentarios`);
                            if (mensajeSinComentarios) {
                                mensajeSinComentarios.remove();
                            }
                        } else {
                            alert('Error al guardar el comentario: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error en la petición:', error);
                        alert('Hubo un problema al enviar el comentario.');
                    });
            } else {
                alert('Por favor, escribe un comentario.');
            }
        });
    });

    // Función para escapar HTML para prevenir XSS
    function htmlspecialchars(str) {
        if (typeof str !== 'string') return '';
        var map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return str.replace(/[&<>"']/g, function (m) { return map[m]; });
    }

    // Función para convertir saltos de línea a <br>
    function nl2br(str) {
        return str.replace(/(?:\r\n|\r|\n)/g, '<br>');
    }
});
// Lightbox dinámico
document.querySelectorAll('.miniatura').forEach(img => {
    img.addEventListener('click', () => {
        const lightbox = document.getElementById('lightbox');
        const lightboxImg = document.getElementById('lightbox-img');
        lightboxImg.src = img.src;
        lightbox.style.display = 'flex';
    });
});

document.getElementById('lightbox-close').addEventListener('click', () => {
    document.getElementById('lightbox').style.display = 'none';
});

document.getElementById('lightbox').addEventListener('click', (e) => {
    if (e.target.id === 'lightbox') {
        e.currentTarget.style.display = 'none';
    }
});
// Mostrar/ocultar detalles técnicos
document.querySelectorAll('.toggle-detalles-btn').forEach(button => {
    button.addEventListener('click', function () {
        const motoId = this.getAttribute('data-moto-id');
        const contenedor = document.getElementById(`detalles-${motoId}`);
        if (contenedor.style.display === 'none' || contenedor.style.display === '') {
            contenedor.style.display = 'block';
            this.textContent = 'Ocultar detalles técnicos';
        } else {
            contenedor.style.display = 'none';
            this.textContent = 'Ver detalles técnicos';
        }
    });
});
