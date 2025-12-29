<?php
session_start();

$config = require_once __DIR__ . '/../config/config.php';

require_once __DIR__ . '/../app/Models/ComentarioCarrera.php';
require_once __DIR__ . '/../app/Models/Usuario.php';
require_once __DIR__ . '/../app/Models/Carrera.php';
include $_SERVER['DOCUMENT_ROOT'] . "/ridedosruedas/public/includes/header.php";

// Crear conexión manualmente
$db = new mysqli(
    $config['host'],
    $config['username'],
    $config['password'],
    $config['database']
);

// Verificar error de conexión
if ($db->connect_error) {
    die("Error de conexión a la base de datos: " . $db->connect_error);
}

// Proteger acceso solo para administradores
if (
    !isset($_SESSION['usuario']) ||
    !is_array($_SESSION['usuario']) ||
    !isset($_SESSION['usuario']['rol']) ||
    $_SESSION['usuario']['rol'] !== 'admin'
) {
    header('Location: ../public/index.php');
    exit();
}

$comentarioModel = new ComentarioCarrera($db);
$usuarioModel = new Usuario($db);
$carreraModel = new Carrera($db);

// Eliminar comentario si se ha solicitado
if (isset($_GET['borrar_comentario'])) {
    $comentarioModel->eliminar($_GET['borrar_comentario']);
    header('Location: admin.php');
    exit();
}

// Actualizar resultado de carrera
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar_resultado'])) {
    $carreraModel->actualizarResultado($_POST['id'], $_POST['ganador'], $_POST['vuelta_rapida']);
    header('Location: admin.php');
    exit();
}

$comentarios = $comentarioModel->obtenerTodos();
$usuarios = $usuarioModel->obtenerTodos();
$carreras = $carreraModel->obtenerTodas();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Panel de Administración</title>
    <style>
        body {
            font-family: Arial;
            background-color: #111;
            color: #eee;
            padding: 20px;
        }

        h2 {
            border-bottom: 1px solid #444;
            padding-bottom: 5px;
            margin-top: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #444;
            padding: 8px;
            text-align: left;
        }

        a {
            color: red;
            text-decoration: none;
        }

        input,
        select {
            padding: 5px;
        }

        .form-inline {
            display: flex;
            gap: 10px;
        }
    </style>
</head>

<body>
    <h1>Panel de Administración</h1>

    <h2>Comentarios en Carreras</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Usuario</th>
            <th>ID Carrera</th>
            <th>Comentario</th>
            <th>Acción</th>
        </tr>
        <?php foreach ($comentarios as $comentario): ?>
            <tr>
                <td><?= $comentario['id_comentario'] ?></td>
                <td><?= $comentario['id_usuario'] ?></td>
                <td><?= $comentario['id_carrera'] ?></td>
                <td><?= htmlspecialchars($comentario['comentario']) ?></td>
                <td><a href="admin.php?borrar_comentario=<?= $comentario['id_comentario'] ?>">Borrar</a></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>Usuarios Registrados</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Rol</th>
        </tr>
        <?php foreach ($usuarios as $usuario): ?>
            <tr>
                <td><?= $usuario['id_usuario'] ?></td>
                <td><?= $usuario['nombre_completo'] ?></td>
                <td><?= $usuario['correo'] ?></td>
                <td><?= $usuario['rol'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>Editar Resultados de Carreras</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Ganador</th>
            <th>Vuelta Rápida</th>
            <th>Actualizar</th>
        </tr>
        <?php foreach ($carreras as $carrera): ?>
            <tr>
                <form method="POST" class="form-inline">
                    <td><?= $carrera['id_carrera'] ?><input type="hidden" name="id" value="<?= $carrera['id_carrera'] ?>"></td>
                    <td><?= $carrera['nombre'] ?></td>
                    <td><input type="text" name="ganador" value="<?= htmlspecialchars($carrera['ganador']) ?>"></td>
                    <td><input type="text" name="vuelta_rapida" value="<?= htmlspecialchars($carrera['vuelta_rapida']) ?>"></td>
                    <td><button type="submit" name="actualizar_resultado">Actualizar</button></td>
                </form>
            </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>