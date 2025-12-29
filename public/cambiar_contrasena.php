<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit;
}

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $actual = $_POST['contrasena_actual'];
    $nueva = $_POST['nueva_contrasena'];
    $repetir = $_POST['repetir_contrasena'];

    // Obtener la contraseña actual desde la BBDD
    $id_usuario = $_SESSION['id_usuario'];
    $sql = "SELECT contrasena FROM usuarios WHERE id_usuario = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id_usuario);
    $stmt->execute();
    $stmt->bind_result($contrasena_hash);
    $stmt->fetch();
    $stmt->close();

    // Verificamos la actual
    if (!password_verify($actual, $contrasena_hash)) {
        $mensaje = "La contraseña actual no es correcta.";
    } elseif ($nueva !== $repetir) {
        $mensaje = "Las contraseñas nuevas no coinciden.";
    } else {
        $nueva_hash = password_hash($nueva, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET contrasena = ? WHERE id_usuario = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("si", $nueva_hash, $id_usuario);
        $stmt->execute();
        $stmt->close();
        $mensaje = "Contraseña actualizada correctamente.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Cambiar Contraseña</title>
  <link rel="stylesheet" href="css/perfil.css">
</head>
<body>
  <main class="perfil">
    <h1>🔐 Cambiar Contraseña</h1>

    <?php if ($mensaje): ?>
      <p><strong><?= htmlspecialchars($mensaje) ?></strong></p>
    <?php endif; ?>

    <form method="post">
      <label>Contraseña actual:</label>
      <input type="password" name="contrasena_actual" required>

      <label>Nueva contraseña:</label>
      <input type="password" name="nueva_contrasena" required>

      <label>Repetir nueva contraseña:</label>
      <input type="password" name="repetir_contrasena" required>

      <button type="submit">Actualizar</button>
    </form>

    <p><a href="perfil.php">⬅️ Volver al perfil</a></p>
  </main>
</body>
</html>
