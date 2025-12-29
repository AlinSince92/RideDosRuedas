<?php
// public/race.php

session_start();

// Incluir los modelos necesarios
require_once __DIR__ . '/../app/Models/Carrera.php';
require_once __DIR__ . '/../app/Models/ComentarioCarrera.php';
require_once __DIR__ . '/../app/Models/Usuario.php'; // Necesario para mostrar el nombre del usuario en los comentarios

$carreraModel = new Carrera();
$comentarioCarreraModel = new ComentarioCarrera();
$usuarioModel = new Usuario();

$carreras = [];
$carreras = $carreraModel->findAll();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Race | Consejos y Deporte</title>
    <link rel="stylesheet" href="css/race.css">
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/ridedosruedas/public/includes/header.php"; ?>
</head>

<body>
    <div style="height: 100px;"></div>
    <div id="encabezado">
        <h1>Safe Race</h1>
        <nav>
            <button id="btn-consejos">Consejos de Pilotaje</button>
            <button id="btn-deporte">Deporte</button>
            <div class="user-info">
                <div class="introduccion">
                    <p>Has llegado al lugar adecuado para conocer mejor la interaccion con la moto. Muchas veces la falta de experiencia o el exceso de confianza nos pueden jugar
                        malas pasadas. Con esta collecion de videos didacticos aprenderas una buena manera de llevar tu moto con seguridad para que tengas el menor numero posible de sorpresas y situaciones
                        donde no saber mantener el control. Y que mejor manera de aprender sobre este tema que con un gran profesor y YouTuber tan carismatico y entretenido que te hara disfrutar con el aprendizaje
                        y te hara querer salir a la calle como lo consiguió conmigo.</p>
                    <p>En DEPORTE, estan las noticias y sucesos mas actuales sobre la categoria reina del motociclismo. Estate al dia de todas la novedades, y tras cada carrera, deja tu comentario con tus opiniones
                        sobre todo lo ocurrido en un magico fin de semana de duelos.
                </div>
            </div>
        </nav>
    </div>

    <main>
        <section id="consejos-section">
            <h2>
                Consejos de Pilotaje
            </h2>
            <div class="consejo">
                <div class="media-row">
                    <iframe src="https://www.youtube.com/embed/drM68iDons8?si=69WRBSSUJ3SLzFx2">
                    </iframe>
                </div>
                <div class="descripcion">
                    <h2 class="tip">
                        1. Como conducir / manejar una MOTO - PARA NOVATOS
                    </h2>
                    <p>Una introducción esencial para quienes dan sus primeros pasos en el mundo de las dos ruedas. Aprenderás cómo arrancar, frenar y girar con suavidad, sin sobresaltos y con seguridad desde el primer día.</p>
                </div>
            </div>
            <div class="consejo">
                <div class="media-row">
                    <iframe src="https://www.youtube.com/embed/mu_CwexP8l8?si=rVFkg_GDop0HAuew">
                    </iframe>
                </div>
                <div class="descripcion">
                    <h2 class="tip">
                        2. Como conducir BIEN una MOTO
                    </h2>
                    <p>Ir en moto no es solo mantenerse en pie: es entender cuándo y cómo acelerar, frenar o inclinarse. Este vídeo te da las claves para llevar la moto con fluidez, estilo y control.</p>
                </div>
            </div>
            <div class="consejo">
                <div class="media-row">
                    <iframe src="https://www.youtube.com/embed/S5B7Vc7MF2c?si=MxDr6ejqaLM0Q4P1">
                    </iframe>
                </div>
                <div class="descripcion">
                    <h2 class="tip">
                        3. CÓMO TRAZAR CURVAS en MOTO
                    </h2>
                    <p>Trazar una curva correctamente es lo que diferencia a un conductor del montón de uno que domina su máquina. Aquí aprenderás la postura ideal y cómo anticiparte al giro sin perder adherencia.</p>
                </div>
            </div>
            <div class="consejo">
                <div class="media-row">
                    <iframe src="https://www.youtube.com/embed/TFicYf9n0Mw?si=BAuUrae8MTM883-M">
                    </iframe>
                </div>
                <div class="descripcion">
                    <h2 class="tip">
                        4. 5 ERRORES de MOTO que TU TAMBIÉN COMETES
                    </h2>
                    <p>Aunque tengas experiencia, seguro que te verás reflejado. Este repaso a los errores más comunes te ayudará a corregir malos hábitos antes de que se conviertan en un problema.</p>
                </div>
            </div>
            <div class="consejo">
                <div class="media-row">
                    <iframe src="https://www.youtube.com/embed/XZ5jHVDO9r4?si=43ZWX8y6Vv2SveaJ">
                    </iframe>
                </div>
                <div class="descripcion">
                    <h2 class="tip">
                        5. Cómo EVITAR ACCIDENTES
                    </h2>
                    <p>Conducir con cabeza salva vidas. En este vídeo se abordan estrategias prácticas para anticiparse al tráfico, frenar de forma segura y evitar situaciones de riesgo que terminan en susto… o algo peor.</p>
                </div>
            </div>
            <div class="consejo">
                <div class="media-row">
                    <iframe src="https://www.youtube.com/embed/U_s_MGEZQAI?si=F-499wEsUnuva8Va">
                    </iframe>
                </div>
                <div class="descripcion">
                    <h2 class="tip">
                        6. CÓMO NO MORIR EN MOTO - 16 ERRORES Y TRUCOS
                    </h2>
                    <p>Una lista directa y sin filtros de lo que no debes hacer si quieres seguir disfrutando de la moto. Desde equipamiento hasta presión de ruedas, cada truco suma puntos a tu seguridad.</p>
                </div>
            </div>
            <div class="consejo">
                <div class="media-row">
                    <iframe src="https://www.youtube.com/embed/mu_CwexP8l8?si=rVFkg_GDop0HAuew">
                    </iframe>
                </div>
                <div class="descripcion">
                    <h2 class="tip">
                        7. Como conducir BIEN una MOTO
                    </h2>
                    <p>En este repaso, se profundiza en técnicas como el contramanillar y la posición del cuerpo, para ganar precisión en los giros y confianza en la conducción rápida y urbana.</p>
                </div>
            </div>
            <div class="consejo">
                <div class="media-row">
                    <iframe src="https://www.youtube.com/embed/K8WenaG4knA?si=FlDIDjlSe5qdZXd9">
                    </iframe>
                </div>
                <div class="descripcion">
                    <h2 class="tip">
                        8. CÓMO FRENAR en MOTO como UN DIOS
                    </h2>
                    <p>Frenar no es solo apretar una maneta: es todo un arte. Este vídeo te enseña a combinar freno motor y convencional para lograr detenciones limpias, progresivas y sin sustos.</p>
                </div>
            </div>
            <div class="consejo">
                <div class="media-row">
                    <iframe src="https://www.youtube.com/embed/wBk6nJybEIk?si=O8L70UY0XraceYhK">
                    </iframe>
                </div>
                <div class="descripcion">
                    <h2 class="tip">
                        9. 5 INSTINTOS que Pueden MATARTE
                    </h2>
                    <p>Nuestro cuerpo a veces reacciona mal por puro instinto. Aquí descubrirás qué reflejos naturales pueden jugarte una mala pasada… y cómo reprogramarlos para sobrevivir sobre dos ruedas.</p>
                </div>
            </div>
        </section>

        <section id="deporte-section" style="display: none;">
            <h2>Motociclismo Deportivo</h2>
            <div class="container">
                <h2 class="section-title">Resultados de Carreras</h2>
                <div class="table-wrapper">
                    <table class="race-table">
                        <thead>
                            <tr>
                                <th>Gran Premio</th>
                                <th>Fecha</th>
                                <th>Ubicacion</th>
                                <th>Circuito</th>
                                <th>Vueltas</th>
                                <th>Longitud</th>
                                <th>Ganador</th>
                                <th>Vuelta Rápida</th>
                                <th>Comentarios</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($carreras)) : ?>
                                <?php foreach ($carreras as $carrera) :
                                    $carreraIdActual = htmlspecialchars($carrera->id_carrera); // Usamos $carrera->id porque vienen como objetos

                                    // Obtener comentarios para esta carrera
                                    // Utiliza el método del modelo ComentarioCarrera para obtener los comentarios
                                    // El método getCommentsByCarreraId en ComentarioCarrera.php ahora hace el JOIN
                                    $comentarios = $comentarioCarreraModel->getCommentsByCarreraId($carreraIdActual);
                                ?>
                                    <tr>
                                        <td><?= htmlspecialchars($carrera->nombre) ?></td>
                                        <td><?= htmlspecialchars($carrera->fecha) ?></td>
                                        <td><?= htmlspecialchars($carrera->ubicacion) ?></td>
                                        <td><?= htmlspecialchars($carrera->circuito) ?></td>
                                        <td><?= htmlspecialchars($carrera->vueltas) ?></td>
                                        <td><?= htmlspecialchars($carrera->metros_largo) . ' metros' ?></td>
                                        <td><?= htmlspecialchars($carrera->ganador) ?></td>
                                        <td><?= htmlspecialchars($carrera->vuelta_rapida) ?></td>
                                        <td><button class="btn-comentario" data-carrera="<?= $carreraIdActual ?>">Ver / Añadir</button></td>
                                    </tr>
                                    <tr class="comentario-row" id="comentario-row-<?= $carreraIdActual ?>" style="display: none;">
                                        <td colspan="9">
                                            <div class="comentarios-caja" data-carrera="<?= $carreraIdActual ?>">
                                                <h3>Comentarios:</h3>
                                                <div class="lista-de-comentarios-carrera">
                                                    <?php if (!empty($comentarios)) : ?>
                                                        <?php foreach ($comentarios as $comentario) :
                                                            // Si ComentarioCarrera::getCommentsByCarreraId ya hace el JOIN,
                                                            // el nombre de usuario ya estará disponible en $comentario->nombre_completo o $comentario->nombre_usuario_login
                                                            $nombreComentador = $comentario->nombre_completo ? $comentario->nombre_completo : $comentario->nombre_usuario_login;
                                                        ?>
                                                            <div class="comentario">
                                                                <p><strong><?php echo htmlspecialchars($nombreComentador); ?></strong> (<?php echo htmlspecialchars($comentario->fecha); ?>)</p>
                                                                <p><?php echo nl2br(htmlspecialchars($comentario->comentario)); ?></p>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    <?php else : ?>
                                                        <p>Aún no hay comentarios para esta carrera.</p>
                                                    <?php endif; ?>
                                                </div>

                                                <?php if (isset($_SESSION['id_usuario'])) : ?>
                                                    <div class="form-comentario">
                                                        <h4>Deja un comentario:</h4>
                                                        <textarea id="comentario-carrera-texto-<?= $carreraIdActual; ?>" placeholder="Escribe tu comentario aquí..." rows="3"></textarea>
                                                        <button class="enviar-comentario-carrera-btn" data-carrera-id="<?= $carreraIdActual; ?>">Enviar Comentario</button>
                                                    </div>
                                                <?php else : ?>
                                                    <p><a href="login.php">Inicia sesión</a> para dejar un comentario.</p>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="9">No hay carreras disponibles.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="noticias-rss">
                <h3>Últimas noticias</h3>
                <?php
                $rss_url = "https://es.motorsport.com/rss/motogp/news/"; // Reemplaza con la URL del feed RSS
                $rss = @simplexml_load_file($rss_url); // Usamos @ para suprimir warnings si falla la carga

                if ($rss) {
                    echo "<h1>" . htmlspecialchars($rss->channel->title) . "</h1>";
                    foreach ($rss->channel->item as $item) {
                        echo "<div>";
                        echo "<h2><a href='" . htmlspecialchars($item->link) . "' target='_blank'>" . htmlspecialchars($item->title) . "</a></h2>";
                        echo "<p>" . htmlspecialchars($item->description) . "</p>"; // Usar htmlspecialchars también aquí
                        echo "<p><small>Publicado el: " . htmlspecialchars($item->pubDate) . "</small></p>";
                        echo "</div>";
                    }
                } else {
                    echo "<p>No se pudo cargar el feed RSS.</p>";
                }
                ?>
            </div>
        </section>
    </main>
    <script src="js/race.js"></script>
</body>

</html>