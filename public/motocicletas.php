<?php
// public/motocicletas.php

session_start();

if (!isset($_SESSION['id_usuario'])) {
    // Redirige al index con un mensaje
    header("Location: index.php?error=acceso_denegado");
    exit;
}

// Incluir los modelos necesarios
require_once __DIR__ . '/../app/Models/Motocicleta.php';
require_once __DIR__ . '/../app/Models/ComentarioMoto.php';
require_once __DIR__ . '/../app/Models/UsuarioMoto.php';

$motocicletaModel = new Motocicleta();
$comentarioMotoModel = new ComentarioMoto();
$usuarioMotoModel = new UsuarioMoto();

$resultados = [];
$termino_busqueda = '';

if (isset($_GET['termino_busqueda'])) {
    $termino_busqueda = $_GET['termino_busqueda'];
    $resultados = $motocicletaModel->searchMotocicletas($termino_busqueda);
} else {
    $resultados = $motocicletaModel->findAll();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mototeca</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda+SC:ital,opsz,wght@0,6..96,400..900;1,6..96,400..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/motocicletas.css">
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/ridedosruedas/public/includes/header.php"; ?>
</head>

<body>
    <div class="titular">
        <h1>Mototeca</h1>
    </div>

    <div class="cuadro-busqueda">
        <form action="motocicletas.php" method="get" class="search-form">
            <input type="text" name="termino_busqueda" placeholder="Buscar por marca o modelo..." value="<?php echo htmlspecialchars($termino_busqueda); ?>">
            <button type="submit">Buscar</button>
        </form>
    </div>
    <div style="height: 50px;"></div>

    <?php if (!empty($resultados)) : ?>
        <div class="contenedor-resultados">
            <?php foreach ($resultados as $motocicleta) :
                $motoIdActual = htmlspecialchars($motocicleta->id_moto); // Acceder como objeto
                $marca_modelo_sin_espacios = strtoupper(str_replace(' ', '', $motocicleta->marca)) . strtoupper(str_replace(' ', '', $motocicleta->modelo));

                // Obtener comentarios para esta moto
                $comentarios = $comentarioMotoModel->getCommentsByMotoId($motoIdActual);

                // Obtener el recuento de likes para esta moto
                $totalLikes = $usuarioMotoModel->countLikesByMoto($motoIdActual);

                // Verificar si el usuario actual ha dado like a esta moto
                $userHasLiked = false;
                if (isset($_SESSION['id_usuario'])) {
                    $userHasLiked = $usuarioMotoModel->hasLiked($_SESSION['id_usuario'], $motoIdActual);
                }
            ?>
                <div class="resultado-motocicleta">
                    <div class="info-motocicleta">
                        <h2><?php echo htmlspecialchars($motocicleta->marca . ' ' . $motocicleta->modelo); ?></h2>
                        <button class="toggle-detalles-btn" data-moto-id="<?php echo $motoIdActual; ?>">Ver detalles técnicos</button>
                        <div class="contenedor-detalles" id="detalles-<?php echo $motoIdActual; ?>">
                            <div class="descripcion">
                                <h4>Descripción</h4>
                                <p>
                                    <?php
                                    $descripcion = trim($motocicleta->descripcion);
                                    echo $descripcion ? nl2br(htmlspecialchars($descripcion)) : "<em>Sin descripción disponible.</em>";
                                    ?>
                                </p>
                            </div>
                            <div class="ficha-tecnica">
                                <h4>Ficha técnica</h4>
                                <ul>
                                    <p><strong>Categoría:</strong> <?php echo htmlspecialchars($motocicleta->categoria); ?></p>
                                    <p><strong>Año:</strong> <?php echo htmlspecialchars($motocicleta->año); ?></p>
                                    <p><strong>Cilindrada:</strong> <?php echo htmlspecialchars($motocicleta->cilindrada); ?> cc</p>
                                    <p><strong>CV:</strong> <?php echo htmlspecialchars($motocicleta->cv); ?></p>
                                    <p><strong>NM:</strong> <?php echo htmlspecialchars($motocicleta->nm); ?></p>
                                    <p><strong>Peso:</strong> <?php echo htmlspecialchars($motocicleta->peso); ?> kg</p>

                                </ul>
                            </div>
                        </div>

                        <div class="acciones-motocicleta">
                            <button class="boton-like" data-moto-id="<?php echo $motoIdActual; ?>"
                                data-liked="<?php echo $userHasLiked ? 'true' : 'false'; ?>">
                                <?php echo $userHasLiked ? '&#x2764; Me gusta' : '&#x2665; Me gusta'; ?> </button>
                            <span class="likes-info"> (<span class="likes-count-<?php echo $motoIdActual; ?>"><?php echo $totalLikes; ?></span> likes)</span>
                        </div>

                        <button class="toggle-comentarios-btn" data-moto-id="<?php echo $motoIdActual; ?>">Mostrar/Ocultar Comentarios</button>
                        <div class="contenedor-comentarios" id="comentarios-<?php echo $motoIdActual; ?>">
                            <h3>Comentarios</h3>
                            <div class="lista-de-comentarios">
                                <?php if (!empty($comentarios)) : ?>
                                    <?php foreach ($comentarios as $comentario) : ?>
                                        <div class="comentario">
                                            <p><strong><?php echo htmlspecialchars($comentario->nombre_usuario ? $comentario->nombre_usuario : $comentario->nombre_usuario_login); ?></strong> (<?php echo htmlspecialchars($comentario->fecha_creacion); ?>)</p>
                                            <p><?php echo nl2br(htmlspecialchars($comentario->comentario)); ?></p>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <p class="sin-comentarios">Aún no hay comentarios para esta moto.</p>
                                <?php endif; ?>
                            </div>

                            <?php if (isset($_SESSION['id_usuario'])) : ?>
                                <div class="form-comentario">
                                    <h4>Deja un comentario:</h4>
                                    <textarea id="comentario-texto-<?php echo $motoIdActual; ?>" placeholder="Escribe tu comentario aquí..." data-moto-id="<?php echo $motoIdActual; ?>" rows="4"></textarea>
                                    <button class="enviar-comentario-btn" data-moto-id="<?php echo $motoIdActual; ?>">Enviar Comentario</button>
                                </div>
                            <?php else : ?>
                                <p><a href="login.php">Inicia sesión</a> para dejar un comentario.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="imagenes-motocicleta">
                        <?php for ($i = 1; $i <= 6; $i++) : ?>
                            <?php $nombre_imagen = 'images/bbdd/' . $marca_modelo_sin_espacios . $i . '.webp'; ?>
                            <img src="<?php echo htmlspecialchars($nombre_imagen); ?>" alt="Imagen <?php echo $i; ?> de <?php echo htmlspecialchars($motocicleta->marca . ' ' . $motocicleta->modelo); ?>" class="miniatura">
                        <?php endfor; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <p>
            <?php if (isset($_GET['termino_busqueda']) && !empty($_GET['termino_busqueda'])) {
                echo "No se encontraron resultados para '" . htmlspecialchars($termino_busqueda) . "'.";
            } else if (empty($resultados) && !isset($_GET['termino_busqueda'])) {
                echo "No hay motocicletas para mostrar."; // Mensaje si no hay motos en la BD y no se buscó nada
            } else {
                echo "No se encontraron resultados."; // Mensaje genérico para otras situaciones
            } ?>
        </p>
    <?php endif; ?>
    <div id="lightbox">
        <span id="lightbox-close">&times;</span>
        <img id="lightbox-img" src="" alt="Vista ampliada">
    </div>
    <script src="js/motocicletas.js"></script>
</body>

</html>