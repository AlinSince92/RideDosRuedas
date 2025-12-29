<?php
session_start();

$config = require_once __DIR__ . '/../config/config.php';

$conexion = new mysqli(
    $config['host'],
    $config['username'],
    $config['password'],
    $config['database']
);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit;
}

$mensaje_contrasena = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambiar_contrasena'])) {
    $actual = $_POST['contrasena_actual'];
    $nueva = $_POST['nueva_contrasena'];
    $repetir = $_POST['repetir_contrasena'];

    $id_usuario = $_SESSION['id_usuario'];

    $sql = "SELECT contrasena FROM usuarios WHERE id_usuario = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id_usuario);
    $stmt->execute();
    $stmt->bind_result($contrasena_hash);
    $stmt->fetch();
    $stmt->close();

    if (!password_verify($actual, $contrasena_hash)) {
        $mensaje_contrasena = "La contraseña actual no es correcta.";
    } elseif ($nueva !== $repetir) {
        $mensaje_contrasena = "Las contraseñas nuevas no coinciden.";
    } elseif (strlen($nueva) < 6) {
        $mensaje_contrasena = "La nueva contraseña debe tener al menos 6 caracteres.";
    } else {
        $nueva_hash = password_hash($nueva, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET contrasena = ? WHERE id_usuario = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("si", $nueva_hash, $id_usuario);
        $stmt->execute();
        $stmt->close();
        $mensaje_contrasena = "Contraseña actualizada correctamente.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil del Usuario</title>
    <link rel="stylesheet" href="css/perfil.css">
</head>
<body>
    <div class="contenedor-datos">
        <img class="rider" src="images/rider.jpg" alt="Imagen decorativa">
    </div>
    <div class="perfil">
        <h1>👤 <?= htmlspecialchars($_SESSION['usuario']['nombre_completo']) ?></h1>
        <h4><?= htmlspecialchars($_SESSION['usuario']['correo']) ?></h4>

        <section class="datos">
            <h2>Datos Personales</h2>
            <ul>
                <li><strong>Nombre completo:</strong> <?= htmlspecialchars($_SESSION['usuario']['nombre_completo']) ?></li>
                <li><strong>Usuario:</strong> <?= htmlspecialchars($_SESSION['usuario']['usuario']) ?></li>
                <li><strong>Correo:</strong> <?= htmlspecialchars($_SESSION['usuario']['correo']) ?></li>
            </ul>
        </section>

        <section class="acciones">
            <h2>Opciones</h2>
            <ul>
                <li><button id="toggle-contrasena">🔒 Cambiar Contraseña</button></li>
                <li><button id="btn-mis-motos">🏍️ Mis motos favoritas</button></li>
                <li><button id="btn-mis-rutas">🗺️ Mis rutas favoritas</button></li>
                <li><a href="logout.php">🚪 Cerrar sesión</a></li>
                <li><a href="index.php">Pagina principal</a></li>
            </ul>
        </section>

        <section id="form-cambiar-contrasena" style="display: none;">
            <h2>🔐 Cambiar contraseña</h2>
            <?php if (!empty($mensaje_contrasena)): ?>
                <p><strong><?= htmlspecialchars($mensaje_contrasena) ?></strong></p>
            <?php endif; ?>
            <form method="post">
                <input type="hidden" name="cambiar_contrasena" value="1">
                <label>Contraseña actual:</label>
                <input type="password" name="contrasena_actual" required>
                <label>Nueva contraseña:</label>
                <input type="password" name="nueva_contrasena" required>
                <label>Repetir nueva contraseña:</label>
                <input type="password" name="repetir_contrasena" required>
                <button type="submit">Actualizar</button>
            </form>
        </section>

        <section id="contenido-favoritos" class="contenido-favoritos">
            <p>Selecciona una opción para ver tus elementos favoritos.</p>
        </section>
    </div>

    <script>
        document.getElementById('toggle-contrasena').addEventListener('click', () => {
            const form = document.getElementById('form-cambiar-contrasena');
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        });
    </script>
    <script src="js/perfil.js"></script>
</body>
</html>
