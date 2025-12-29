<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<link rel="stylesheet" href="/ridedosruedas/public/css/menuPrincipal.css">

<header>
  <nav class="menu-superior">
    <ul id="menuPrincipal">
      <!-- Menú Modelos con submenú -->
      <li class="dropdown">
        <?php if (isset($_SESSION['id_usuario'])): ?>
          <a href="/ridedosruedas/public/motocicletas.php">Modelos</a>
        <?php else: ?>
          <a href="#" onclick="alert('Debes iniciar sesión para acceder a los modelos.'); mostrarFormulario(); return false;">Modelos</a>
        <?php endif; ?>
        <ul class="submenu" id="listaTipos">
          <li><a href="/ridedosruedas/public/deportivas.php">Deportivas</a></li>
          <li><a href="/ridedosruedas/public/naked.php">Naked</a></li>
          <li><a href="/ridedosruedas/public/clasicas.php">Clásicas</a></li>
          <li><a href="/ridedosruedas/public/touring.php">Touring</a></li>
          <li><a href="/ridedosruedas/public/offroad.php">Off-road</a></li>
          <li><a href="/ridedosruedas/public/scooter.php">Scooter</a></li>
        </ul>
      </li>

      <!-- Otras secciones -->
      <li><a href="/ridedosruedas/public/mecanica.php">Mecánica</a></li>
      <li><a href="/ridedosruedas/public/rutas.php">Rutas</a></li>
      <li><a href="/ridedosruedas/public/race.php">Pilotaje</a></li>
      <li><a href="/ridedosruedas/public/productos.php">Productos</a></li>
      <li><a href="/ridedosruedas/public/index.php">Home</a></li>

      <!-- Área de sesión -->
      <?php if (isset($_SESSION['id_usuario'])): ?>
        <?php if (!empty($_SESSION['usuario']['rol']) && $_SESSION['usuario']['rol'] === 'admin'): ?>
          <li><a href="/ridedosruedas/public/admin.php" style="color: red;">⚙️ Admin</a></li>
        <?php endif; ?>
        <li><a href="/ridedosruedas/public/perfil.php" class="link-perfil">🟢 <?= htmlspecialchars($_SESSION['usuario']['nombre_completo']) ?></a></li>
        <li><a href="/ridedosruedas/public/logout.php">🚪 Salir</a></li>
      <?php else: ?>
        
      <?php endif; ?>
    </ul>
  </nav>
</header>
</div>

