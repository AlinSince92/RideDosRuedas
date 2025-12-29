<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tienda Moto</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Racing+Sans+One&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/ridedosruedas/public/css/productos.css">
  <?php include $_SERVER['DOCUMENT_ROOT'] . "/ridedosruedas/public/includes/header.php"; ?>
</head>

<body>
  <div style="height: 50px;"></div>
  <div class="titulo">
    <h1>MotoShop</h1>
  </div>
  <div style="height: 150px; text-align:center; font-size:larger">No te vayas sin tu atuendo adecuado para salir al trayecto. Tu estilo te identifica y aqui lo puedes incluso combinar con tu moto. Selecciona de pies a cabeza lo que mas se adapte a tu tipo de caracter y sensaciones!</div>
  <main>
    <div class="products-section" id="products-section"></div>
    <div id="modalImagen">
      <img src="" alt="Ampliación">
    </div>
    <aside class="sidebar" id="sidebar">
      <div id="cart-view">
        <h2>Carrito</h2>
        <div class="cart-items" id="cart"></div>
        <div class="cart-summary" id="cart-summary"></div>
        <button class="checkout-btn" onclick="mostrarFormulario()">FINALIZAR COMPRA</button>
      </div>
      <div class="payment-form" id="payment-form">
        <h2>Pago</h2>
        <input type="text" id="nombre" placeholder="Nombre completo" />
        <input type="text" id="tarjeta" placeholder="Número de tarjeta" />
        <input type="text" id="vencimiento" placeholder="MM/AA" />
        <input type="text" id="cvv" placeholder="CVV" />
        <button class="pay-btn" onclick="pagar()">REALIZAR PAGO</button>
      </div>

    </aside>
  </main>
  <script src="js/productos.js"></script>
</body>

</html>