<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Consejos de Mantenimiento de Motocicletas</title>
  <link rel="stylesheet" href="css/mecanica.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Anta&family=Black+Ops+One&display=swap" rel="stylesheet">
  <?php include 'datosMecanica.php' ?>
  <?php include $_SERVER['DOCUMENT_ROOT'] . "/ridedosruedas/public/includes/header.php"; ?>
</head>

<body>
  <header>
    <h1>Mantenimiento y reparacion</h1>
  </header>

  <div class="filtros">
    <button onclick="filterCards(event,'frenos')">Frenos</button>
    <button onclick="filterCards(event,'aceite')">Aceite</button>
    <button onclick="filterCards(event,'refrigerante')">Refrigerante</button>
    <button onclick="filterCards(event,'transmision')">Transmision</button>
    <button onclick="filterCards(event,'suspension')">Suspension</button><!--10/04-->
    <button onclick="filterCards(event,'ruedas')">Ruedas</button><!--10/04-->
    <button onclick="filterCards(event,'direccion')">Direccion</button><!--10/04-->
    <button onclick="filterCards(event,'combustion')">Combustion</button><!--10/04-->
    <button onclick="filterCards(event,'electrica')">Electrica</button><!--10/04-->
  </div>
  
  <div class="grid">
    <div id="cards-container"></div>

    <!--PLANTILLA DE LAS CATEGORIAS
    En vez de hacer una por una cada categoria, esta plantilla carga los datos con el foreach-------------------------------------------------------------------->
    <?php foreach ($secciones as $categoria => $datos): ?>
      <div class="card <?= $categoria ?>">
        <div class="intro">
          <p><?= $datos['intro'] ?></p>
          <button onclick="mostrarLinks(this, '<?= $categoria ?>')">Enlaces a compras relacionadas</button>
        </div>

        <?php foreach ($datos['videos'] as $video): ?>
          <div class="separador"></div>
          <div class="contenido">
            <iframe loading="lazy" width="100%" height="480" src="<?= $video['url'] ?>" allowfullscreen></iframe>
            <div class="text">
              <p><strong><?= strtoupper($video['titulo']) ?></strong></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  </div>
  </div>
  <div id="bienvenida">
    <p>El cuidado de nuestras máquinas es fundamental para disfrutar con seguridad y confianza de las emociones que vivimos con ellas.<br>
      Dos finas ruedas nos mantienen en conexión con la carretera, así que tenemos que ser precavidos en lo que respecta a la integridad de todos los elementos.<br>
      Vamos a ver una serie de videos donde conocer conceptos de mantenimiento a motocicletas, intentando evitar acudir al taller lo menos posile.<br>
      Gran parte de este contenido se debe a usuarios de YouTube, que aportan su experiencia sin pedir nada mas a cambio que un like y una suscripcion</p>
    <p><h4>SELECCIONA ARRIBA LA CATEGORIA</h4></p>
  </div>
  <script src="js/mecanica.js"></script>
</body>
</html>