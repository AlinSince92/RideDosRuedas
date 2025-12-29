document.addEventListener('DOMContentLoaded', function () {
    const sesionRegistroDiv = document.getElementById('sesionRegistro');
    const formSesion = document.getElementById('formSesion');
    const formRegistro = document.getElementById('formRegistro');
    const tituloForm = document.getElementById('tituloForm');

    // Función para mostrar/ocultar el formulario completo
    window.mostrarFormulario = function () { // Hacemos global para que sea accesible desde onclick
        if (sesionRegistroDiv.style.display === 'block') {
            sesionRegistroDiv.style.display = 'none';
        } else {
            sesionRegistroDiv.style.display = 'block';
            mostrarLogin(); // Muestra el login por defecto al abrir
        }
    };

    window.mostrarLogin = function () { // Hacemos global
        formSesion.style.display = 'block';
        formRegistro.style.display = 'none';
        tituloForm.textContent = 'Iniciar Sesion';
    };

    window.mostrarRegistro = function () { // Hacemos global
        formSesion.style.display = 'none';
        formRegistro.style.display = 'block';
        tituloForm.textContent = 'Registrarse';
    };

    formSesion.addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch('procesar_login.php', {
            method: 'POST',
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.location.href = data.redirect || 'index.php';
                } else {
                    // Si el contenedor de error no existe aún, lo creamos dinámicamente
                    let errorDiv = document.getElementById('error-login');
                    if (!errorDiv) {
                        errorDiv = document.createElement('div');
                        errorDiv.id = 'error-login';
                        errorDiv.style.color = 'red';
                        formSesion.prepend(errorDiv);
                    }
                    errorDiv.textContent = data.message || 'Error al iniciar sesión.';
                }
            })
            .catch(err => {
                console.error('Error en el login:', err);
                let errorDiv = document.getElementById('error-login');
                if (!errorDiv) {
                    errorDiv = document.createElement('div');
                    errorDiv.id = 'error-login';
                    errorDiv.style.color = 'red';
                    formSesion.prepend(errorDiv);
                }
                errorDiv.textContent = 'Hubo un error al conectar con el servidor.';
            });
    });

    formRegistro.addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch('registro_riders.php', {
            method: 'POST',
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.location.href = data.redirect || 'perfil.php';
                } else {
                    let errorDiv = document.getElementById('error-registro');
                    if (!errorDiv) {
                        errorDiv = document.createElement('div');
                        errorDiv.id = 'error-registro';
                        errorDiv.style.color = 'red';
                        formRegistro.prepend(errorDiv);
                    }
                    errorDiv.textContent = data.message || 'No se pudo registrar.';
                }
            })
            .catch(err => {
                console.error('Error en el registro:', err);
                let errorDiv = document.getElementById('error-registro');
                if (!errorDiv) {
                    errorDiv = document.createElement('div');
                    errorDiv.id = 'error-registro';
                    errorDiv.style.color = 'red';
                    formRegistro.prepend(errorDiv);
                }
                errorDiv.textContent = 'Error al conectar con el servidor.';
            });
    });

    // Funcionalidad para la imagen interactiva en la sección de presentación
    const featureItems = document.querySelectorAll('.feature-item');
    const hoverImage = document.querySelector('.hover-image'); // Asume que la img tiene esta clase

    if (featureItems.length > 0 && hoverImage) {
        featureItems.forEach(item => {
            item.addEventListener('mouseenter', function () {
                const imageUrl = this.dataset.image; // Obtiene la URL de la imagen del data-attribute
                if (imageUrl) {
                    hoverImage.src = imageUrl;
                    // Opcional: añadir una clase para animación de entrada
                    hoverImage.classList.add('animate__animated', 'animate__fadeIn');
                }
            });

            item.addEventListener('animationend', function () {
                // Elimina la clase de animación una vez que termina
                hoverImage.classList.remove('animate__animated', 'animate__fadeIn');
            });
        });
    }
});