<?php
$config = include __DIR__ . '/../config/config.php';
include __DIR__ . '/../text/scooter_textos.php';

$conexion = new mysqli(
  $config['host'],
  $config['username'],
  $config['password'],
  $config['database']
);

if ($conexion->connect_error) {
  die("Error de conexión: " . $conexion->connect_error);
}

// Consulta a la BBDD para obtener scooters ordenadas por marca
$sql = "SELECT marca, modelo FROM motocicletas WHERE categoria = 'scooter' ORDER BY marca, modelo";
$result = $conexion->query($sql);

// Reorganizamos los resultados por marca
$marcas = [];
while ($fila = $result->fetch_assoc()) {
  $marca_id = strtolower($fila['marca']);
  if (!isset($marcas[$marca_id])) {
    $marcas[$marca_id] = [
      "nombre" => strtoupper($fila['marca']),
      "funcion" => "mostrar" . ucfirst($marca_id),
      "modelos" => []
    ];
  }
  $marcas[$marca_id]["modelos"][] = str_replace(' ', '', $fila['modelo']);
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Urbanamente - Scooter</title>
  <link rel="stylesheet" href="css/scooter.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Racing+Sans+One&display=swap" rel="stylesheet">
  <?php include $_SERVER['DOCUMENT_ROOT'] . "/ridedosruedas/public/includes/header.php"; ?>
  <script src="js/scooter.js" defer></script>
</head>

<body>
  <div style="height: 200px;"></div>
  <div class="titulo">URBANAMENTE</div>

  <div class="portada">
    <div class="historia"><?php mostrarHistoria(); ?></div>

    <div class="barras">
      <div class="barra1"></div>
      <div class="barra2"></div>
      <div class="barra3"></div>
      <div class="barra4"></div>
      <div class="barra5"></div>
      <div class="barra6"></div>
    </div>

    <div class="logos">
      <?php foreach ($marcas as $id => $datos): ?>
        <div><a href="#<?= $id ?>"><img src="images/<?= $id ?>-logo.jpg" alt="<?= $datos['nombre'] ?>"></a></div>
      <?php endforeach; ?>
    </div>
  </div>

  <?php foreach ($marcas as $id => $datos): ?>
    <div style="height: 200px;"></div>
    <div id="<?= $id ?>" class="caja-moto">
      <div class="marca"><?= $datos['nombre'] ?></div>
      <div class="fotos">
        <?php foreach ($datos['modelos'] as $index => $modelo): ?>
          <div class="cuadrado foto<?= $index + 1 ?>">
            <img src="images/bbdd/<?= $datos['nombre'] . $modelo ?>1.webp" alt="<?= $datos['nombre'] . ' ' . $modelo ?>">
            <span class="alt-text"></span>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="texto">
        <?php if (function_exists($datos['funcion'])) call_user_func($datos['funcion']); ?>
      </div>
    </div>
  <?php endforeach; ?>

  <div style="height: 200px;"></div>
</body>

</html>