<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>ridedosruedas!</title>
    <link rel="stylesheet" href="css/styles.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="images/favicon.ico" type="image/x-icon">
</head>

<body>
    <?php session_start(); ?>

    <!--Contenedor del formulario para registro-->
    <div id="sesionRegistro" class="formulario">
        <h2 id="tituloForm">Iniciar Sesion</h2>
        <form action="procesar_login.php" method="POST" id="formSesion">
            <input type="text" name="usuario" placeholder="Usuario o correo" required>
            <input type="password" name="contrasena" placeholder="Contraseña" required>
            <button type="submit">Ingresar</button>
            <div class="form-links"> <a href="recuperar.php">¿Has olvidado tu contraseña?</a>
            </div>
        </form>

        <form action="registro_riders.php" method="POST" id="formRegistro">
            <input type="text" placeholder="Nombre Completo" name="nombre_completo" required>
            <input type="email" placeholder="Correo" name="correo" required>
            <input type="text" placeholder="Usuario" name="usuario" required>
            <input type="password" placeholder="Contraseña" name="contrasena" required minlength="8">
            <input type="password" placeholder="Confirmar contraseña" name="confirmar_contrasena" required minlength="8">
            <button type="submit">Registrar</button>
        </form>

        <div class="botones">
            <button onclick="mostrarLogin()">Login</button>
            <button onclick="mostrarRegistro()">Registrar</button>
        </div>
    </div>

    <header>
        <ul id="menuPrincipal">
            <li class="modelos">
                <?php if (isset($_SESSION['id_usuario'])): ?>
                    <a href="motocicletas.php">Modelos</a>
                <?php else: ?>
                    <a href="#" onclick="alert('Debes iniciar sesión para acceder a la vista completa de modelos.'); mostrarFormulario(); return false;">Modelos</a>
                <?php endif; ?>

                <ul id="listaTipos" class="submenu">
                    <li><a href="deportivas.php">Deportivas</a></li>
                    <li><a href="naked.php">Naked</a></li>
                    <li><a href="clasicas.php">Clásicas</a></li>
                    <li><a href="touring.php">Touring</a></li>
                    <li><a href="offroad.php">Off-road</a></li>
                    <li><a href="scooter.php">Scooter</a></li>
                </ul>
            </li>
            <li><a href="mecanica.php">Mecánica</a></li>
            <li><a href="rutas.php">Rutas</a></li>
            <li><a href="race.php">Pilotaje</a></li>
            <li><a href="productos.php">Productos</a></li>
            <li><a href="index.php">Home</a></li>
            <?php if (isset($_SESSION['id_usuario'])): ?>
                <?php if (isset($_SESSION['usuario']['rol']) && $_SESSION['usuario']['rol'] === 'admin'): ?>
                    <li><a href="admin.php" style="color: red;">⚙️ Admin</a></li>
                <?php endif; ?>

                <li><a href="perfil.php" class="link-perfil">🟢 <?= htmlspecialchars($_SESSION['usuario']['nombre_completo']) ?></a></li>
                <li><a href="logout.php">❌Salir</a></li>
            <?php else: ?>
                <li><a href="#" onclick="mostrarFormulario(); return false;" class="link-acceder">🔐 Acceder</a></li>
            <?php endif; ?>
        </ul>
    </header>

    <main class="main-content">
        <section class="hero-section">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <h1 class="title animate__animated animate__fadeInDown"><i>WELCOME RIDERS!</i></h1>
                <h3 class="subtitle animate__animated animate__fadeInUp">La web sobre cultura motera</h3>
                <p class="hero-description animate__animated animate__fadeIn animate__delay-1s">
                    Apasionados de las dos ruedas, aquí se reúne información, detalles y curiosidades sobre una extensa
                    lista de motocicletas de todas las gamas.
                </p>
                <p class="hero-description animate__animated animate__fadeIn animate__delay-1-5s">
                    Diseño, motores, técnicas, mecánica, rutas... todo para el disfrute y el interés sobre estas "monturas"
                    que tanta emoción nos ofrecen.
                </p>
                <a href="motocicletas.php" class="cta-button animate__animated animate__zoomIn animate__delay-2s">
                    Explora Modelos ¡YA!
                </a>
            </div>
        </section>

        <section id="presentacion" class="features-section">
            <div id="descripciones" class="features-list">
                <div class="feature-item" data-image="images/exposicion.jpeg">
                    <h3>140 MODELOS</h3>
                    <p>Encuentra información técnica e imágenes sobre 140 motocicletas y elige tu favorita para guardarla a golpe de "LIKE".</p>
                </div>
                <div class="feature-item" data-image="images/reparacion.webp">
                    <h3>CUIDA TU MOTOCICLETA</h3>
                    <P>En la sección de mantenimiento y reparación, encontrarás instructivos videos para aprender. Si lo necesitas, accede a las partes de interés para adquirirlas en la web.</P>
                </div>
                <div class="feature-item" data-image="images/viaje2.jpg">
                    <h3>DATE UNA VUELTA</h3>
                    <p>Si quieres dar un paseo, elige la ruta que más te emocione o intrigue. De norte a sur, de este a oeste, por asfalto o por camino. Una buena variedad de rutas con las que explorar bellos paisajes españoles.</p>
                </div>
                <div class="feature-item" data-image="images/circuito.jpg">
                    <h3>SIGUE EL RITMO</h3>
                    <p>¿Deseas mejorar tu manejo de la moto? ¿Quieres conocer resultados y noticias de MotoGP? Tienes las dos opciones aquí. Maneja como profesional y comenta tus emociones sobre cada carrera.</p>
                </div>
                <div class="feature-item" data-image="images/tienda.jpg">
                    <h3>LLEVATE ALGO PUESTO</h3>
                    <p>Equípate con vestimenta para moteros en esta sección, para llevar el estilo o para estar protegido. Guantes, casco, camisetas, gafas... Elige el outfit que más te caracterice y ¡que más combine con tu moto, claro!</p>
                </div>
            </div>
            <div id="imagen" class="presentation-image-container">
                <img src="images/default_image.jpg" alt="Imagen de presentación" class="hover-image">
            </div>
        </section>

        <section class="about-section">
            <p>Las motocicletas tienen sus orígenes a finales del siglo XIX, cuando se comenzaron a experimentar con vehículos a motor de dos ruedas. En 1885, el inventor alemán Gottlieb Daimler, junto con Wilhelm Maybach, creó el primer prototipo de motocicleta, conocida como el "Reitwagen", que incorporaba un motor de combustión interna.</p>
        </section>

    </main>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <script src="js/script.js"></script>
    <script src="js/animations.js"></script>
</body>

</html>