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

// FUNCIONES AUXILIARES
function redireccionar($mensaje, $tipo = 'success') {
    $_SESSION['recuperar_mensaje'] = $mensaje;
    $_SESSION['recuperar_tipo'] = $tipo;
    header("Location: recuperar.php");
    exit;
}

function mostrarMensaje() {
    if (isset($_SESSION['recuperar_mensaje'])) {
        $tipo = $_SESSION['recuperar_tipo'] === 'error' ? 'red' : 'green';
        echo "<p style='color: $tipo;'>" . htmlspecialchars($_SESSION['recuperar_mensaje']) . "</p>";
        unset($_SESSION['recuperar_mensaje'], $_SESSION['recuperar_tipo']);
    }
}

// 1. CAMBIO DE CONTRASEÑA
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['token'], $_POST['nueva_contrasena'], $_POST['repetir_contrasena'])) {
    $token = $_POST['token'];
    $nueva = $_POST['nueva_contrasena'];
    $repetir = $_POST['repetir_contrasena'];

    if ($nueva !== $repetir) {
        redireccionar("Las contraseñas no coinciden.", 'error');
    }

    $nuevaHash = password_hash($nueva, PASSWORD_DEFAULT);
    $stmt = $conexion->prepare("UPDATE usuarios SET contrasena = ?, token_recuperacion = NULL WHERE token_recuperacion = ?");
    $stmt->bind_param("ss", $nuevaHash, $token);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        redireccionar("¡Contraseña actualizada! Ya puedes <a href='index.php'>iniciar sesión</a>.");
    } else {
        redireccionar("Token inválido o ya utilizado.", 'error');
    }
}

// 2. SOLICITUD DE RECUPERACIÓN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['correo'])) {
    $correo = trim($_POST['correo']);
    $token = bin2hex(random_bytes(32));

    $stmt = $conexion->prepare("UPDATE usuarios SET token_recuperacion = ? WHERE correo = ?");
    $stmt->bind_param("ss", $token, $correo);
    $stmt->execute();

    // Mensaje siempre igual por seguridad
    $enlace = "http://localhost/ridedosruedas/public/recuperar.php?token=" . urlencode($token);
    $_SESSION['recuperar_enlace_simulado'] = $enlace;

    redireccionar("Si tu correo está registrado, te hemos enviado un enlace de recuperación. Revisa tu bandeja de entrada.");
}

// 3. FORMULARIO DE NUEVA CONTRASEÑA
if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $stmt = $conexion->prepare("SELECT id_usuario FROM usuarios WHERE token_recuperacion = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows > 0) {
        ?>
        <h2>Escribe tu nueva contraseña</h2>
        <?php mostrarMensaje(); ?>
        <form method="POST" action="recuperar.php">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
            <input type="password" name="nueva_contrasena" placeholder="Nueva contraseña" required><br>
            <input type="password" name="repetir_contrasena" placeholder="Repite la nueva contraseña" required><br>
            <button type="submit">Cambiar contraseña</button>
        </form>
        <p><a href="index.php">Volver al inicio</a></p>
        <?php
    } else {
        mostrarMensaje();
        echo "<p style='color: red;'>Este enlace de recuperación ya no es válido.</p><a href='recuperar.php'>Solicitar otro</a>";
    }
    exit;
}
?>

<!-- 4. FORMULARIO PRINCIPAL -->
<h2>¿Has olvidado tu contraseña?</h2>
<?php mostrarMensaje(); ?>
<form method="POST" action="recuperar.php">
    <input type="email" name="correo" placeholder="Introduce tu correo" required><br>
    <button type="submit">Enviar enlace de recuperación</button>
</form>
<?php if (isset($_SESSION['recuperar_enlace_simulado'])): ?>
    <p><strong>Simulación de email:</strong> <a href="<?= $_SESSION['recuperar_enlace_simulado'] ?>">Recuperar contraseña</a></p>
    <?php unset($_SESSION['recuperar_enlace_simulado']); ?>
<?php endif; ?>
<a href="index.php">Volver al inicio</a>

