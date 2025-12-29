<?php
// public/rutas.php

session_start();

// Incluir los modelos necesarios
require_once __DIR__ . '/../app/Models/Ruta.php';
require_once __DIR__ . '/../app/Models/Usuario.php'; 
require_once __DIR__ . '/../app/Models/UsuarioRuta.php'; 

$rutaModel = new Ruta();
$usuarioRutaModel = new UsuarioRuta(); 
$usuarioModel = new Usuario(); 

$id_usuario = $_SESSION['id_usuario'] ?? null; 

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rutas</title>
    <link rel="stylesheet" href="css/rutas.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oregano&display=swap" rel="stylesheet">
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/ridedosruedas/public/includes/header.php"; ?>
</head>

<body>
    <h1>El camino se hace al rutear</h1>
    <div class="salto"></div>

    <div class="salto"></div>

    <div class="filtros">

        <div class="terreno">
            <div class="texto">
                <p>Explorar el paisaje a lomos de un corcel mecánico es una experiencia preciosa, estas fuera con el entorno, viviendo el paisaje con sensaciones en todo el cuerpo. De eso se trata, de busca el camino más emocionante y disfrutar de la desconexión de tu rutina y llegar casa con un sentimiento de satisfacción.</p>
                <p>Este apartado está dedicado a encontrar las rutas interesantes de este variado y bello país. Desde el fresco norte verde al cálido sur, desde el oeste de llanuras al este de costas.</p>
                <p>Porque no todos viajamos por un mismo tipo de sendero, elige entre los tres tipos seleccionables:</p>
            </div>

            <div class="carretera">
                <button class="boton" onclick="filtrarRutas('tipo', 'asfalto')">ASFALTO</button>
            </div>
            <div class="sendero">
                <button class="boton" onclick="filtrarRutas('tipo', 'camino')">CAMINO</button>
            </div>
            <div class="todo">
                <button class="boton" onclick="filtrarRutas('tipo', 'mixto')">MIXTO</button>
            </div>
        </div>
    </div>

    <div class="salto"></div>

    <div class="peninsula">

        <div class="mapabrujula">
            <img src="images/peninsula.png" alt="Mapa de España" class="mapa">
            <img src="images/brujula.jpg" alt="Brujula" class="brujula">

            <button class="tagnorte" onclick="filtrarRutas('ubicacion', 'norte')">NORTE</button>
            <button class="tagsur" onclick="filtrarRutas('ubicacion', 'sur')">SUR</button>
            <button class="tageste" onclick="filtrarRutas('ubicacion', 'este')">ESTE</button>
            <button class="tagoeste" onclick="filtrarRutas('ubicacion', 'oeste')">OESTE</button>
        </div>

        <div class="orientacion">
            Si no te riges por un tipo de tramo, guíate por la brújula a la zona de tu interés.
            <div id="textoUbicacion"></div>
        </div>

        <div class="textos-ocultos" style="display: none;">
            <div id="txtnorte">
                <p>El norte de España es una región de gran diversidad geográfica y cultural, caracterizada por su exuberante naturaleza, impresionantes paisajes montañosos y una costa escarpada bañada por el mar Cantábrico. Comprende comunidades como Galicia, Asturias, Cantabria, el País Vasco, Navarra y parte de Castilla y León, cada una con una identidad propia y un fuerte arraigo en sus tradiciones. Su clima atlántico favorece bosques frondosos y prados verdes, contrastando con sus acantilados y playas de arena dorada. Además, es una tierra de gran riqueza gastronómica, con especialidades como la sidra asturiana, el marisco gallego, los pintxos vascos y el cocido montañés. Históricamente, ha sido cuna de culturas y leyendas, albergando antiguos monasterios, fortalezas medievales y el famoso Camino de Santiago, que atraviesa la región atrayendo a miles de peregrinos cada año.</p>
            </div>
            <div id="txtsur">
                <p>El sur de España es una región de gran riqueza histórica, cultural y natural, caracterizada por su clima mediterráneo, paisajes soleados y una costa que abarca el Atlántico y el Mediterráneo. Comprende comunidades como Andalucía, Murcia y Extremadura, conocidas por su legado árabe, su arquitectura impresionante y su vibrante vida tradicional. Ciudades emblemáticas como Sevilla, Granada y Córdoba destacan por monumentos como la Alhambra, la Mezquita de Córdoba y la Giralda. La región es famosa por su gastronomía, con platos como el gazpacho, el pescaíto frito y el jamón ibérico. Además, el flamenco, el toreo y las ferias populares forman parte esencial de su identidad. Desde las playas de la Costa del Sol hasta los parques naturales de Sierra Nevada y Doñana, el sur de España ofrece una combinación única de historia, cultura y belleza paisajística.</p>
            </div>
            <div id="txteste">
                <p>El este de España es una región bañada por el mar Mediterráneo y caracterizada por su clima cálido, playas doradas y una vibrante mezcla de modernidad y tradición. Comprende comunidades como Cataluña, la Comunidad Valenciana y la Región de Murcia, cada una con una identidad cultural propia y un rico patrimonio histórico. Ciudades como Barcelona, Valencia y Alicante destacan por su arquitectura emblemática, desde la Sagrada Familia y el Barrio Gótico hasta la futurista Ciudad de las Artes y las Ciencias. La gastronomía es otro de sus grandes atractivos, con platos icónicos como la paella valenciana, la fideuá y la escalivada. Además, la región es famosa por sus festividades, como Las Fallas de Valencia y La Mercè en Barcelona. Su variado paisaje, que combina playas paradisíacas con montañas como los Pirineos y el Maestrazgo, hace del este de España un destino único que fusiona historia, naturaleza y vanguardia.</p>
            </div>
            <div id="txtoeste">
                <p>El oeste de España es una región de gran riqueza natural, histórica y cultural, caracterizada por sus extensos paisajes rurales, montañas, ríos y un importante legado patrimonial. Comprende comunidades como Extremadura y Castilla y León, así como parte de Galicia, todas con una fuerte identidad ligada a sus tradiciones y su pasado medieval. Ciudades como Salamanca, Cáceres y Mérida destacan por su impresionante arquitectura, con universidades centenarias, cascos históricos bien conservados y restos romanos como el Teatro Romano de Mérida. La gastronomía de la región es auténtica y sabrosa, con productos como el jamón ibérico de Extremadura, el queso zamorano y la ternera de Ávila. Además, es una zona de paisajes naturales impresionantes, con parques como Monfragüe y la Sierra de Gredos, ideales para el turismo rural y la observación de fauna. Su tranquilidad, su historia y su riqueza natural hacen del oeste de España un destino ideal para los amantes de la cultura y la naturaleza.</p>
            </div>
        </div>
    </div>
    <div class="salto"></div>

    <div id="contenido">
        <p>Selecciona una opcion para mostrar aqui las rutas</p>
    </div>
    <script src="js/rutas.js"></script>
</body>

</html>